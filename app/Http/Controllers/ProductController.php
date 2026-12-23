<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\ProductCatalogService;
use App\Services\RecentlyViewedService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ProductCatalogService $catalogService,
        protected RecentlyViewedService $recentlyViewed
    ) {}

    public function products(Request $request): View|JsonResponse
    {
        return $this->renderProductListing($request, 'All Products');
    }

    public function productByCategory(Request $request, string $slug): View|JsonResponse
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        return $this->renderProductListing($request, $category->name, $category);
    }

    public function productsByBrand(Request $request, string $slug): View|JsonResponse
    {
        $brand = Brand::active()->where('slug', $slug)->firstOrFail();

        return $this->renderProductListing($request, $brand->name, null, $brand);
    }

    protected function renderProductListing(
        Request $request,
        string $pageTitle,
        ?Category $category = null,
        ?Brand $brand = null
    ): View|JsonResponse {
        $baseScope = Product::visibleInCatalog();

        if ($category) {
            $childIds = $category->children()->pluck('id')->all();
            $catIds = array_merge([$category->id], $childIds);
            $baseScope->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $catIds));
        }

        if ($brand) {
            $baseScope->where('brand_id', $brand->id);
        }

        $inStockCount = (clone $baseScope)->where(function ($q) {
            $q->where('track_inventory', false)
                ->orWhere('in_stock', '>', 0);
        })->count();

        $outOfStockCount = (clone $baseScope)->where('track_inventory', true)
            ->where('in_stock', '<=', 0)
            ->count();

        $query = (clone $baseScope)
            ->with(['categories', 'brand', 'productVariants', 'attributeValues', 'attributes', 'images', 'activeOffer'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = $this->catalogService->escapeLike($search);
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('summary', 'like', "%{$escaped}%")
                    ->orWhere('sku', 'like', "%{$escaped}%");
            });
        }

        if ($request->filled('brand')) {
            $rawBrands = $request->query('brand');
            $brandSlugs = is_array($rawBrands)
                ? $rawBrands
                : explode(',', (string) $rawBrands);
            $brandSlugs = array_values(array_filter(array_map('trim', $brandSlugs)));
            if ($brandSlugs !== []) {
                $query->whereHas('brand', fn ($q) => $q->whereIn('slug', $brandSlugs));
            }
        }

        if ($request->filled('attribute_values')) {
            $rawAttrs = $request->query('attribute_values');
            $attrIds = is_array($rawAttrs)
                ? $rawAttrs
                : explode(',', (string) $rawAttrs);
            $attrIds = array_values(array_filter(array_map('intval', $attrIds)));
            if ($attrIds !== []) {
                $query->whereHas('attributeValues', fn ($q) => $q->whereIn('attribute_values.id', $attrIds));
            }
        }

        $availability = $request->query('availability');
        if ($availability === 'in_stock') {
            $query->where(function ($q) {
                $q->where('track_inventory', false)
                    ->orWhere('in_stock', '>', 0);
            });
        } elseif ($availability === 'out_of_stock') {
            $query->where('track_inventory', true)->where('in_stock', '<=', 0);
        }

        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(NULLIF(sale_price, 0), regular_price) >= ?', [(float) $request->query('min_price')]);
        }
        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(NULLIF(sale_price, 0), regular_price) <= ?', [(float) $request->query('max_price')]);
        }

        $sortBy = $request->query('sort_by', 'featured');
        match ($sortBy) {
            'price_asc', 'price_lth' => $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), regular_price) ASC'),
            'price_desc', 'price_htl' => $query->orderByRaw('COALESCE(NULLIF(sale_price, 0), regular_price) DESC'),
            'alpha_asc' => $query->orderBy('name', 'asc'),
            'alpha_desc' => $query->orderBy('name', 'desc'),
            'oldest' => $query->orderBy('id', 'asc'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            'featured', 'latest' => $query->latest(),
            default => $query->latest(),
        };

        $perPage = (int) $request->query('per_page', 12);
        if (! in_array($perPage, [9, 12, 16, 24], true)) {
            $perPage = 12;
        }

        $products = $query->paginate($perPage)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            $appendOnly = $request->boolean('append');

            return response()->json([
                'html' => view('templates.basic.partials.products_filter', compact('products', 'appendOnly'))->render(),
                'items_html' => view('templates.basic.partials.products_filter_items', compact('products'))->render(),
                'total_products' => $products->total(),
                'first_item' => $products->firstItem() ?? 0,
                'last_item' => $products->lastItem() ?? 0,
                'count' => $products->count(),
                'has_more' => $products->hasMorePages(),
                'next_page_url' => $products->nextPageUrl(),
                'current_page' => $products->currentPage(),
            ]);
        }

        $breadcrumbs = ['Home' => route('home'), 'Products' => route('product.all')];
        if ($category) {
            $breadcrumbs[$category->name] = null;
        } elseif ($brand) {
            $breadcrumbs[$brand->name] = null;
        }

        $brands = Brand::active()->orderBy('name')->get();
        $categories = Category::active()
            ->whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->visibleInCatalog()])
            ->with('subcategories')
            ->ordered()
            ->get();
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
            'maxPrice',
            'inStockCount',
            'outOfStockCount'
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

        $this->hydrateMissingAttributes($product);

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

        // Add to recently viewed (skip for quick view)
        if (! $quickView) {
            $this->recentlyViewed->add($product->id);
        }

        // Smart Related Products: Prioritize same category, then best sellers, then latest
        $otherProducts = $this->getSmartRelatedProducts($product, $categoryIds, 8);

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

    /**
     * Backfill missing attribute_product / attribute_value_product relations in memory
     * so existing variable products with variants always render their option selectors.
     */
    protected function hydrateMissingAttributes(Product $product): void
    {
        $publishedVariants = $product->productVariants->where('is_published', true);
        if ($publishedVariants->isEmpty() && $product->attributeValues->isEmpty()) {
            return;
        }

        if ($product->attributeValues->isEmpty()) {
            $valueIds = $publishedVariants
                ->flatMap(fn ($variant) => (array) ($variant->attribute_value_ids ?? []))
                ->map(fn ($id) => (int) $id)
                ->filter(fn (int $id) => $id > 0)
                ->unique()
                ->values()
                ->all();

            if (! empty($valueIds)) {
                $values = AttributeValue::with('attribute')
                    ->whereIn('id', $valueIds)
                    ->get();
                $product->setRelation('attributeValues', $values);
            }
        }

        if ($product->attributes->isEmpty() && $product->attributeValues->isNotEmpty()) {
            $attributeIds = $product->attributeValues
                ->pluck('attribute_id')
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (! empty($attributeIds)) {
                $attributes = Attribute::with('attributeValues')
                    ->whereIn('id', $attributeIds)
                    ->get();
                $product->setRelation('attributes', $attributes);
            }
        }

        if ($publishedVariants->isNotEmpty() && $product->attributes->isNotEmpty() && $product->product_type !== Status::PRODUCT_TYPE_VARIABLE) {
            $product->product_type = Status::PRODUCT_TYPE_VARIABLE;
        }
    }

    /**
     * Remove a product from recently viewed (AJAX)
     */
    public function removeRecentlyViewed(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $this->recentlyViewed->remove((int) $request->product_id);

        return response()->json([
            'status' => true,
            'message' => 'Product removed from recently viewed.',
            'count' => $this->recentlyViewed->count(),
        ]);
    }

    /**
     * Clear all recently viewed (AJAX)
     */
    public function clearRecentlyViewed(): JsonResponse
    {
        $this->recentlyViewed->clear();

        return response()->json([
            'status' => true,
            'message' => 'Recently viewed cleared.',
        ]);
    }

    /**
     * Get recently viewed products (for sidebar/widget)
     */
    public function getRecentlyViewed(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 10);
        $products = $this->recentlyViewed->getProducts($limit);

        return response()->json([
            'status' => true,
            'products' => $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => $p->formattedPrice(),
                'sale_price' => $p->salePrice() ? $p->formattedSalePrice() : null,
                'image' => $p->mainImage(),
                'brand' => $p->brand?->name,
                'rating' => round((float) $p->reviews_avg_rating ?? 0, 1),
                'reviews_count' => $p->reviews_count ?? 0,
            ])->values(),
        ]);
    }

    public function stockByVariant(Request $request, string $slug): JsonResponse
    {
        if (! $request->filled('attribute_values') && $request->filled('variant')) {
            $request->merge(['attribute_values' => (array) $request->input('variant')]);
        }

        $validated = $request->validate([
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['integer'],
        ]);

        $product = Product::published()->where('slug', $slug)->firstOrFail();
        $variant = $this->catalogService->findVariantByAttributes($product, $validated['attribute_values'] ?? []);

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
            'formatted_regular_price' => $variant->regular_price ? showAmount($variant->regular_price) : null,
            'sale_price' => $variant->sale_price ? (float) $variant->sale_price : null,
            'price' => $product->effectivePrice($variant),
            'formatted_price' => showAmount($product->effectivePrice($variant)),
        ]);
    }

    public function imagesByVariant(Request $request, int $productId): JsonResponse
    {
        $product = Product::published()->with(['images', 'productVariants'])->findOrFail($productId);

        $rawAttrValues = $request->input('attribute_values');
        if (is_string($rawAttrValues)) {
            $decoded = json_decode($rawAttrValues, true);
            $attrIds = is_array($decoded) ? array_values(array_map('intval', array_filter($decoded, 'is_numeric'))) : [];
        } elseif (is_array($rawAttrValues)) {
            $attrIds = array_values(array_map('intval', array_filter($rawAttrValues, 'is_numeric')));
        } else {
            $attrIds = [];
        }

        $variant = ! empty($attrIds)
            ? $this->catalogService->findVariantByAttributes($product, $attrIds)
            : null;

        $productImages = $product->images ?? collect();
        $images = collect();
        $seenPaths = [];

        $normalizePath = static fn (string $path): string => ltrim(str_replace('\\', '/', $path), '/');

        $pushPath = function (string $path, int|string $id) use (&$images, &$seenPaths, $productImages, $normalizePath) {
            $norm = $normalizePath($path);
            if ($norm === '' || isset($seenPaths[$norm])) {
                return;
            }
            $seenPaths[$norm] = true;

            $existing = $productImages->first(fn ($img) => $normalizePath((string) $img->path) === $norm);
            if ($existing) {
                $images->push($existing);

                return;
            }

            $images->push((object) [
                'id' => $id,
                'path' => $path,
                'full_url' => getImage($path),
                'is_main' => $images->isEmpty(),
            ]);
        };

        $hasVariantMedia = false;

        if ($variant) {
            if (! empty($variant->image)) {
                $pushPath((string) $variant->image, 'v-'.$variant->id);
                $hasVariantMedia = true;
            }
            if (is_array($variant->gallery_images)) {
                foreach ($variant->gallery_images as $idx => $gPath) {
                    if (is_string($gPath) && $gPath !== '') {
                        $pushPath($gPath, 'v-'.$variant->id.'-'.$idx);
                        $hasVariantMedia = true;
                    }
                }
            }
        }

        // Only fall back to product media when the selected variant has NO image/gallery of its own
        if (! $hasVariantMedia) {
            if (! empty($product->main_image)) {
                $pushPath((string) $product->main_image, 'p-'.$product->id);
            }
            foreach ($productImages as $img) {
                $pushPath((string) $img->path, $img->id);
            }
        }

        $activeTemplate = activeTemplate();
        $html = view($activeTemplate.'partials.product_images', [
            'product' => $product,
            'images' => $images,
        ])->render();

        return response()->json([
            'error' => false,
            'status' => true,
            'media_ids' => $images->pluck('id')->values()->all(),
            'images' => $html,
        ]);
    }

    /**
     * Get smart related products based on category, sales, and recency
     */
    protected function getSmartRelatedProducts(Product $product, array $categoryIds, int $limit = 8): Collection
    {
        // Priority 1: Same category products (excluding current)
        $sameCategory = Product::visibleInCatalog()
            ->where('id', '!=', $product->id)
            ->when(! empty($categoryIds), fn ($q) => $q->whereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $categoryIds)))
            ->with(['brand', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->inRandomOrder()
            ->take($limit)
            ->get();

        // If we have enough from same category, return them
        if ($sameCategory->count() >= $limit) {
            return $sameCategory->take($limit);
        }

        // Priority 2: Best sellers from same category
        $remaining = $limit - $sameCategory->count();
        $excludeIds = $sameCategory->pluck('id')->push($product->id)->all();

        $categoryBestSellers = Product::visibleInCatalog()
            ->whereNotIn('id', $excludeIds)
            ->when(! empty($categoryIds), fn ($q) => $q->whereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $categoryIds)))
            ->with(['brand', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_count')
            ->take($remaining)
            ->get();

        $combined = $sameCategory->concat($categoryBestSellers);

        // If still not enough, fill with latest products from same category
        if ($combined->count() < $limit) {
            $remaining = $limit - $combined->count();
            $excludeIds = $combined->pluck('id')->push($product->id)->all();

            $latestFromCategory = Product::visibleInCatalog()
                ->whereNotIn('id', $excludeIds)
                ->when(! empty($categoryIds), fn ($q) => $q->whereHas('categories', fn ($cq) => $cq->whereIn('categories.id', $categoryIds)))
                ->with(['brand', 'images', 'activeOffer', 'productVariants'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->take($remaining)
                ->get();

            $combined = $combined->concat($latestFromCategory);
        }

        // Final fallback: if still not enough, get global best sellers / latest
        if ($combined->count() < $limit) {
            $remaining = $limit - $combined->count();
            $excludeIds = $combined->pluck('id')->push($product->id)->all();

            $fallback = Product::visibleInCatalog()
                ->whereNotIn('id', $excludeIds)
                ->with(['brand', 'images', 'activeOffer', 'productVariants'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->orderByDesc('reviews_count')
                ->latest()
                ->take($remaining)
                ->get();

            $combined = $combined->concat($fallback);
        }

        return $combined->take($limit);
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

        try {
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
        } catch (\Throwable $e) {
            Log::error('Product review submit failed', ['product_id' => $product->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Could not submit review right now. Please try again.');
        }
    }
}
