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
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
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
        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']) . '-' . Str::lower(Str::random(4));

        if ($request->hasFile('main_image_file')) {
            $validated['main_image'] = 'storage/' . $request->file('main_image_file')->store('products', 'public');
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

            return $product;
        });

        if ($request->input('after_save') === 'stay') {
            return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product created! You can now fine-tune variants.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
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
        if (! empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        if ($request->hasFile('main_image_file')) {
            $validated['main_image'] = 'storage/' . $request->file('main_image_file')->store('products', 'public');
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
        });

        if ($request->input('after_save') === 'stay') {
            return redirect()->route('admin.products.edit', $product->id)->with('success', 'Product updated.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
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

        foreach ($combinations as $combo) {
            $ids = collect($combo)->pluck('id')->sort()->values()->all();
            $exists = $product->productVariants()
                ->get()
                ->first(function (ProductVariant $v) use ($ids) {
                    $existingIds = collect($v->attribute_value_ids ?? [])->map(fn ($id) => (int) $id)->sort()->values()->all();

                    return $existingIds === $ids;
                });

            if ($exists) {
                continue;
            }

            $name = collect($combo)->pluck('name')->implode(' / ');
            $skuSuffix = collect($combo)->map(fn (AttributeValue $v) => strtoupper(Str::slug($v->name)))->implode('-');

            ProductVariant::create([
                'product_id' => $product->id,
                'name' => $name,
                'sku' => "{$baseSku}-{$skuSuffix}",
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

        return redirect()
            ->route('admin.products.edit', $product->id)
            ->with('success', $createdCount > 0 ? "{$createdCount} variant(s) generated automatically." : 'All selected combinations already exist.');
    }

    public function duplicate(Product $product): RedirectResponse
    {
        $product->load(['categories', 'attributeValues', 'images', 'productVariants']);

        $copy = DB::transaction(function () use ($product) {
            $clone = $product->replicate(['slug', 'sku', 'total_sold']);
            $clone->name = $product->name . ' (Copy)';
            $clone->slug = Str::slug($clone->name) . '-' . Str::lower(Str::random(4));
            $clone->sku = $product->sku ? $product->sku . '-COPY-' . strtoupper(Str::random(3)) : null;
            $clone->is_published = false;
            $clone->save();

            $clone->categories()->sync($product->categories->pluck('id')->all());
            $clone->attributeValues()->sync($product->attributeValues->pluck('id')->all());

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
                $vClone->sku = $variant->sku ? $variant->sku . '-' . strtoupper(Str::random(3)) : null;
                $vClone->save();
            }

            return $clone;
        });

        return redirect()->route('admin.products.edit', $copy->id)->with('success', 'Product duplicated! Review and publish when ready.');
    }

    public function togglePublish(Product $product): RedirectResponse
    {
        $product->update(['is_published' => ! $product->is_published]);

        return back()->with('success', $product->is_published ? 'Product published.' : 'Product moved to draft.');
    }

    public function destroyImage(ProductImage $image): RedirectResponse
    {
        $image->delete();

        return back()->with('success', 'Gallery image removed.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    protected function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . ($ignoreId ?? 'NULL')],
            'sku' => ['nullable', 'string', 'max:100'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'offer_id' => ['nullable', 'exists:offers,id'],
            'product_type' => ['required', 'in:simple,variable'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['required', 'integer', 'min:0'],
            'alert_quantity' => ['nullable', 'integer', 'min:0'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'main_image' => ['nullable', 'string', 'max:255'],
        ]);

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
                'path' => 'storage/' . $file->store('products/gallery', 'public'),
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
                $payload['image'] = 'storage/' . $request->file("variants.{$index}.image_file")->store('products/variants', 'public');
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

        if ($product->product_type === 'variable' && ! empty($keptIds)) {
            $totalStock = (int) $product->productVariants()->where('is_published', true)->sum('in_stock');
            $product->update(['in_stock' => $totalStock]);
        }
    }
}
