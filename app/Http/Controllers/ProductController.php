<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function products(Request $request): View
    {
        return $this->renderProductListing($request, 'All Products');
    }

    public function productByCategory(Request $request, string $slug): View
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        return $this->renderProductListing($request, $category->name, $category);
    }

    public function productsByBrand(Request $request, string $slug): View
    {
        $brand = Brand::active()->where('slug', $slug)->firstOrFail();

        return $this->renderProductListing($request, $brand->name, null, $brand);
    }

    protected function renderProductListing(
        Request $request,
        string $pageTitle,
        ?Category $category = null,
        ?Brand $brand = null
    ): View {
        $query = Product::visibleInCatalog()
            ->with(['categories', 'brand', 'productVariants', 'images', 'activeOffer'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($category) {
            $childIds = $category->children()->pluck('id')->all();
            $catIds = array_merge([$category->id], $childIds);
            $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $catIds));
        }

        if ($brand) {
            $query->where('brand_id', $brand->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('brand')) {
            $brandSlugs = (array) $request->query('brand');
            $query->whereHas('brand', fn ($q) => $q->whereIn('slug', $brandSlugs));
        }

        if ($request->filled('min_price')) {
            $query->where('regular_price', '>=', (float) $request->query('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('regular_price', '<=', (float) $request->query('max_price'));
        }

        $sortBy = $request->query('sort_by', 'latest');
        match ($sortBy) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, regular_price) DESC'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        $products = $query->paginate(16)->withQueryString();

        $breadcrumbs = ['Home' => route('home'), 'Products' => route('product.all')];
        if ($category) {
            $breadcrumbs[$category->name] = null;
        } elseif ($brand) {
            $breadcrumbs[$brand->name] = null;
        }

        $brands = Brand::active()->orderBy('name')->get();
        $categories = Category::active()->whereNull('parent_id')->with('subcategories')->ordered()->get();
        $attributes = Attribute::with(['attributeValues', 'values'])->get();
        $minPrice = (float) (Product::visibleInCatalog()->min('regular_price') ?? 0);
        $maxPrice = (float) (Product::visibleInCatalog()->max('regular_price') ?? 10000);

        return view('templates.basic.products', compact(
            'pageTitle',
            'products',
            'category',
            'brand',
            'breadcrumbs',
            'brands',
            'categories',
            'attributes',
            'minPrice',
            'maxPrice'
        ));
    }

    public function productDetails(Request $request, ?string $slug = null): View
    {
        abort_if(! $slug, 404);
        $product = Product::published()
            ->where('slug', $slug)
            ->with([
                'brand',
                'categories',
                'activeOffer',
                'productVariants',
                'attributes.attributeValues',
                'attributeValues',
                'images',
                'reviews.user',
            ])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->firstOrFail();

        $pageTitle = $product->meta_title ?: $product->name;
        $images = $product->images;
        $quickView = $request->boolean('quick_view', false);
        $otherProductsTitle = 'You May Also Like';

        $fallbackDesc = trim(strip_tags((string) ($product->summary ?: $product->description)));
        $seoDescription = $product->meta_description ?: ($fallbackDesc !== '' ? mb_substr($fallbackDesc, 0, 160) : $product->name);
        $seoKeywords = is_array($product->meta_keywords)
            ? array_values(array_filter($product->meta_keywords))
            : array_values(array_filter(array_map('trim', explode(',', (string) $product->meta_keywords))));

        $seoContents = (object) [
            'description' => $seoDescription,
            'keywords' => $seoKeywords,
            'social_title' => $product->meta_title ?: $product->name,
            'social_description' => $seoDescription,
            'image' => $product->mainImage(),
            'image_size' => '1000x1500',
        ];

        $categoryIds = $product->categories->pluck('id')->all();
        $otherProducts = Product::visibleInCatalog()
            ->where('id', '!=', $product->id)
            ->when(! empty($categoryIds), fn ($q) => $q->whereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $categoryIds)))
            ->with(['brand', 'images', 'activeOffer', 'productVariants'])
            ->take(8)
            ->get();

        if ($quickView) {
            return view('templates.basic.partials.quick_view', compact('pageTitle', 'product', 'images', 'quickView'));
        }

        return view('templates.basic.product_details', compact(
            'pageTitle',
            'product',
            'images',
            'quickView',
            'otherProductsTitle',
            'otherProducts',
            'seoContents'
        ));
    }

    public function stockByVariant(Request $request, string $slug): JsonResponse
    {
        $product = Product::published()->where('slug', $slug)->firstOrFail();
        $attributeValues = array_map('intval', (array) $request->input('attribute_values', []));
        sort($attributeValues);

        $variant = $product->productVariants()
            ->where('is_published', true)
            ->get()
            ->first(function (ProductVariant $v) use ($attributeValues) {
                $ids = array_map('intval', $v->attribute_value_ids ?? []);
                sort($ids);

                return $ids === $attributeValues;
            });

        if (! $variant) {
            return response()->json([
                'status' => false,
                'in_stock' => 0,
                'price' => $product->effectivePrice(),
                'variant_id' => null,
            ]);
        }

        return response()->json([
            'status' => true,
            'variant_id' => $variant->id,
            'sku' => $variant->sku,
            'in_stock' => $variant->track_inventory ? $variant->in_stock : 9999,
            'regular_price' => (float) $variant->regular_price,
            'sale_price' => $variant->sale_price ? (float) $variant->sale_price : null,
            'price' => $product->effectivePrice($variant),
            'formatted_price' => showAmount($product->effectivePrice($variant)),
        ]);
    }

    public function imagesByVariant(Request $request, int $productId): JsonResponse
    {
        $product = Product::published()->with('images')->findOrFail($productId);

        $images = $product->images->map(fn ($img) => [
            'id' => $img->id,
            'url' => getImage($img->path),
            'is_main' => $img->is_main,
        ])->values();

        return response()->json(['status' => true, 'images' => $images]);
    }

    public function submitReview(Request $request, int $productId): RedirectResponse
    {
        $product = Product::published()->findOrFail($productId);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['required', 'string', 'max:1500'],
            'reviewer_name' => ['nullable', 'string', 'max:100'],
        ]);

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'reviewer_name' => auth()->user()?->name ?? ($validated['reviewer_name'] ?: 'Verified Buyer'),
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'Thank you for your review!');
    }
}
