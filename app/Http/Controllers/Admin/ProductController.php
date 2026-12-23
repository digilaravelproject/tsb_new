<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\BulkImportJob;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Services\MediaUploadService;
use App\Services\ProductBulkImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    public function bulkImportUploadChunk(Request $request): JsonResponse
    {
        $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1'],
            'chunk' => ['required', 'file', 'max:20480'],
        ]);

        $uploadId = (string) $request->input('upload_id');
        $chunkIndex = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');

        $dir = storage_path('app/bulk-imports/chunks');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $partPath = $dir.DIRECTORY_SEPARATOR."{$uploadId}.zip.part";
        $chunkStream = fopen($request->file('chunk')->getRealPath(), 'rb');
        if (! $chunkStream) {
            return response()->json(['message' => 'Unable to read uploaded chunk.'], 422);
        }

        $mode = $chunkIndex === 0 ? 'wb' : 'ab';
        $targetStream = fopen($partPath, $mode);
        if (! $targetStream) {
            fclose($chunkStream);

            return response()->json(['message' => 'Unable to write chunk on server.'], 500);
        }

        stream_copy_to_stream($chunkStream, $targetStream);
        fclose($chunkStream);
        fclose($targetStream);

        $isDone = ($chunkIndex + 1) >= $totalChunks;
        $storedRelativePath = null;

        if ($isDone) {
            $storedRelativePath = "bulk-imports/chunked-{$uploadId}.zip";
            $finalFullPath = Storage::disk('local')->path($storedRelativePath);
            $finalDir = dirname($finalFullPath);
            if (! is_dir($finalDir)) {
                mkdir($finalDir, 0775, true);
            }
            rename($partPath, $finalFullPath);
        }

        return response()->json([
            'ok' => true,
            'chunk_index' => $chunkIndex,
            'total_chunks' => $totalChunks,
            'done' => $isDone,
            'zip_token' => $isDone ? "chunked-{$uploadId}.zip" : null,
        ]);
    }

    public function bulkImportStore(Request $request, ProductBulkImportService $importer): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
            'images_zip' => ['nullable', 'file', 'mimes:zip', 'max:512000'],
            'chunked_zip_token' => ['nullable', 'string', 'regex:/^chunked-[a-zA-Z0-9_-]{8,64}\.zip$/'],
        ], [
            'csv_file.required' => 'Please choose a CSV file to import.',
            'csv_file.mimes' => 'The uploaded file must be a valid .csv file.',
            'images_zip.mimes' => 'The images archive must be a valid .zip file.',
        ]);

        $csvPath = $request->file('csv_file')->store('bulk-imports', 'local');
        $csvFullPath = Storage::disk('local')->path($csvPath);
        $totalRows = $importer->countCsvRows($csvFullPath);

        if ($totalRows === 0) {
            Storage::disk('local')->delete($csvPath);

            return back()->with('error', 'The uploaded CSV file has no product rows to import.');
        }

        $zipPath = null;
        $chunkedToken = (string) $request->input('chunked_zip_token', '');
        if ($chunkedToken !== '' && Storage::disk('local')->exists("bulk-imports/{$chunkedToken}")) {
            $zipPath = "bulk-imports/{$chunkedToken}";
        } elseif ($request->hasFile('images_zip')) {
            $zipPath = $request->file('images_zip')->store('bulk-imports', 'local');
        }

        BulkImportJob::create([
            'admin_id' => auth('admin')->id(),
            'csv_path' => $csvPath,
            'images_zip_path' => $zipPath,
            'status' => 'pending',
            'total_rows' => $totalRows,
            'processed_rows' => 0,
            'imported_count' => 0,
            'variants_count' => 0,
            'images_count' => 0,
            'is_dismissed' => false,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Bulk import queued ({$totalRows} products). Progress is running live in the bottom-right tracker.");
    }

    public function bulkImportStatus(): JsonResponse
    {
        $job = BulkImportJob::query()
            ->where('is_dismissed', false)
            ->where(function ($q) {
                $q->whereIn('status', ['pending', 'processing'])
                    ->orWhere(function ($q2) {
                        $q2->whereIn('status', ['completed', 'failed'])
                            ->where('updated_at', '>=', now()->subHours(2));
                    });
            })
            ->latest('id')
            ->first();

        return response()->json([
            'job' => $job?->toStatusArray(),
        ]);
    }

    public function bulkImportTick(BulkImportJob $job, ProductBulkImportService $importer): JsonResponse
    {
        $updated = $importer->processNextRow($job);

        return response()->json([
            'job' => $updated->toStatusArray(),
        ]);
    }

    public function bulkImportDismiss(BulkImportJob $job): JsonResponse
    {
        $updates = ['is_dismissed' => true];
        if (in_array($job->status, ['pending', 'processing'], true)) {
            $updates['status'] = 'cancelled';
            $updates['finished_at'] = now();
        }
        $job->update($updates);

        if ($job->status === 'cancelled') {
            if ($job->csv_path && Storage::disk('local')->exists($job->csv_path)) {
                Storage::disk('local')->delete($job->csv_path);
            }
            if ($job->images_zip_path && Storage::disk('local')->exists($job->images_zip_path)) {
                Storage::disk('local')->delete($job->images_zip_path);
            }
        }

        return response()->json([
            'ok' => true,
            'job' => $job->fresh()?->toStatusArray(),
        ]);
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
