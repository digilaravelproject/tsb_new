<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Services\MediaUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class ProductController extends Controller
{
    public function __construct(protected MediaUploadService $media) {}

    public function index(Request $request): View
    {
        $query = Product::with(['brand', 'categories', 'productVariants'])->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($type = $request->query('type')) {
            $query->where('product_type', $type);
        }

        if ($status = $request->query('status')) {
            $query->where('is_published', $status === 'published');
        }

        $products = $query->paginate(20)->withQueryString();

        return view('admin.products.index', [
            'pageTitle' => 'Products',
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'pageTitle' => 'Add Product',
            'product' => new Product(['product_type' => 'simple', 'is_published' => true, 'show_in_products_page' => true, 'in_stock' => 10]),
            'categories' => Category::active()->ordered()->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
            'offers' => Offer::active()->get(),
            'attributes' => Attribute::with('attributeValues')->orderBy('name')->get(),
            'selectedCategoryIds' => [],
            'selectedAttributeValueIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name']);
        $uploadedMain = null;

        // For variable products, parent stock is derived from variants - don't save form value
        // If track_inventory is false, don't save in_stock (unlimited stock)
        $isVariable = ($validated['product_type'] ?? '') === 'variable';
        $trackInventory = $validated['track_inventory'] ?? true;
        if ($isVariable || ! $trackInventory) {
            unset($validated['in_stock']);
        }

        try {
            if ($request->hasFile('main_image_file')) {
                $uploadedMain = $validated['main_image'] = $this->media->storePublicFile($request->file('main_image_file'), 'products');
            }

            $product = DB::transaction(function () use ($request, $validated) {
                $product = Product::create($validated);
                $product->categories()->sync($request->input('category_ids', []));
                $product->attributeValues()->sync($request->input('attribute_value_ids', []));

                if (! empty($product->main_image)) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $product->main_image,
                        'is_main' => true,
                        'sort_order' => 0,
                    ]);
                }

                $this->storeGalleryImages($request, $product);
                $this->syncVariants($request, $product);
                $this->syncAttributesFromValuesAndVariants($product, (array) $request->input('attribute_value_ids', []));

                return $product;
            });

            if ($request->input('after_save') === 'stay') {
                return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product created! You can now fine-tune variants.');
            }

            return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($uploadedMain);
            Log::error('Admin product store failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not create product. Please check your inputs.');
        }
    }

    public function edit(Product $product): View
    {
        $product->load(['categories', 'images', 'productVariants', 'attributeValues']);

        return view('admin.products.form', [
            'pageTitle' => 'Edit Product',
            'product' => $product,
            'categories' => Category::active()->ordered()->get(),
            'brands' => Brand::active()->orderBy('name')->get(),
            'offers' => Offer::active()->get(),
            'attributes' => Attribute::with('attributeValues')->orderBy('name')->get(),
            'selectedCategoryIds' => $product->categories->pluck('id')->all(),
            'selectedAttributeValueIds' => $product->attributeValues->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);
        $validated['slug'] = $this->resolveUniqueSlug($validated['slug'] ?? null, $validated['name'], $product->id);
        $uploadedMain = null;

        // For variable products, parent stock is derived from variants - don't save form value
        // If track_inventory is false, don't save in_stock (unlimited stock)
        $isVariable = $validated['product_type'] === 'variable' || $product->product_type === 'variable';
        $trackInventory = $validated['track_inventory'] ?? true;
        if ($isVariable || ! $trackInventory) {
            unset($validated['in_stock']);
        }

        try {
            if ($request->hasFile('main_image_file')) {
                $uploadedMain = $validated['main_image'] = $this->media->storePublicFile($request->file('main_image_file'), 'products');
            }

            DB::transaction(function () use ($request, $product, $validated) {
                $product->update($validated);
                $product->categories()->sync($request->input('category_ids', []));
                $product->attributeValues()->sync($request->input('attribute_value_ids', []));

                if ($request->hasFile('main_image_file') && ! empty($product->main_image)) {
                    ProductImage::where('product_id', $product->id)->update(['is_main' => false]);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $product->main_image,
                        'is_main' => true,
                        'sort_order' => 0,
                    ]);
                }

                $this->storeGalleryImages($request, $product);
                $this->syncVariants($request, $product);
                $this->syncAttributesFromValuesAndVariants($product, (array) $request->input('attribute_value_ids', []));
            });

            if ($request->input('after_save') === 'stay') {
                return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product updated.');
            }

            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
        } catch (\Throwable $e) {
            $this->media->deletePublicFile($uploadedMain);
            Log::error('Admin product update failed', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not update product. Please try again.');
        }
    }

    public function generateVariants(Request $request, Product $product): RedirectResponse
    {
        $valueIds = array_values(array_filter(array_map('intval', $request->input('attribute_value_ids', []))));
        if (! empty($valueIds)) {
            $product->attributeValues()->sync($valueIds);
        }

        $product->load('attributeValues.attribute');
        $grouped = $product->attributeValues->groupBy('attribute_id');

        if ($grouped->isEmpty()) {
            return back()->with('error', 'Select at least one attribute value before generating variants.');
        }

        $combinations = [[]];
        foreach ($grouped as $values) {
            $next = [];
            foreach ($combinations as $combo) {
                foreach ($values as $value) {
                    $next[] = array_merge($combo, [$value]);
                }
            }
            $combinations = $next;
        }

        $createdCount = 0;
        $baseSku = strtoupper(Str::slug($product->sku ?: $product->name));
        $existingVariants = $product->productVariants()->get()->keyBy('sku');
        $existingAttributeSets = $existingVariants->map(function (ProductVariant $v) {
            return collect($v->attribute_value_ids ?? [])->map(fn ($id) => (int) $id)->sort()->values()->all();
        })->values()->all();

        foreach ($combinations as $combo) {
            $ids = collect($combo)->pluck('id')->sort()->values()->all();
            $skuSuffix = collect($combo)->map(fn (AttributeValue $v) => strtoupper(Str::slug($v->name)))->implode('-');
            $sku = "{$baseSku}-{$skuSuffix}";

            if ($existingVariants->has($sku) || in_array($ids, $existingAttributeSets, true)) {
                continue;
            }

            $name = collect($combo)->pluck('name')->implode(' / ');

            ProductVariant::create([
                'product_id' => $product->id,
                'name' => $name,
                'sku' => $sku,
                'attribute_value_ids' => $ids,
                'regular_price' => $product->regular_price,
                'sale_price' => $product->sale_price,
                'manage_stock' => true,
                'track_inventory' => true,
                'in_stock' => $product->in_stock ?? 10,
                'alert_quantity' => $product->alert_quantity ?? 5,
                'is_published' => true,
            ]);

            $createdCount++;
        }

        $product->update(['product_type' => 'variable']);
        $this->syncAttributesFromValuesAndVariants($product, $valueIds);

        return redirect()
            ->route('admin.products.edit', $product->id)
            ->with('success', $createdCount > 0 ? "{$createdCount} variant(s) generated automatically." : 'All selected combinations already exist.');
    }

    public function duplicate(Product $product): RedirectResponse
    {
        $product->load(['categories', 'attributeValues', 'images', 'productVariants']);

        $copy = DB::transaction(function () use ($product) {
            $clone = $product->replicate(['slug', 'sku', 'total_sold']);
            $clone->name = $product->name.' (Copy)';
            $clone->slug = Str::slug($clone->name).'-'.Str::lower(Str::random(4));
            $clone->sku = $product->sku ? $product->sku.'-COPY-'.strtoupper(Str::random(3)) : null;
            $clone->is_published = false;
            $clone->save();

            $clone->categories()->sync($product->categories->pluck('id')->all());
            $clone->attributeValues()->sync($product->attributeValues->pluck('id')->all());
            $this->syncAttributesFromValuesAndVariants($clone, $product->attributeValues->pluck('id')->all());

            foreach ($product->images as $image) {
                ProductImage::create([
                    'product_id' => $clone->id,
                    'path' => $image->path,
                    'is_main' => $image->is_main,
                    'sort_order' => $image->sort_order,
                ]);
            }

            foreach ($product->productVariants as $variant) {
                $vClone = $variant->replicate(['sku']);
                $vClone->product_id = $clone->id;
                $vClone->sku = $variant->sku ? $variant->sku.'-'.strtoupper(Str::random(3)) : null;
                $vClone->save();
            }

            return $clone;
        });

        return redirect()->route('admin.products.edit', $copy->id)->with('success', 'Product duplicated! Review and publish when ready.');
    }

    public function togglePublish(Product $product): RedirectResponse
    {
        try {
            $product->update(['is_published' => ! $product->is_published]);

            return back()->with('success', $product->is_published ? 'Product published.' : 'Product moved to draft.');
        } catch (\Throwable $e) {
            Log::error('Product togglePublish failed', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not update product status.');
        }
    }

    public function destroyImage(ProductImage $image): RedirectResponse
    {
        try {
            $oldPath = $image->path;
            $image->delete();
            $this->media->deletePublicFile($oldPath);

            return back()->with('success', 'Gallery image removed.');
        } catch (\Throwable $e) {
            Log::error('Product image delete failed', ['image_id' => $image->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not remove gallery image.');
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->delete();

            return redirect()->route('admin.products.index')->with('success', 'Product moved to trash.');
        } catch (\Throwable $e) {
            Log::error('Product soft delete failed', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not delete product.');
        }
    }

    public function lowStock(Request $request): View
    {
        return $this->filteredList($request, 'Low Stock Products', 'low_stock');
    }

    public function outOfStock(Request $request): View
    {
        return $this->filteredList($request, 'Out of Stock Products', 'out_of_stock');
    }

    public function topSelling(Request $request): View
    {
        return $this->filteredList($request, 'Top Selling Products', 'top_selling');
    }

    public function trashed(Request $request): View
    {
        return $this->filteredList($request, 'Trashed Products', 'trashed');
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $product = Product::onlyTrashed()->findOrFail($id);
            $product->restore();

            return back()->with('success', 'Product restored successfully.');
        } catch (\Throwable $e) {
            Log::error('Product restore failed', ['product_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not restore product.');
        }
    }

    public function forceDelete(int $id): RedirectResponse
    {
        try {
            $product = Product::onlyTrashed()->with('images')->findOrFail($id);
            $paths = $product->images->pluck('path')->push($product->main_image)->filter()->all();
            $product->forceDelete();
            $this->media->cleanupStoredFiles($paths);

            return back()->with('success', 'Product permanently deleted.');
        } catch (\Throwable $e) {
            Log::error('Product forceDelete failed', ['product_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not permanently delete product.');
        }
    }

    private function filteredList(Request $request, string $pageTitle, string $mode): View
    {
        $query = match ($mode) {
            'trashed' => Product::onlyTrashed()->with(['brand', 'categories', 'productVariants'])->latest('deleted_at'),
            'low_stock' => Product::with(['brand', 'categories', 'productVariants'])
                ->where('in_stock', '>', 0)
                ->whereRaw('in_stock <= COALESCE(alert_quantity, 5)')
                ->orderBy('in_stock'),
            'out_of_stock' => Product::with(['brand', 'categories', 'productVariants'])
                ->where('in_stock', '<=', 0)
                ->latest(),
            'top_selling' => Product::with(['brand', 'categories', 'productVariants'])
                ->withSum('orderItems as total_sold_qty', 'quantity')
                ->orderByDesc('total_sold_qty')
                ->orderByDesc('is_featured')
                ->latest(),
            default => Product::with(['brand', 'categories', 'productVariants'])->latest(),
        };

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($type = $request->query('type')) {
            $query->where('product_type', $type);
        }

        if ($status = $request->query('status')) {
            $query->where('is_published', $status === 'published');
        }

        return view('admin.products.index', [
            'pageTitle' => $pageTitle,
            'products' => $query->paginate(20)->withQueryString(),
            'listMode' => $mode,
        ]);
    }

    public function bulkImportForm(): View
    {
        return view('admin.products.bulk-import', [
            'pageTitle' => 'Bulk Import Products',
        ]);
    }

    public function downloadSampleCsv(): StreamedResponse
    {
        $headers = $this->bulkImportHeaders();

        return response()->streamDownload(function () use ($headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            fputcsv($out, [
                'Luxe Seamless Bra',
                'luxe-seamless-bra',
                'TSB-BRA-101',
                'variable',
                '799.00',
                '599.00',
                '160',
                '5',
                'The Secret Boutique',
                'Bras, Full Coverage Bras, Everyday Comfort Bras, Bestseller Picks',
                'Ultra-soft seamless full coverage comfort bra designed for everyday wear.',
                '<p>Experience all-day comfort with our Luxe Seamless Full Coverage Bra crafted from breathable stretch fabric.</p>',
                'Luxe Seamless Full Coverage Bra | The Secret Boutique',
                'Shop the Luxe Seamless Full Coverage Bra at The Secret Boutique for breathable, wire-free everyday support.',
                'seamless bra, full coverage bra, everyday bra, the secret boutique',
                '1',
                '1',
                '1',
                'Black:#000000|Brown:#953e00',
                '32|34|36|38',
                '20',
                'luxe-black.png|luxe-brown.png',
            ]);
            fclose($out);
        }, 'products-sample-import.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function downloadTemplateCsv(): StreamedResponse
    {
        $headers = $this->bulkImportHeaders();

        return response()->streamDownload(function () use ($headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            fclose($out);
        }, 'products-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array<int, string>
     */
    private function bulkImportHeaders(): array
    {
        return [
            'name',
            'slug',
            'sku',
            'product_type',
            'regular_price',
            'sale_price',
            'in_stock',
            'alert_quantity',
            'brand',
            'categories',
            'summary',
            'description',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'is_published',
            'show_in_products_page',
            'is_featured',
            'colors',
            'sizes',
            'variant_stock',
            'images',
        ];
    }

    public function downloadReferenceCsv(string $type): StreamedResponse
    {
        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            if ($type === 'brands') {
                fputcsv($out, ['id', 'name', 'slug']);
                foreach (Brand::orderBy('name')->get() as $b) {
                    fputcsv($out, array_map([$this, 'sanitizeCsvCell'], [$b->id, $b->name, $b->slug]));
                }
            } elseif ($type === 'categories') {
                fputcsv($out, ['id', 'name', 'slug', 'parent_id']);
                foreach (Category::orderBy('name')->get() as $c) {
                    fputcsv($out, array_map([$this, 'sanitizeCsvCell'], [$c->id, $c->name, $c->slug, $c->parent_id]));
                }
            } else {
                fputcsv($out, ['attribute_id', 'attribute_name', 'value_id', 'value_name', 'hex_or_value']);
                foreach (AttributeValue::with('attribute')->orderBy('attribute_id')->get() as $v) {
                    fputcsv($out, array_map([$this, 'sanitizeCsvCell'], [$v->attribute_id, $v->attribute?->name, $v->id, $v->name, $v->value]));
                }
            }
            fclose($out);
        }, "reference-{$type}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function bulkImportStore(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
            'images_zip' => ['nullable', 'file', 'mimes:zip', 'max:512000'],
        ], [
            'csv_file.required' => 'Please choose a CSV file to import.',
            'csv_file.mimes' => 'The uploaded file must be a valid .csv file.',
            'images_zip.mimes' => 'The images archive must be a valid .zip file.',
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        $rawHeader = fgetcsv($handle);
        if (! $rawHeader) {
            fclose($handle);

            return back()->with('error', 'The CSV file is empty.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $h))), $rawHeader);
        $imported = 0;
        $variantsCount = 0;
        $imagesLinked = 0;

        $tempExtractDir = null;
        $zipImages = [];
        $zipBasenames = [];

        try {
            if ($request->hasFile('images_zip')) {
                if (! class_exists(ZipArchive::class)) {
                    fclose($handle);

                    return back()->with('error', 'PHP ZipArchive extension is not enabled on this server.');
                }

                $zip = new ZipArchive;
                if ($zip->open($request->file('images_zip')->getRealPath()) === true) {
                    $tempExtractDir = storage_path('app/tmp-import-'.Str::random(12));
                    File::ensureDirectoryExists($tempExtractDir);

                    $allowedExts = ['png', 'jpg', 'jpeg', 'webp'];
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $entryName = $zip->getNameIndex($i);
                        if (! is_string($entryName) || str_ends_with($entryName, '/')) {
                            continue;
                        }

                        $normalized = str_replace('\\', '/', $entryName);
                        if (
                            str_contains($normalized, '__MACOSX') ||
                            str_contains($normalized, '..') ||
                            str_starts_with(basename($normalized), '.')
                        ) {
                            continue;
                        }

                        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
                        if (! in_array($ext, $allowedExts, true)) {
                            continue;
                        }

                        $contents = $zip->getFromIndex($i);
                        if ($contents === false) {
                            continue;
                        }

                        $safeRelative = ltrim($normalized, '/');
                        $targetPath = $tempExtractDir.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $safeRelative);
                        File::ensureDirectoryExists(dirname($targetPath));
                        file_put_contents($targetPath, $contents);

                        $zipImages[strtolower($safeRelative)] = $targetPath;
                        $zipBasenames[strtolower(basename($safeRelative))] = $targetPath;
                    }
                    $zip->close();
                } else {
                    fclose($handle);

                    return back()->with('error', 'Unable to open the uploaded images ZIP file.');
                }
            }

            $colorAttribute = null;
            $sizeAttribute = null;

            DB::transaction(function () use (
                $handle,
                $header,
                $zipImages,
                $zipBasenames,
                &$imported,
                &$variantsCount,
                &$imagesLinked,
                &$colorAttribute,
                &$sizeAttribute
            ) {
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) === 1 && trim((string) $row[0]) === '') {
                        continue;
                    }
                    $assoc = [];
                    foreach ($header as $i => $col) {
                        $assoc[$col] = isset($row[$i]) ? trim((string) $row[$i]) : '';
                    }

                    $name = $assoc['name'] ?? '';
                    if ($name === '') {
                        continue;
                    }

                    $brandId = null;
                    if (! empty($assoc['brand'])) {
                        $brandName = $assoc['brand'];
                        $brand = Brand::whereRaw('LOWER(name) = ?', [strtolower($brandName)])->first();
                        if (! $brand) {
                            $brand = Brand::create([
                                'name' => $brandName,
                                'slug' => Str::slug($brandName),
                                'is_active' => true,
                            ]);
                        }
                        $brandId = $brand->id;
                    }

                    $sku = ($assoc['sku'] ?? '') !== '' ? $assoc['sku'] : null;
                    $existing = $sku ? Product::where('sku', $sku)->first() : null;
                    $requestedSlug = ($assoc['slug'] ?? '') !== '' ? $assoc['slug'] : null;
                    $slug = $this->resolveUniqueSlug($requestedSlug, $name, $existing?->id);

                    $metaKeywordsRaw = trim((string) ($assoc['meta_keywords'] ?? ''));
                    $metaKeywords = $metaKeywordsRaw !== ''
                        ? array_values(array_filter(array_map('trim', explode(',', $metaKeywordsRaw))))
                        : null;

                    $productType = in_array($assoc['product_type'] ?? '', ['simple', 'variable'], true)
                        ? $assoc['product_type']
                        : 'simple';
                    $regularPrice = is_numeric($assoc['regular_price'] ?? '') ? (float) $assoc['regular_price'] : 0;
                    $salePrice = is_numeric($assoc['sale_price'] ?? '') && $assoc['sale_price'] !== '' ? (float) $assoc['sale_price'] : null;
                    $inStock = is_numeric($assoc['in_stock'] ?? '') ? (int) $assoc['in_stock'] : 10;
                    $alertQty = is_numeric($assoc['alert_quantity'] ?? '') ? (int) $assoc['alert_quantity'] : 5;

                    $payload = [
                        'name' => $name,
                        'slug' => $slug,
                        'sku' => $sku,
                        'product_type' => $productType,
                        'regular_price' => $regularPrice,
                        'sale_price' => $salePrice,
                        'in_stock' => $inStock,
                        'alert_quantity' => $alertQty,
                        'brand_id' => $brandId,
                        'summary' => ($assoc['summary'] ?? '') !== '' ? $assoc['summary'] : null,
                        'description' => ($assoc['description'] ?? '') !== '' ? $assoc['description'] : null,
                        'meta_title' => ($assoc['meta_title'] ?? '') !== '' ? $assoc['meta_title'] : null,
                        'meta_description' => ($assoc['meta_description'] ?? '') !== '' ? $assoc['meta_description'] : null,
                        'meta_keywords' => $metaKeywords,
                        'is_published' => ($assoc['is_published'] ?? '1') !== '0',
                        'show_in_products_page' => ($assoc['show_in_products_page'] ?? '1') !== '0',
                        'is_featured' => ($assoc['is_featured'] ?? '0') === '1',
                        'track_inventory' => true,
                    ];

                    $product = $existing ? tap($existing)->update($payload) : Product::create($payload);

                    if (! empty($assoc['categories'])) {
                        $catIds = [];
                        foreach (array_filter(array_map('trim', explode(',', $assoc['categories']))) as $catName) {
                            $catLower = strtolower($catName);
                            $catSlug = Str::slug($catName);
                            $cat = Category::whereRaw('LOWER(name) = ?', [$catLower])
                                ->orWhere('slug', $catSlug)
                                ->first();
                            if (! $cat) {
                                $cat = Category::create([
                                    'name' => $catName,
                                    'slug' => $catSlug.'-'.Str::lower(Str::random(3)),
                                    'is_active' => true,
                                ]);
                            }
                            $catIds[] = $cat->id;
                        }
                        $product->categories()->sync(array_values(array_unique($catIds)));
                    }

                    $colorValues = [];
                    $sizeValues = [];
                    $syncAttrIds = [];
                    $syncAttrValueIds = [];

                    $colorsRaw = trim((string) ($assoc['colors'] ?? ''));
                    if ($colorsRaw !== '') {
                        if (! $colorAttribute) {
                            $colorAttribute = Attribute::whereRaw('LOWER(name) = ?', ['color'])->first()
                                ?? Attribute::create(['name' => 'Color', 'type' => 'color']);
                        }
                        $syncAttrIds[] = $colorAttribute->id;

                        foreach (array_filter(array_map('trim', explode('|', $colorsRaw))) as $entry) {
                            $parts = array_map('trim', explode(':', $entry, 2));
                            $colorName = $parts[0] ?? '';
                            if ($colorName === '') {
                                continue;
                            }
                            $hexValue = isset($parts[1]) && $parts[1] !== '' ? ltrim($parts[1], '#') : 'cccccc';

                            $attrVal = AttributeValue::where('attribute_id', $colorAttribute->id)
                                ->whereRaw('LOWER(name) = ?', [strtolower($colorName)])
                                ->first();

                            if (! $attrVal) {
                                $attrVal = AttributeValue::create([
                                    'attribute_id' => $colorAttribute->id,
                                    'name' => $colorName,
                                    'value' => $hexValue,
                                ]);
                            }

                            $colorValues[] = $attrVal;
                            $syncAttrValueIds[] = $attrVal->id;
                        }
                    }

                    $sizesRaw = trim((string) ($assoc['sizes'] ?? ''));
                    if ($sizesRaw !== '') {
                        if (! $sizeAttribute) {
                            $sizeAttribute = Attribute::whereRaw('LOWER(name) = ?', ['bra size'])->first()
                                ?? Attribute::create(['name' => 'Bra Size', 'type' => 'text']);
                        }
                        $syncAttrIds[] = $sizeAttribute->id;

                        foreach (array_filter(array_map('trim', explode('|', $sizesRaw))) as $sizeEntry) {
                            $sizeLower = strtolower($sizeEntry);
                            $attrVal = AttributeValue::where('attribute_id', $sizeAttribute->id)
                                ->where(function ($q) use ($sizeLower) {
                                    $q->whereRaw('LOWER(value) = ?', [$sizeLower])
                                        ->orWhereRaw('LOWER(name) = ?', [$sizeLower]);
                                })
                                ->first();

                            if (! $attrVal) {
                                $attrVal = AttributeValue::create([
                                    'attribute_id' => $sizeAttribute->id,
                                    'name' => $sizeEntry,
                                    'value' => $sizeEntry,
                                ]);
                            }

                            $sizeValues[] = $attrVal;
                            $syncAttrValueIds[] = $attrVal->id;
                        }
                    }

                    if (! empty($syncAttrIds)) {
                        $product->attributes()->sync(array_values(array_unique($syncAttrIds)));
                    }
                    if (! empty($syncAttrValueIds)) {
                        $product->attributeValues()->sync(array_values(array_unique($syncAttrValueIds)));
                    }

                    $storedImages = [];
                    $colorImageMap = [];
                    $imagesRaw = trim((string) ($assoc['images'] ?? ''));
                    if ($imagesRaw !== '') {
                        $disk = Storage::disk('public');
                        $imageIndex = 0;
                        foreach (array_filter(array_map('trim', explode('|', $imagesRaw))) as $imgEntry) {
                            $colorKey = null;
                            $fileToken = $imgEntry;
                            if (str_contains($imgEntry, ':')) {
                                [$possibleColor, $possibleFile] = array_map('trim', explode(':', $imgEntry, 2));
                                if ($possibleFile !== '' && str_contains($possibleFile, '.')) {
                                    $colorKey = strtolower($possibleColor);
                                    $fileToken = $possibleFile;
                                }
                            }

                            $normalizedToken = strtolower(ltrim(str_replace('\\', '/', $fileToken), '/'));
                            $baseName = basename($fileToken);
                            $slugPrefixed = strtolower($slug.'/'.$baseName);

                            $sourcePath = $zipImages[$normalizedToken]
                                ?? $zipImages[$slugPrefixed]
                                ?? $zipBasenames[strtolower($baseName)]
                                ?? null;

                            $destRelative = "products/{$slug}/{$baseName}";
                            $publicPath = "storage/{$destRelative}";

                            if ($sourcePath !== null && is_file($sourcePath)) {
                                $disk->put($destRelative, file_get_contents($sourcePath));
                            } elseif (! $disk->exists($destRelative)) {
                                continue;
                            }

                            ProductImage::updateOrCreate(
                                ['product_id' => $product->id, 'path' => $publicPath],
                                ['is_main' => $imageIndex === 0, 'sort_order' => $imageIndex]
                            );

                            if ($imageIndex === 0 && ! $product->main_image) {
                                $product->update(['main_image' => $publicPath]);
                            } elseif ($imageIndex === 0) {
                                $product->update(['main_image' => $publicPath]);
                            }

                            if ($colorKey !== null) {
                                $colorImageMap[$colorKey] = $publicPath;
                            }

                            $storedImages[] = [
                                'path' => $publicPath,
                                'name' => strtolower($baseName),
                            ];
                            $imagesLinked++;
                            $imageIndex++;
                        }
                    }

                    if ($productType === 'variable' && (! empty($colorValues) || ! empty($sizeValues))) {
                        $variantStock = is_numeric($assoc['variant_stock'] ?? '') && (int) $assoc['variant_stock'] >= 0
                            ? (int) $assoc['variant_stock']
                            : 20;
                        $baseSku = $sku ?: ('TSB-'.$product->id);
                        $totalStock = 0;

                        $combos = [];
                        if (! empty($colorValues) && ! empty($sizeValues)) {
                            foreach ($colorValues as $colorVal) {
                                foreach ($sizeValues as $sizeVal) {
                                    $combos[] = [$colorVal, $sizeVal];
                                }
                            }
                        } elseif (! empty($colorValues)) {
                            foreach ($colorValues as $colorVal) {
                                $combos[] = [$colorVal, null];
                            }
                        } else {
                            foreach ($sizeValues as $sizeVal) {
                                $combos[] = [null, $sizeVal];
                            }
                        }

                        foreach ($combos as [$colorVal, $sizeVal]) {
                            $labelParts = [];
                            $skuParts = [$baseSku];
                            $attrIdsForVariant = [];
                            $variantImage = $product->main_image;

                            if ($colorVal) {
                                $labelParts[] = $colorVal->name;
                                $skuParts[] = Str::upper(Str::slug($colorVal->name));
                                $attrIdsForVariant[] = $colorVal->id;

                                $colorLower = strtolower($colorVal->name);
                                if (isset($colorImageMap[$colorLower])) {
                                    $variantImage = $colorImageMap[$colorLower];
                                } else {
                                    $colorSlugToken = Str::slug($colorVal->name);
                                    foreach ($storedImages as $imgInfo) {
                                        if ($colorSlugToken !== '' && str_contains(Str::slug($imgInfo['name']), $colorSlugToken)) {
                                            $variantImage = $imgInfo['path'];
                                            break;
                                        }
                                    }
                                }
                            }

                            if ($sizeVal) {
                                $sizeDisplay = $sizeVal->value ?: $sizeVal->name;
                                $labelParts[] = $sizeDisplay;
                                $skuParts[] = Str::upper(Str::slug($sizeDisplay));
                                $attrIdsForVariant[] = $sizeVal->id;
                            }

                            $variantSku = implode('-', $skuParts);

                            ProductVariant::updateOrCreate(
                                ['product_id' => $product->id, 'sku' => $variantSku],
                                [
                                    'name' => implode(' / ', $labelParts),
                                    'attribute_value_ids' => $attrIdsForVariant,
                                    'regular_price' => $regularPrice,
                                    'sale_price' => $salePrice,
                                    'manage_stock' => true,
                                    'track_inventory' => true,
                                    'in_stock' => $variantStock,
                                    'alert_quantity' => $alertQty,
                                    'image' => $variantImage,
                                    'is_published' => true,
                                ]
                            );

                            $totalStock += $variantStock;
                            $variantsCount++;
                        }

                        $product->update(['in_stock' => $totalStock]);
                    }

                    $imported++;
                }
            });
        } finally {
            fclose($handle);
            if ($tempExtractDir && File::isDirectory($tempExtractDir)) {
                File::deleteDirectory($tempExtractDir);
            }
        }

        $message = "Bulk import complete: {$imported} product(s) imported/updated";
        if ($variantsCount > 0) {
            $message .= ", {$variantsCount} variant(s) synced";
        }
        if ($imagesLinked > 0) {
            $message .= ", {$imagesLinked} image(s) linked";
        }

        return redirect()->route('admin.products.index')->with('success', $message.'.');
    }

    public function bulkExportForm(): View
    {
        return view('admin.products.bulk-export', [
            'pageTitle' => 'Export Products',
            'columns' => $this->exportableColumns(),
            'totalProducts' => Product::count(),
        ]);
    }

    public function bulkExportDownload(Request $request): StreamedResponse|RedirectResponse
    {
        $available = $this->exportableColumns();
        $selected = array_values(array_intersect((array) $request->input('columns', []), array_keys($available)));

        if (empty($selected)) {
            return back()->with('error', 'Please select at least one column to export.');
        }

        $query = Product::with(['brand', 'categories'])
            ->withSum('orderItems as total_sold_qty', 'quantity')
            ->orderBy('id');

        if ($fromId = $request->integer('from_id')) {
            $query->where('id', '>=', $fromId);
        }
        if ($toId = $request->integer('to_id')) {
            $query->where('id', '<=', $toId);
        }

        $products = $query->get();
        $filename = 'products-export-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($products, $selected) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $selected);
            foreach ($products as $p) {
                $row = [];
                foreach ($selected as $col) {
                    $cell = match ($col) {
                        'brand_name' => $p->brand?->name,
                        'categories' => $p->categories->pluck('name')->implode(', '),
                        'total_sold' => (int) ($p->total_sold_qty ?? 0),
                        'meta_keywords' => is_array($p->meta_keywords) ? implode(', ', $p->meta_keywords) : $p->meta_keywords,
                        'is_published', 'is_featured', 'is_lgbtq', 'show_in_products_page', 'track_inventory' => $p->{$col} ? '1' : '0',
                        default => $p->{$col},
                    };
                    $row[] = $this->sanitizeCsvCell($cell);
                }
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function exportableColumns(): array
    {
        return [
            'id' => 'Id',
            'brand_id' => 'Brand id',
            'brand_name' => 'Brand name',
            'name' => 'Name',
            'slug' => 'Slug',
            'sku' => 'Sku',
            'regular_price' => 'Regular price',
            'sale_price' => 'Sale price',
            'offer_id' => 'Offer id',
            'summary' => 'Summary',
            'description' => 'Description',
            'categories' => 'Categories',
            'product_type' => 'Product type',
            'track_inventory' => 'Track inventory',
            'in_stock' => 'In stock',
            'alert_quantity' => 'Alert quantity',
            'total_sold' => 'Total sold',
            'is_published' => 'Is published',
            'is_featured' => 'Is featured',
            'is_lgbtq' => 'Is lgbtq',
            'show_in_products_page' => 'Show in products page',
            'meta_title' => 'Meta title',
            'meta_description' => 'Meta description',
            'meta_keywords' => 'Meta keywords',
            'created_at' => 'Created at',
            'updated_at' => 'Updated at',
        ];
    }

    public function reviews(Request $request): View
    {
        $query = ProductReview::with(['product', 'user'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.products.reviews', [
            'pageTitle' => 'Product Reviews',
            'reviews' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function updateReviewStatus(Request $request, ProductReview $review): RedirectResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ])['status'];

        $review->update(['status' => $status]);

        return back()->with('success', "Review marked as {$status}.");
    }

    public function destroyReview(ProductReview $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }

    protected function resolveUniqueSlug(?string $rawSlug, string $name, ?int $ignoreId = null): string
    {
        $source = trim((string) $rawSlug) !== '' ? $rawSlug : $name;

        return $this->media->resolveUniqueSlug(Product::class, $source, $ignoreId, true);
    }

    protected function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'offer_id' => ['nullable', 'exists:offers,id'],
            'product_type' => ['required', 'in:simple,variable'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:regular_price'],
            'in_stock' => ['required_if:track_inventory,1', 'integer', 'min:0'],
            'alert_quantity' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:2000'],
            'meta_keywords' => ['nullable'],
            'main_image' => ['nullable', 'string', 'max:255'],
            'main_image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files.*' => ['nullable', 'image', 'max:5120'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'attribute_value_ids' => ['nullable', 'array'],
            'attribute_value_ids.*' => ['integer', 'exists:attribute_values,id'],
            'variants.*.image_file' => ['nullable', 'image', 'max:5120'],
            'variants.*.gallery_files.*' => ['nullable', 'image', 'max:5120'],
        ], [
            'name.required' => 'Please enter a Product Name in the General tab.',
            'regular_price.required' => 'Please enter a Regular Price in the Inventory tab.',
            'regular_price.numeric' => 'Regular Price must be a valid number.',
            'sale_price.lte' => 'Sale Price cannot be higher than Regular Price.',
            'in_stock.required_if' => 'Please enter the Stock Quantity in the Inventory tab.',
            'in_stock.integer' => 'Stock Quantity must be a whole number.',
            'main_image_file.image' => 'Main Image must be a valid image file (JPG, PNG, or WEBP).',
            'main_image_file.max' => 'Main Image must not exceed 5 MB.',
            'gallery_files.*.image' => 'Each gallery file must be a valid image (JPG, PNG, or WEBP).',
            'gallery_files.*.max' => 'Each gallery image must not exceed 5 MB.',
            'variants.*.image_file.image' => 'Each variant image must be a valid image file (JPG, PNG, or WEBP).',
            'variants.*.image_file.max' => 'Each variant image must not exceed 5 MB.',
            'variants.*.gallery_files.*.image' => 'Each variant gallery file must be a valid image (JPG, PNG, or WEBP).',
            'variants.*.gallery_files.*.max' => 'Each variant gallery image must not exceed 5 MB.',
        ]);

        unset($data['category_ids'], $data['attribute_value_ids']);

        $rawKeywords = $request->input('meta_keywords');
        if (is_string($rawKeywords)) {
            $data['meta_keywords'] = array_values(array_filter(array_map('trim', explode(',', $rawKeywords))));
        } elseif (is_array($rawKeywords)) {
            $data['meta_keywords'] = array_values(array_filter(array_map('trim', $rawKeywords)));
        } else {
            $data['meta_keywords'] = [];
        }

        $data['is_published'] = $request->boolean('is_published', false);
        $data['show_in_products_page'] = $request->boolean('show_in_products_page', false);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_lgbtq'] = $request->boolean('is_lgbtq', false);
        $data['track_inventory'] = $request->boolean('track_inventory', true);

        return $data;
    }

    private function storeGalleryImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('gallery_files')) {
            return;
        }

        $nextOrder = (int) $product->images()->max('sort_order') + 1;
        foreach ($request->file('gallery_files') as $file) {
            if (! $file) {
                continue;
            }
            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'storage/'.$file->store('products/gallery', 'public'),
                'is_main' => false,
                'sort_order' => $nextOrder++,
            ]);
        }
    }

    private function syncVariants(Request $request, Product $product): void
    {
        $variantsInput = $request->input('variants', []);
        if (! is_array($variantsInput) || empty($variantsInput)) {
            return;
        }

        $keptIds = [];

        foreach ($variantsInput as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            if (! empty($row['_delete'])) {
                if (! empty($row['id'])) {
                    ProductVariant::where('product_id', $product->id)->where('id', $row['id'])->delete();
                }

                continue;
            }

            $attrIds = $row['attribute_value_ids'] ?? [];
            if (is_string($attrIds)) {
                $attrIds = array_values(array_filter(array_map('intval', explode(',', $attrIds))));
            }

            $payload = [
                'product_id' => $product->id,
                'name' => $row['name'] ?? 'Variant',
                'sku' => $row['sku'] ?? null,
                'attribute_value_ids' => $attrIds,
                'regular_price' => $row['regular_price'] !== '' ? $row['regular_price'] : $product->regular_price,
                'sale_price' => isset($row['sale_price']) && $row['sale_price'] !== '' ? $row['sale_price'] : null,
                'in_stock' => (int) ($row['in_stock'] ?? 0),
                'manage_stock' => true,
                'track_inventory' => true,
                'is_published' => ! empty($row['is_published']),
            ];

            if ($request->hasFile("variants.{$index}.image_file")) {
                $payload['image'] = 'storage/'.$request->file("variants.{$index}.image_file")->store('products/variants', 'public');
            }

            $existingGallery = array_values(array_filter((array) ($row['existing_gallery'] ?? [])));
            if ($request->hasFile("variants.{$index}.gallery_files")) {
                foreach ($request->file("variants.{$index}.gallery_files") as $gFile) {
                    if ($gFile) {
                        $existingGallery[] = 'storage/'.$gFile->store('products/variants/gallery', 'public');
                    }
                }
            }
            if ($request->has("variants.{$index}.existing_gallery") || $request->hasFile("variants.{$index}.gallery_files")) {
                $payload['gallery_images'] = $existingGallery;
            }

            if (! empty($row['id'])) {
                $variant = ProductVariant::where('product_id', $product->id)->find($row['id']);
                if ($variant) {
                    $variant->update($payload);
                    $keptIds[] = $variant->id;

                    continue;
                }
            }

            $created = ProductVariant::create($payload);
            $keptIds[] = $created->id;
        }

        if ($product->product_type === 'variable') {
            $totalStock = (int) $product->productVariants()->where('is_published', true)->sum('in_stock');
            $product->update(['in_stock' => $totalStock]);
        }
    }

    /**
     * Keep attribute_product and attribute_value_product in sync with selected
     * attribute values and existing product variants so storefront PDPs render options.
     *
     * @param  array<int, mixed>  $attributeValueIds
     */
    private function syncAttributesFromValuesAndVariants(Product $product, array $attributeValueIds = []): void
    {
        $valueIds = collect($attributeValueIds)
            ->merge(
                $product->productVariants()
                    ->get(['attribute_value_ids'])
                    ->flatMap(fn (ProductVariant $v) => (array) ($v->attribute_value_ids ?? []))
            )
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($valueIds)) {
            $product->attributes()->sync([]);

            return;
        }

        $product->attributeValues()->syncWithoutDetaching($valueIds);

        $attributeIds = AttributeValue::whereIn('id', $valueIds)
            ->pluck('attribute_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $product->attributes()->sync($attributeIds);
    }

    private function sanitizeCsvCell(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
