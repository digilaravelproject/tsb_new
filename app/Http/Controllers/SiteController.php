<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\LgbtqCollection;
use App\Models\LgbtqPromoBanner;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Services\RecentlyViewedService;
use App\Support\HomePageSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function __construct(
        protected RecentlyViewedService $recentlyViewed
    ) {}

    public function index(): View
    {
        $pageTitle = 'Home';
        $bannerSliders = Banner::placement('home_hero')->active()->ordered()->get();
        $offerBanner = Banner::placement('home_offer')->active()->ordered()->first();

        $featuredCategories = Category::active()
            ->featured()
            ->whereNull('parent_id')
            ->ordered()
            ->take(8)
            ->get();

        $featuredProducts = Product::visibleInCatalog()
            ->featured()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::visibleInCatalog()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(10)
            ->get();

        $bestSellingProducts = Product::visibleInCatalog()
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_count')
            ->take(10)
            ->get();

        $bestSellers = $bestSellingProducts;

        // Recently viewed products
        $recentlyViewed = $this->recentlyViewed->getProducts(8);

        $homeMarquee = [
            'enabled' => filter_var(Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
            'solid' => trim((string) Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')),
            'stroke' => trim((string) Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')),
        ];

        $rawTrustItems = Setting::getValue('home_trust_marquee_items', null);
        $trustItems = $rawTrustItems !== null
            ? json_decode((string) $rawTrustItems, true)
            : [
                ['text' => 'ONLINE SUPPORT', 'italic' => false],
                ['text' => 'FLEXIBLE PAYMENT', 'italic' => true],
                ['text' => 'FREE SHIPPING', 'italic' => false],
                ['text' => 'EASY REFUND', 'italic' => true],
            ];
        if (! is_array($trustItems)) {
            $trustItems = [];
        }
        $homeTrustMarquee = [
            'enabled' => filter_var(Setting::getValue('home_trust_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
            'items' => array_values(array_filter($trustItems, fn ($row) => is_array($row) && trim((string) ($row['text'] ?? '')) !== '')),
        ];

        $homeLatestHeading = [
            'text' => trim((string) Setting::getValue('home_latest_heading', 'Our Latest')),
            'accent' => trim((string) Setting::getValue('home_latest_heading_accent', 'Arrivals')),
        ];

        $dynamicTabCategories = $this->resolveLatestArrivalCategories();
        $latestCategoryProducts = [];
        foreach ($dynamicTabCategories as $tabCategory) {
            $latestCategoryProducts[$tabCategory->id] = $tabCategory->products()
                ->published()
                ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->take(10)
                ->get();
        }

        $homeFreshArrivals = $this->resolveFreshArrivalsData($newArrivals, $bestSellers);
        $homeWeekFav = $this->resolveWeekFavData($bestSellingProducts, $featuredProducts, $newArrivals);
        $homeSectionOrder = HomePageSettings::sectionOrder();
        $homeSectionVisibility = HomePageSettings::sectionVisibility();
        $homeReviewsConfig = HomePageSettings::reviewsConfig();
        $homeInstagramConfig = HomePageSettings::instagramConfig();

        return view('templates.basic.home', compact(
            'pageTitle',
            'bannerSliders',
            'offerBanner',
            'featuredCategories',
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'recentlyViewed',
            'bestSellingProducts',
            'homeMarquee',
            'homeTrustMarquee',
            'homeLatestHeading',
            'dynamicTabCategories',
            'latestCategoryProducts',
            'homeFreshArrivals',
            'homeWeekFav',
            'homeSectionOrder',
            'homeSectionVisibility',
            'homeReviewsConfig',
            'homeInstagramConfig'
        ));
    }

    /**
     * @param  Collection<int, Product>  $bestSellingProducts
     * @param  Collection<int, Product>  $featuredProducts
     * @param  Collection<int, Product>  $newArrivals
     * @return array{
     *     heading: string,
     *     heading_accent: string,
     *     source_mode: string,
     *     products: Collection<int, Product>
     * }
     */
    private function resolveWeekFavData(
        Collection $bestSellingProducts,
        Collection $featuredProducts,
        Collection $newArrivals
    ): array {
        $heading = trim((string) Setting::getValue('home_week_fav_heading', "This Week's"));
        $headingAccent = trim((string) Setting::getValue('home_week_fav_heading_accent', 'Favourites'));

        $sourceMode = (string) Setting::getValue('home_week_fav_source_mode', 'products');
        if (! in_array($sourceMode, ['products', 'category'], true)) {
            $sourceMode = 'products';
        }

        $products = collect();
        if ($sourceMode === 'category') {
            $categoryId = (int) Setting::getValue('home_week_fav_category_id', 0);
            if ($categoryId > 0) {
                $products = Product::visibleInCatalog()
                    ->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId))
                    ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->latest()
                    ->take(12)
                    ->get();
            }
        } else {
            $rawProductIds = Setting::getValue('home_week_fav_product_ids', '[]');
            $productIds = json_decode((string) $rawProductIds, true);
            if (is_array($productIds) && ! empty($productIds)) {
                $orderedIds = collect($productIds)
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn (int $id) => $id > 0)
                    ->unique()
                    ->values()
                    ->all();

                if (! empty($orderedIds)) {
                    $products = Product::visibleInCatalog()
                        ->whereIn('id', $orderedIds)
                        ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                        ->withCount('reviews')
                        ->withAvg('reviews', 'rating')
                        ->get()
                        ->sortBy(fn (Product $p) => array_search($p->id, $orderedIds, true))
                        ->values();
                }
            }
        }

        if ($products->isEmpty()) {
            $products = $bestSellingProducts->isNotEmpty()
                ? $bestSellingProducts
                : ($featuredProducts->isNotEmpty() ? $featuredProducts : $newArrivals);
        }

        return [
            'heading' => $heading !== '' ? $heading : "This Week's",
            'heading_accent' => $headingAccent,
            'source_mode' => $sourceMode,
            'products' => $products,
        ];
    }

    /**
     * @param  Collection<int, Product>  $newArrivals
     * @param  Collection<int, Product>  $bestSellers
     * @return array{
     *     heading_solid: string,
     *     heading_stroke: string,
     *     subtitle: string,
     *     cta_text: string,
     *     cta_url: string,
     *     bg_image_url: string,
     *     source_mode: string,
     *     products: Collection<int, Product>
     * }
     */
    private function resolveFreshArrivalsData(Collection $newArrivals, Collection $bestSellers): array
    {
        $headingSolid = trim((string) Setting::getValue('home_fresh_arrivals_heading_solid', 'Fresh'));
        $headingStroke = trim((string) Setting::getValue('home_fresh_arrivals_heading_stroke', 'Arrivals'));
        $subtitle = trim((string) Setting::getValue(
            'home_fresh_arrivals_subtitle',
            'Two columns, always moving. Add anything to your bag without leaving the page.'
        ));
        $ctaText = trim((string) Setting::getValue('home_fresh_arrivals_cta_text', 'View all products'));
        $rawCtaUrl = trim((string) Setting::getValue('home_fresh_arrivals_cta_url', ''));
        $ctaUrl = ($rawCtaUrl !== '' && (str_starts_with($rawCtaUrl, '/') || preg_match('/^https?:\/\/.+/i', $rawCtaUrl)))
            ? $rawCtaUrl
            : route('product.all');

        $rawBgImage = trim((string) Setting::getValue('home_fresh_arrivals_bg_image', ''));
        $bgImageUrl = $rawBgImage !== ''
            ? asset($rawBgImage)
            : asset('assets/templates/basic/images/fresh-arrivals-bg.jpg');

        $sourceMode = (string) Setting::getValue('home_fresh_arrivals_source_mode', 'products');
        if (! in_array($sourceMode, ['products', 'category'], true)) {
            $sourceMode = 'products';
        }

        $products = collect();
        if ($sourceMode === 'category') {
            $categoryId = (int) Setting::getValue('home_fresh_arrivals_category_id', 0);
            if ($categoryId > 0) {
                $products = Product::visibleInCatalog()
                    ->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId))
                    ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->latest()
                    ->take(12)
                    ->get();
            }
        } else {
            $rawProductIds = Setting::getValue('home_fresh_arrivals_product_ids', '[]');
            $productIds = json_decode((string) $rawProductIds, true);
            if (is_array($productIds) && ! empty($productIds)) {
                $orderedIds = collect($productIds)
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn (int $id) => $id > 0)
                    ->unique()
                    ->values()
                    ->all();

                if (! empty($orderedIds)) {
                    $products = Product::visibleInCatalog()
                        ->whereIn('id', $orderedIds)
                        ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                        ->withCount('reviews')
                        ->withAvg('reviews', 'rating')
                        ->get()
                        ->sortBy(fn (Product $p) => array_search($p->id, $orderedIds, true))
                        ->values();
                }
            }
        }

        if ($products->isEmpty()) {
            $products = collect($newArrivals->all());
            if ($products->count() < 8) {
                $products = $products->concat($bestSellers->all())->unique('id')->values();
            }
        }

        return [
            'heading_solid' => $headingSolid !== '' ? $headingSolid : 'Fresh',
            'heading_stroke' => $headingStroke,
            'subtitle' => $subtitle,
            'cta_text' => $ctaText !== '' ? $ctaText : 'View all products',
            'cta_url' => $ctaUrl,
            'bg_image_url' => $bgImageUrl,
            'source_mode' => $sourceMode,
            'products' => $products,
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    private function resolveLatestArrivalCategories()
    {
        $rawSetting = Setting::getValue('home_latest_categories', null);

        if ($rawSetting === null) {
            return Category::active()
                ->whereNull('parent_id')
                ->whereHas('products', fn ($q) => $q->published())
                ->withCount(['products' => fn ($q) => $q->published()])
                ->orderBy('id', 'asc')
                ->take(3)
                ->get();
        }

        $configs = json_decode((string) $rawSetting, true);
        if (! is_array($configs) || empty($configs)) {
            return collect();
        }

        $orderedIds = collect($configs)
            ->filter(fn ($row) => is_array($row) && filter_var($row['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN) && (int) ($row['id'] ?? 0) > 0)
            ->sortBy(fn ($row) => (int) ($row['sort_order'] ?? 0))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($orderedIds)) {
            return collect();
        }

        return Category::active()
            ->whereNull('parent_id')
            ->whereIn('id', $orderedIds)
            ->withCount(['products' => fn ($q) => $q->published()])
            ->having('products_count', '>', 0)
            ->get()
            ->sortBy(fn (Category $cat) => array_search($cat->id, $orderedIds, true))
            ->values();
    }

    public function lgbtq(): View
    {
        $pageTitle = 'LGBTQ+ Pride Collection';
        $bannerSliders = Banner::placement('lgbtq_hero')->active()->ordered()->get();

        $orderedNames = ['Prothesis', 'Wigs', 'Shoes', 'Nails', 'Makeup Station'];
        $lgbtqSubcategories = Category::active()
            ->whereIn('name', $orderedNames)
            ->get()
            ->sortBy(fn (Category $cat) => array_search($cat->name, $orderedNames, true))
            ->values();

        $subcategoryProducts = [];
        foreach ($lgbtqSubcategories as $subcat) {
            $subcategoryProducts[$subcat->name] = Product::published()
                ->whereHas('categories', fn ($q) => $q->where('categories.id', $subcat->id))
                ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->take(8)
                ->get();
        }

        $allCollections = LgbtqCollection::active()
            ->ordered()
            ->get()
            ->sortBy(fn (LgbtqCollection $c) => empty($c->banner) ? 0 : 1)
            ->values();
        $collections = $allCollections->first();
        $promoBanners = LgbtqPromoBanner::active()->ordered()->get();
        $sections = (object) ['secs' => null];

        return view('templates.basic.lgbtq', compact(
            'pageTitle',
            'bannerSliders',
            'lgbtqSubcategories',
            'subcategoryProducts',
            'allCollections',
            'collections',
            'promoBanners',
            'sections'
        ));
    }

    public function categories(): View
    {
        $pageTitle = 'All Categories';
        $categories = Category::active()
            ->whereNull('parent_id')
            ->with(['subcategories'])
            ->ordered()
            ->get();

        return view('templates.basic.categories', compact('pageTitle', 'categories'));
    }

    public function brands(): View
    {
        $pageTitle = 'All Brands';
        $brands = Brand::active()->withCount('products')->orderBy('name')->get();

        return view('templates.basic.brands', compact('pageTitle', 'brands'));
    }

    public function offers(): View
    {
        $pageTitle = 'Special Offers';
        $offers = Offer::active()->with(['products.images', 'products.brand', 'products.activeOffer'])->get();
        $products = Product::visibleInCatalog()
            ->where(fn ($q) => $q->whereNotNull('sale_price')->orWhereNotNull('offer_id'))
            ->with(['brand', 'categories', 'images', 'activeOffer', 'productVariants'])
            ->paginate(16);

        return view('templates.basic.offers', compact('pageTitle', 'offers', 'products'));
    }

    public function orderTrack(Request $request): View
    {
        $pageTitle = 'Track Order';
        $order = null;
        $orderNumber = trim((string) $request->query('order_number', ''));

        if ($orderNumber !== '') {
            $order = Order::with(['items', 'shippingMethod'])
                ->where('order_number', $orderNumber)
                ->first();
        }

        return view('templates.basic.order_track', compact('pageTitle', 'order', 'orderNumber'));
    }

    public function about(): View
    {
        $page = Page::active()->where('slug', 'about-us')->first();
        $pageTitle = $page?->title ?? 'About Us';
        $sections = null;

        return view('templates.basic.pages', compact('pageTitle', 'page', 'sections'));
    }

    public function faq(): View
    {
        $page = Page::active()->where('slug', 'faq')->first();
        $pageTitle = $page?->title ?? 'FAQ';

        return view('templates.basic.faq', compact('pageTitle', 'page'));
    }

    public function contact(): View
    {
        $pageTitle = 'Contact Us';
        $user = auth()->user();

        return view('templates.basic.contact', compact('pageTitle', 'user'));
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Log::info('Contact inquiry received', $validated);

        return back()->with('success', 'Thank you for reaching out. Our discreet care team will respond shortly.');
    }

    public function policyPages(string $slug): View
    {
        $aliases = [
            'terms-and-conditions' => 'terms-of-service',
            'return-policy' => 'refund-policy',
        ];
        $resolvedSlug = $aliases[$slug] ?? $slug;

        $page = Page::active()
            ->whereIn('slug', array_unique([$slug, $resolvedSlug]))
            ->firstOrFail();
        $pageTitle = $page->title;

        return view('templates.basic.policy', compact('pageTitle', 'page'));
    }

    public function subscribe(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            Subscriber::updateOrCreate(
                ['email' => strtolower($validated['email'])],
                ['name' => $validated['name'] ?? null, 'source' => 'footer']
            );

            if ($request->expectsJson()) {
                return response()->json(['status' => true, 'message' => 'Subscribed successfully!']);
            }

            return back()->with('success', 'Thank you for subscribing to The Secret Boutique.');
        } catch (\Throwable $e) {
            Log::error('Newsletter subscribe failed', ['error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Could not subscribe right now.'], 500);
            }

            return back()->with('error', 'Could not subscribe right now.');
        }
    }

    public function popupSubmit(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            Subscriber::updateOrCreate(
                ['email' => strtolower($validated['email'])],
                ['name' => $validated['name'] ?? null, 'source' => 'lgbtq_popup']
            );

            if ($request->expectsJson()) {
                return response()->json(['status' => true, 'message' => 'Welcome to Pride Studio!']);
            }

            return back()->with('success', 'Welcome to Pride Studio!');
        } catch (\Throwable $e) {
            Log::error('LGBTQ popup subscribe failed', ['error' => $e->getMessage()]);

            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => 'Could not subscribe right now.'], 500);
            }

            return back()->with('error', 'Could not subscribe right now.');
        }
    }

    public function cookieAccept(): JsonResponse
    {
        Cookie::queue('gdpr_cookie', 'accepted', 60 * 24 * 365);

        return response()->json(['success' => true]);
    }

    public function cookiePolicy(): View
    {
        $page = Page::active()->where('slug', 'privacy-policy')->first();
        $pageTitle = $page?->title ?? 'Cookie & Privacy Policy';

        return view('templates.basic.policy', compact('pageTitle', 'page'));
    }
}
