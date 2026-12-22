<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Services\MediaUploadService;
use App\Support\HomePageSettings;
use App\Support\NavigationSettings;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HomePageSetupController extends Controller
{
    /** @var array<string, string> */
    protected static array $groupMap = [
        'home_marquee_enabled' => 'home',
        'home_marquee_solid_text' => 'home',
        'home_marquee_stroke_text' => 'home',
        'home_trust_marquee_enabled' => 'home',
        'home_latest_heading' => 'home',
        'home_latest_heading_accent' => 'home',
        'home_fresh_arrivals_heading_solid' => 'home',
        'home_fresh_arrivals_heading_stroke' => 'home',
        'home_fresh_arrivals_subtitle' => 'home',
        'home_fresh_arrivals_cta_text' => 'home',
        'home_fresh_arrivals_cta_url' => 'home',
        'home_fresh_arrivals_source_mode' => 'home',
        'home_fresh_arrivals_category_id' => 'home',
        'home_week_fav_heading' => 'home',
        'home_week_fav_heading_accent' => 'home',
        'home_week_fav_source_mode' => 'home',
        'home_week_fav_category_id' => 'home',
        'home_reviews_heading' => 'home',
        'home_reviews_heading_accent' => 'home',
        'home_reviews_subtitle' => 'home',
        'home_instagram_eyebrow' => 'home',
        'home_instagram_title' => 'home',
        'home_instagram_mode' => 'home',
        'megamenu_promo_title' => 'navigation',
        'megamenu_promo_desc' => 'navigation',
        'megamenu_promo_cta_text' => 'navigation',
        'megamenu_promo_cta_url' => 'navigation',
    ];

    /** @var array<int, string> */
    protected static array $booleanKeys = [
        'home_marquee_enabled',
        'home_trust_marquee_enabled',
    ];

    public function __construct(public MediaUploadService $media) {}

    public function index(): View|RedirectResponse
    {
        try {
            $settings = Setting::query()->pluck('value', 'key')->all();

            $allRootCategories = Category::active()
                ->whereNull('parent_id')
                ->withCount(['products' => fn ($q) => $q->published()])
                ->ordered()
                ->get(['id', 'name']);

            $rawLatestCats = Setting::getValue('home_latest_categories', '[]');
            $homeLatestCategories = json_decode((string) $rawLatestCats, true);
            if (! is_array($homeLatestCategories)) {
                $homeLatestCategories = [];
            }

            $homeFreshProductIds = $this->decodeIntList(Setting::getValue('home_fresh_arrivals_product_ids', '[]'));
            $selectedFreshProducts = $this->loadOrderedProducts($homeFreshProductIds);
            $selectedFreshCategoryId = (int) Setting::getValue('home_fresh_arrivals_category_id', 0);
            $selectedFreshCategory = $selectedFreshCategoryId > 0
                ? Category::active()->withCount(['products' => fn ($q) => $q->published()])->find($selectedFreshCategoryId, ['id', 'name', 'parent_id'])
                : null;

            $homeWeekFavProductIds = $this->decodeIntList(Setting::getValue('home_week_fav_product_ids', '[]'));
            $selectedWeekFavProducts = $this->loadOrderedProducts($homeWeekFavProductIds);
            $selectedWeekFavCategoryId = (int) Setting::getValue('home_week_fav_category_id', 0);
            $selectedWeekFavCategory = $selectedWeekFavCategoryId > 0
                ? Category::active()->withCount(['products' => fn ($q) => $q->published()])->find($selectedWeekFavCategoryId, ['id', 'name', 'parent_id'])
                : null;

            $heroBanners = Banner::placement('home_hero')->ordered()->get();
            $offerBanner = Banner::placement('home_offer')->ordered()->first();

            return view('admin.homepage.index', [
                'pageTitle' => 'Home Page Setup',
                'settings' => $settings,
                'sectionMeta' => HomePageSettings::SECTIONS,
                'sectionOrder' => HomePageSettings::sectionOrder(),
                'sectionVisibility' => HomePageSettings::sectionVisibility(),
                'heroBanners' => $heroBanners,
                'offerBanner' => $offerBanner,
                'allRootCategories' => $allRootCategories,
                'homeLatestCategories' => $homeLatestCategories,
                'homeTrustMarqueeItems' => HomePageSettings::trustMarqueeItems(),
                'homeFreshProductIds' => $homeFreshProductIds,
                'selectedFreshProducts' => $selectedFreshProducts,
                'selectedFreshCategory' => $selectedFreshCategory,
                'homeWeekFavProductIds' => $homeWeekFavProductIds,
                'selectedWeekFavProducts' => $selectedWeekFavProducts,
                'selectedWeekFavCategory' => $selectedWeekFavCategory,
                'reviewsConfig' => HomePageSettings::reviewsConfig(),
                'instagramConfig' => HomePageSettings::instagramConfig(),
                'navMenuItems' => NavigationSettings::navMenuItems(),
                'megaMenuColumns' => NavigationSettings::megaMenuColumns(),
                'megaMenuPromo' => NavigationSettings::megaMenuPromo(),
                'navPresets' => NavigationSettings::presets(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Home page setup index failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return redirect()->route('admin.dashboard')
                ->with('error', 'Could not load Home Page Setup right now. Please try again.');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        try {
            $urlValidator = function (string $attribute, mixed $value, Closure $fail): void {
                $url = trim((string) $value);
                if ($url !== '' && ! str_starts_with($url, '/') && ! preg_match('/^https?:\/\/.+/i', $url)) {
                    $fail('URL must start with /, http://, or https://.');
                }
            };

            $request->validate([
                'home_marquee_solid_text' => ['nullable', 'string', 'max:80'],
                'home_marquee_stroke_text' => ['nullable', 'string', 'max:80'],
                'home_trust_marquee_items_list' => ['nullable', 'array'],
                'home_trust_marquee_items_list.*.text' => ['nullable', 'string', 'max:60'],
                'home_latest_heading' => ['nullable', 'string', 'max:60'],
                'home_latest_heading_accent' => ['nullable', 'string', 'max:60'],
                'home_latest_categories_items' => ['nullable', 'array'],
                'home_latest_categories_items.*.id' => ['nullable', 'integer', 'exists:categories,id'],
                'home_latest_categories_items.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
                'home_fresh_arrivals_heading_solid' => ['nullable', 'string', 'max:60'],
                'home_fresh_arrivals_heading_stroke' => ['nullable', 'string', 'max:60'],
                'home_fresh_arrivals_subtitle' => ['nullable', 'string', 'max:300'],
                'home_fresh_arrivals_cta_text' => ['nullable', 'string', 'max:80'],
                'home_fresh_arrivals_cta_url' => ['nullable', 'string', 'max:255', $urlValidator],
                'home_fresh_arrivals_source_mode' => ['nullable', 'in:products,category'],
                'home_fresh_arrivals_category_id' => ['nullable', 'integer', 'exists:categories,id'],
                'home_fresh_arrivals_product_ids_list' => ['nullable', 'array'],
                'home_fresh_arrivals_product_ids_list.*' => ['integer', 'exists:products,id'],
                'home_fresh_arrivals_bg_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'home_week_fav_heading' => ['nullable', 'string', 'max:60'],
                'home_week_fav_heading_accent' => ['nullable', 'string', 'max:60'],
                'home_week_fav_source_mode' => ['nullable', 'in:products,category'],
                'home_week_fav_category_id' => ['nullable', 'integer', 'exists:categories,id'],
                'home_week_fav_product_ids_list' => ['nullable', 'array'],
                'home_week_fav_product_ids_list.*' => ['integer', 'exists:products,id'],
                'home_reviews_heading' => ['nullable', 'string', 'max:60'],
                'home_reviews_heading_accent' => ['nullable', 'string', 'max:60'],
                'home_reviews_subtitle' => ['nullable', 'string', 'max:300'],
                'home_reviews_items_list' => ['nullable', 'array'],
                'home_reviews_items_list.*.name' => ['nullable', 'string', 'max:80'],
                'home_reviews_items_list.*.designation' => ['nullable', 'string', 'max:80'],
                'home_reviews_items_list.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
                'home_reviews_items_list.*.text' => ['nullable', 'string', 'max:500'],
                'home_instagram_eyebrow' => ['nullable', 'string', 'max:120'],
                'home_instagram_title' => ['nullable', 'string', 'max:80'],
                'home_instagram_mode' => ['nullable', 'in:auto,manual'],
                'home_instagram_items_list' => ['nullable', 'array'],
                'home_instagram_items_list.*.title' => ['nullable', 'string', 'max:100'],
                'home_instagram_items_list.*.price' => ['nullable', 'string', 'max:40'],
                'home_instagram_items_list.*.link' => ['nullable', 'string', 'max:255', $urlValidator],
                'home_instagram_items_list.*.existing_image' => ['nullable', 'string', 'max:255'],
                'home_instagram_items_list.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
                'megamenu_promo_title' => ['nullable', 'string', 'max:60'],
                'megamenu_promo_desc' => ['nullable', 'string', 'max:200'],
                'megamenu_promo_cta_text' => ['nullable', 'string', 'max:40'],
                'megamenu_promo_cta_url' => ['nullable', 'string', 'max:255', $urlValidator],
                'megamenu_promo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'nav_menu_items_list' => ['nullable', 'array'],
                'nav_menu_items_list.*.label' => ['nullable', 'string', 'max:40'],
                'nav_menu_items_list.*.url' => ['nullable', 'string', 'max:255', $urlValidator],
                'nav_menu_items_list.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
                'megamenu_columns_list' => ['nullable', 'array', 'max:4'],
                'megamenu_columns_list.*.title' => ['nullable', 'string', 'max:60'],
                'megamenu_columns_list.*.links' => ['nullable', 'array'],
                'megamenu_columns_list.*.links.*.label' => ['nullable', 'string', 'max:60'],
                'megamenu_columns_list.*.links.*.url' => ['nullable', 'string', 'max:255', $urlValidator],
                'megamenu_columns_list.*.links.*.badge' => ['nullable', 'in:,sale,new,hot'],
            ]);

            DB::transaction(function () use ($request): void {
                foreach ($request->only(array_keys(self::$groupMap)) as $key => $value) {
                    if (in_array($key, self::$booleanKeys, true)) {
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
                    }

                    Setting::setValue($key, $value, self::$groupMap[$key]);
                }

                if ($request->boolean('home_latest_categories_present')) {
                    $items = [];
                    $seenIds = [];

                    foreach ((array) $request->input('home_latest_categories_items', []) as $idx => $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $catId = (int) ($item['id'] ?? 0);
                        if ($catId <= 0 || in_array($catId, $seenIds, true)) {
                            continue;
                        }
                        $seenIds[] = $catId;
                        $items[] = [
                            'id' => $catId,
                            'sort_order' => (int) ($item['sort_order'] ?? $idx),
                            'enabled' => filter_var($item['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        ];
                    }

                    usort($items, fn (array $a, array $b) => $a['sort_order'] <=> $b['sort_order']);
                    Setting::setValue('home_latest_categories', json_encode($items, JSON_UNESCAPED_UNICODE), 'home');
                }

                if ($request->boolean('home_trust_marquee_present')) {
                    $trustItems = [];
                    foreach ((array) $request->input('home_trust_marquee_items_list', []) as $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $text = trim((string) ($item['text'] ?? ''));
                        if ($text === '') {
                            continue;
                        }
                        $trustItems[] = [
                            'text' => $text,
                            'italic' => filter_var($item['italic'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        ];
                    }

                    Setting::setValue('home_trust_marquee_items', json_encode($trustItems, JSON_UNESCAPED_UNICODE), 'home');
                }

                if ($request->boolean('home_fresh_arrivals_products_present')) {
                    $ids = $this->sanitizeIdList((array) $request->input('home_fresh_arrivals_product_ids_list', []));
                    Setting::setValue('home_fresh_arrivals_product_ids', json_encode($ids), 'home');
                }

                if ($request->boolean('home_week_fav_products_present')) {
                    $ids = $this->sanitizeIdList((array) $request->input('home_week_fav_product_ids_list', []));
                    Setting::setValue('home_week_fav_product_ids', json_encode($ids), 'home');
                }

                if ($request->boolean('home_reviews_present')) {
                    $reviews = [];
                    foreach ((array) $request->input('home_reviews_items_list', []) as $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $name = trim((string) ($item['name'] ?? ''));
                        $text = trim((string) ($item['text'] ?? ''));
                        if ($name === '' && $text === '') {
                            continue;
                        }
                        $reviews[] = [
                            'name' => $name !== '' ? $name : 'Verified Buyer',
                            'designation' => trim((string) ($item['designation'] ?? 'Verified buyer')),
                            'rating' => max(1, min(5, (int) ($item['rating'] ?? 5))),
                            'text' => $text,
                        ];
                    }

                    Setting::setValue('home_reviews_items', json_encode($reviews, JSON_UNESCAPED_UNICODE), 'home');
                }

                if ($request->boolean('home_instagram_present')) {
                    $igItems = [];
                    $rows = (array) $request->input('home_instagram_items_list', []);
                    foreach ($rows as $idx => $item) {
                        if (! is_array($item)) {
                            continue;
                        }

                        $imagePath = trim((string) ($item['existing_image'] ?? ''));
                        if ($request->hasFile("home_instagram_items_list.{$idx}.image_file")) {
                            $file = $request->file("home_instagram_items_list.{$idx}.image_file");
                            $stored = $file->store('home/instagram', 'public');
                            $imagePath = 'storage/'.$stored;
                        }

                        if ($imagePath === '') {
                            continue;
                        }

                        $igItems[] = [
                            'image' => $imagePath,
                            'title' => trim((string) ($item['title'] ?? '')),
                            'price' => trim((string) ($item['price'] ?? '')),
                            'link' => NavigationSettings::sanitizeUrl((string) ($item['link'] ?? '/products')),
                        ];
                    }

                    Setting::setValue('home_instagram_items', json_encode($igItems, JSON_UNESCAPED_UNICODE), 'home');
                }

                if ($request->boolean('nav_menu_items_present')) {
                    $items = [];
                    foreach ((array) $request->input('nav_menu_items_list', []) as $idx => $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $label = trim((string) ($item['label'] ?? ''));
                        if ($label === '') {
                            continue;
                        }
                        $items[] = [
                            'label' => $label,
                            'url' => NavigationSettings::sanitizeUrl((string) ($item['url'] ?? '/')),
                            'has_megamenu' => filter_var($item['has_megamenu'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            'sort_order' => (int) ($item['sort_order'] ?? $idx),
                            'enabled' => filter_var($item['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        ];
                    }
                    usort($items, fn (array $a, array $b) => $a['sort_order'] <=> $b['sort_order']);
                    Setting::setValue('nav_menu_items', json_encode($items, JSON_UNESCAPED_UNICODE), 'navigation');
                }

                if ($request->boolean('megamenu_columns_present')) {
                    $cols = [];
                    foreach (array_slice((array) $request->input('megamenu_columns_list', []), 0, 4) as $col) {
                        if (! is_array($col)) {
                            continue;
                        }
                        $links = [];
                        foreach ((array) ($col['links'] ?? []) as $link) {
                            if (! is_array($link)) {
                                continue;
                            }
                            $label = trim((string) ($link['label'] ?? ''));
                            if ($label === '') {
                                continue;
                            }
                            $badge = strtolower(trim((string) ($link['badge'] ?? '')));
                            if (! in_array($badge, ['sale', 'new', 'hot'], true)) {
                                $badge = '';
                            }
                            $links[] = [
                                'label' => $label,
                                'url' => NavigationSettings::sanitizeUrl((string) ($link['url'] ?? '/')),
                                'badge' => $badge,
                                'enabled' => filter_var($link['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            ];
                        }
                        $cols[] = [
                            'title' => trim((string) ($col['title'] ?? '')),
                            'enabled' => filter_var($col['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN),
                            'links' => $links,
                        ];
                    }
                    Setting::setValue('megamenu_columns', json_encode($cols, JSON_UNESCAPED_UNICODE), 'navigation');
                }

                if ($request->boolean('megamenu_promo_remove_bg') && ! $request->hasFile('megamenu_promo_file')) {
                    $this->deleteStoredFile((string) Setting::getValue('megamenu_promo_image', ''), 'storage/navigation/megamenu/');
                    Setting::setValue('megamenu_promo_image', '', 'navigation');
                }

                if ($request->hasFile('megamenu_promo_file')) {
                    $this->deleteStoredFile((string) Setting::getValue('megamenu_promo_image', ''), 'storage/navigation/megamenu/');
                    $storedPath = $request->file('megamenu_promo_file')->store('navigation/megamenu', 'public');
                    Setting::setValue('megamenu_promo_image', 'storage/'.$storedPath, 'navigation');
                }

                if ($request->boolean('home_fresh_arrivals_remove_bg') && ! $request->hasFile('home_fresh_arrivals_bg_file')) {
                    $this->deleteStoredFile((string) Setting::getValue('home_fresh_arrivals_bg_image', ''), 'storage/home/fresh-arrivals/');
                    Setting::setValue('home_fresh_arrivals_bg_image', '', 'home');
                }

                if ($request->hasFile('home_fresh_arrivals_bg_file')) {
                    $this->deleteStoredFile((string) Setting::getValue('home_fresh_arrivals_bg_image', ''), 'storage/home/fresh-arrivals/');
                    $storedPath = $request->file('home_fresh_arrivals_bg_file')->store('home/fresh-arrivals', 'public');
                    Setting::setValue('home_fresh_arrivals_bg_image', 'storage/'.$storedPath, 'home');
                }
            });

            $activeTab = (string) $request->input('active_section', '');
            $redirect = back()->with('success', 'Changes saved to your home page.');
            if ($activeTab !== '') {
                $redirect->with('active_section', $activeTab);
            }

            return $redirect;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Home page setup update failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return back()->withInput()->with('error', 'Could not save your changes. Please check your inputs and try again.');
        }
    }

    public function reorder(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'order' => ['required', 'array'],
                'order.*' => ['required', 'string'],
            ]);

            $validKeys = HomePageSettings::defaultOrder();
            $ordered = [];
            foreach ((array) $request->input('order', []) as $key) {
                if (is_string($key) && in_array($key, $validKeys, true) && ! in_array($key, $ordered, true)) {
                    $ordered[] = $key;
                }
            }
            foreach ($validKeys as $key) {
                if (! in_array($key, $ordered, true)) {
                    $ordered[] = $key;
                }
            }

            Setting::setValue('home_section_order', json_encode($ordered), 'home');

            return response()->json([
                'status' => true,
                'order' => $ordered,
                'message' => 'Section order saved.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid section order received.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Home page reorder failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => false,
                'message' => 'Could not save section order. Please try again.',
            ], 500);
        }
    }

    public function toggle(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'section' => ['required', 'string'],
                'enabled' => ['required', 'boolean'],
            ]);

            $section = (string) $request->input('section');
            if (! array_key_exists($section, HomePageSettings::SECTIONS)) {
                return response()->json(['status' => false, 'message' => 'Invalid section key.'], 422);
            }

            $visibility = HomePageSettings::sectionVisibility();
            $visibility[$section] = $request->boolean('enabled');

            Setting::setValue('home_section_visibility', json_encode($visibility), 'home');

            return response()->json([
                'status' => true,
                'section' => $section,
                'enabled' => $visibility[$section],
                'message' => $visibility[$section] ? 'Section is now visible.' : 'Section is now hidden.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid visibility request.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Home page section toggle failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => false,
                'message' => 'Could not update section visibility.',
            ], 500);
        }
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $uploaded = [];

        try {
            $validated = $request->validate([
                'placement' => ['required', 'in:home_hero,home_offer'],
                'title' => ['nullable', 'string', 'max:180'],
                'subtitle' => ['nullable', 'string', 'max:500'],
                'button_text' => ['nullable', 'string', 'max:60'],
                'link' => ['nullable', 'string', 'max:255'],
                'desktop_image_file' => ['nullable', 'image', 'max:5120'],
                'mobile_image_file' => ['nullable', 'image', 'max:5120'],
                'width' => ['nullable', 'string', 'max:32'],
                'sort_order' => ['nullable', 'integer'],
            ]);

            if ($request->hasFile('desktop_image_file')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image_file'), 'banners');
            } else {
                $validated['desktop_image'] = 'assets/images/TSB-Banner1.jpg';
            }

            if ($request->hasFile('mobile_image_file')) {
                $uploaded[] = $validated['mobile_image'] = $this->media->storePublicFile($request->file('mobile_image_file'), 'banners');
            }

            unset($validated['desktop_image_file'], $validated['mobile_image_file']);

            $validated['width'] = trim((string) ($validated['width'] ?? '')) ?: '100%';
            $validated['height'] = $validated['placement'] === 'home_offer' ? '400px' : null;
            $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
            $validated['is_active'] = $request->boolean('is_active', true);

            Banner::create($validated);

            return back()
                ->with('success', $validated['placement'] === 'home_offer' ? 'Offer banner saved.' : 'Hero slide added.')
                ->with('active_section', $validated['placement'] === 'home_offer' ? 'promo_banner' : 'hero');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Home banner create failed', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Could not save banner. Please try again.');
        }
    }

    public function updateBanner(Request $request, Banner $banner): RedirectResponse
    {
        $uploaded = [];

        try {
            if (! in_array($banner->placement, ['home_hero', 'home_offer'], true)) {
                abort(404);
            }

            $validated = $request->validate([
                'title' => ['nullable', 'string', 'max:180'],
                'subtitle' => ['nullable', 'string', 'max:500'],
                'button_text' => ['nullable', 'string', 'max:60'],
                'link' => ['nullable', 'string', 'max:255'],
                'desktop_image_file' => ['nullable', 'image', 'max:5120'],
                'mobile_image_file' => ['nullable', 'image', 'max:5120'],
                'width' => ['nullable', 'string', 'max:32'],
                'sort_order' => ['nullable', 'integer'],
            ]);

            if ($request->hasFile('desktop_image_file')) {
                $uploaded[] = $validated['desktop_image'] = $this->media->storePublicFile($request->file('desktop_image_file'), 'banners');
            }

            if ($request->hasFile('mobile_image_file')) {
                $uploaded[] = $validated['mobile_image'] = $this->media->storePublicFile($request->file('mobile_image_file'), 'banners');
            }

            unset($validated['desktop_image_file'], $validated['mobile_image_file']);

            if ($request->has('width')) {
                $validated['width'] = trim((string) $validated['width']) ?: '100%';
            }
            if ($request->has('sort_order')) {
                $validated['sort_order'] = (int) $validated['sort_order'];
            }
            $validated['is_active'] = $request->boolean('is_active', false);

            $banner->update($validated);

            return back()
                ->with('success', $banner->placement === 'home_offer' ? 'Offer banner updated.' : 'Hero slide updated.')
                ->with('active_section', $banner->placement === 'home_offer' ? 'promo_banner' : 'hero');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->media->cleanupStoredFiles($uploaded);
            Log::error('Home banner update failed', ['error' => $e->getMessage(), 'banner_id' => $banner->id]);

            return back()->withInput()->with('error', 'Could not update banner. Please try again.');
        }
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        try {
            if (! in_array($banner->placement, ['home_hero', 'home_offer'], true)) {
                abort(404);
            }

            $section = $banner->placement === 'home_offer' ? 'promo_banner' : 'hero';
            $banner->delete();

            return back()
                ->with('success', 'Banner deleted.')
                ->with('active_section', $section);
        } catch (\Throwable $e) {
            Log::error('Home banner delete failed', ['error' => $e->getMessage(), 'banner_id' => $banner->id]);

            return back()->with('error', 'Could not delete banner. Please try again.');
        }
    }

    /**
     * @return array<int, int>
     */
    protected function decodeIntList(?string $raw): array
    {
        try {
            $decoded = json_decode((string) ($raw ?? '[]'), true);
            if (! is_array($decoded)) {
                return [];
            }

            return $this->sanitizeIdList($decoded);
        } catch (\Throwable $e) {
            Log::warning('Failed to decode home page ID list', ['error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * @param  array<int, mixed>  $values
     * @return array<int, int>
     */
    protected function sanitizeIdList(array $values): array
    {
        return collect($values)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, int>  $ids
     * @return Collection<int, Product>
     */
    protected function loadOrderedProducts(array $ids): Collection
    {
        try {
            if (empty($ids)) {
                return collect();
            }

            return Product::visibleInCatalog()
                ->whereIn('id', $ids)
                ->with(['images' => fn ($q) => $q->orderByDesc('is_main')->orderBy('sort_order')])
                ->get(['id', 'name', 'sku'])
                ->sortBy(fn (Product $p) => array_search($p->id, $ids, true))
                ->values();
        } catch (\Throwable $e) {
            Log::warning('Failed to load ordered products for home page setup', ['error' => $e->getMessage()]);

            return collect();
        }
    }

    protected function deleteStoredFile(string $path, string $allowedPrefix): void
    {
        try {
            if (str_starts_with($path, $allowedPrefix)) {
                Storage::disk('public')->delete(substr($path, strlen('storage/')));
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to delete old home page media file', ['path' => $path, 'error' => $e->getMessage()]);
        }
    }
}
