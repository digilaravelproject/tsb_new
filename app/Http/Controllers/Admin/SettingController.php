<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Services\GoKwikService;
use App\Services\SmsService;
use App\Support\NavigationSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** @var array<string, string> */
    protected static array $groupMap = [
        'site_name' => 'general',
        'site_tagline' => 'general',
        'cur_sym' => 'general',
        'cur_text' => 'general',
        'contact_email' => 'general',
        'contact_phone' => 'general',
        'store_address' => 'general',
        'cod' => 'general',
        'cod_enabled' => 'general',
        'guest_checkout' => 'general',
        'user_login_mode' => 'general',
        'free_shipping_threshold' => 'general',
        'razorpay_enabled' => 'razorpay',
        'razorpay_key_id' => 'razorpay',
        'razorpay_key_secret' => 'razorpay',
        'razorpay_webhook_secret' => 'razorpay',
        'shiprocket_enabled' => 'shiprocket',
        'shiprocket_email' => 'shiprocket',
        'shiprocket_password' => 'shiprocket',
        'shiprocket_pickup_location' => 'shiprocket',
        'shiprocket_webhook_token' => 'shiprocket',
        'sms_driver' => 'sms',
        'sms_sender_id' => 'sms',
        'sms_entity_id' => 'sms',
        'sms_api_token' => 'sms',
        'sms_dlt_template_id' => 'sms',
        'sms_custom_method' => 'sms',
        'sms_custom_url' => 'sms',
        'sms_templates' => 'sms',
        'otp_channel' => 'sms',
        'gokwik_master_disabled' => 'gokwik',
        'gokwik_enabled' => 'gokwik',
        'gokwik_environment' => 'gokwik',
        'gokwik_merchant_id' => 'gokwik',
        'gokwik_app_id' => 'gokwik',
        'gokwik_app_secret' => 'gokwik',
        'gokwik_webhook_secret' => 'gokwik',
        'gokwik_api_url' => 'gokwik',
        'gokwik_checkout_js_url' => 'gokwik',
        'kwikpass_enabled' => 'gokwik',
        'kwikpass_pdp_base_url' => 'gokwik',
        'kwikpass_jwt_secret' => 'gokwik',
        'kwikpass_jwe_secret' => 'gokwik',
        'gokwik_show_in_cart_drawer' => 'gokwik',
        'gokwik_show_in_cart_page' => 'gokwik',
        'gokwik_show_in_checkout' => 'gokwik',
        'gokwik_cod_enabled' => 'gokwik',
        'gokwik_auto_shiprocket' => 'gokwik',
        'gokwik_send_sms' => 'gokwik',
        'smart_cart_enabled' => 'smart_cart',
        'smart_cart_bogo_enabled' => 'smart_cart',
        'smart_cart_offer_type' => 'smart_cart',
        'smart_cart_bogo_buy_qty' => 'smart_cart',
        'smart_cart_bogo_free_qty' => 'smart_cart',
        'smart_cart_offer_badge' => 'smart_cart',
        'smart_cart_coupon_code' => 'smart_cart',
        'smart_cart_upsell_enabled' => 'smart_cart',
        'smart_cart_upsell_title' => 'smart_cart',
        'shiprocket_auto_push' => 'shiprocket',
        'home_marquee_enabled' => 'home',
        'home_marquee_solid_text' => 'home',
        'home_marquee_stroke_text' => 'home',
        'home_trust_marquee_enabled' => 'home',
        'home_trust_marquee_items' => 'home',
        'home_latest_heading' => 'home',
        'home_latest_heading_accent' => 'home',
        'home_latest_categories' => 'home',
        'home_fresh_arrivals_heading_solid' => 'home',
        'home_fresh_arrivals_heading_stroke' => 'home',
        'home_fresh_arrivals_subtitle' => 'home',
        'home_fresh_arrivals_cta_text' => 'home',
        'home_fresh_arrivals_cta_url' => 'home',
        'home_fresh_arrivals_bg_image' => 'home',
        'home_fresh_arrivals_source_mode' => 'home',
        'home_fresh_arrivals_product_ids' => 'home',
        'home_fresh_arrivals_category_id' => 'home',
        'home_week_fav_heading' => 'home',
        'home_week_fav_heading_accent' => 'home',
        'home_week_fav_source_mode' => 'home',
        'home_week_fav_product_ids' => 'home',
        'home_week_fav_category_id' => 'home',
        'nav_menu_items' => 'navigation',
        'megamenu_columns' => 'navigation',
        'megamenu_promo_title' => 'navigation',
        'megamenu_promo_image' => 'navigation',
        'megamenu_promo_desc' => 'navigation',
        'megamenu_promo_cta_text' => 'navigation',
        'megamenu_promo_cta_url' => 'navigation',
    ];

    /** @var array<int, string> */
    protected static array $booleanKeys = [
        'cod',
        'cod_enabled',
        'guest_checkout',
        'razorpay_enabled',
        'shiprocket_enabled',
        'shiprocket_auto_push',
        'gokwik_master_disabled',
        'gokwik_enabled',
        'kwikpass_enabled',
        'gokwik_show_in_cart_drawer',
        'gokwik_show_in_cart_page',
        'gokwik_show_in_checkout',
        'gokwik_cod_enabled',
        'gokwik_auto_shiprocket',
        'gokwik_send_sms',
        'smart_cart_enabled',
        'smart_cart_bogo_enabled',
        'smart_cart_upsell_enabled',
        'home_marquee_enabled',
        'home_trust_marquee_enabled',
    ];

    public function index(SmsService $smsService): View
    {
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

        $rawTrustItems = Setting::getValue('home_trust_marquee_items', null);
        $homeTrustMarqueeItems = $rawTrustItems !== null
            ? (json_decode((string) $rawTrustItems, true) ?: [])
            : [
                ['text' => 'ONLINE SUPPORT', 'italic' => false],
                ['text' => 'FLEXIBLE PAYMENT', 'italic' => true],
                ['text' => 'FREE SHIPPING', 'italic' => false],
                ['text' => 'EASY REFUND', 'italic' => true],
            ];
        if (! is_array($homeTrustMarqueeItems)) {
            $homeTrustMarqueeItems = [];
        }

        $rawFreshProductIds = Setting::getValue('home_fresh_arrivals_product_ids', '[]');
        $homeFreshProductIds = json_decode((string) $rawFreshProductIds, true);
        if (! is_array($homeFreshProductIds)) {
            $homeFreshProductIds = [];
        }
        $homeFreshProductIds = array_values(array_unique(array_filter(array_map('intval', $homeFreshProductIds), fn (int $id) => $id > 0)));

        $selectedFreshProducts = empty($homeFreshProductIds)
            ? collect()
            : Product::visibleInCatalog()
                ->whereIn('id', $homeFreshProductIds)
                ->with(['images' => fn ($q) => $q->orderByDesc('is_main')->orderBy('sort_order')])
                ->get(['id', 'name', 'sku'])
                ->sortBy(fn (Product $p) => array_search($p->id, $homeFreshProductIds, true))
                ->values();

        $selectedFreshCategoryId = (int) Setting::getValue('home_fresh_arrivals_category_id', 0);
        $selectedFreshCategory = $selectedFreshCategoryId > 0
            ? Category::active()
                ->withCount(['products' => fn ($q) => $q->published()])
                ->find($selectedFreshCategoryId, ['id', 'name', 'parent_id'])
            : null;

        $rawWeekFavProductIds = Setting::getValue('home_week_fav_product_ids', '[]');
        $homeWeekFavProductIds = json_decode((string) $rawWeekFavProductIds, true);
        if (! is_array($homeWeekFavProductIds)) {
            $homeWeekFavProductIds = [];
        }
        $homeWeekFavProductIds = array_values(array_unique(array_filter(array_map('intval', $homeWeekFavProductIds), fn (int $id) => $id > 0)));

        $selectedWeekFavProducts = empty($homeWeekFavProductIds)
            ? collect()
            : Product::visibleInCatalog()
                ->whereIn('id', $homeWeekFavProductIds)
                ->with(['images' => fn ($q) => $q->orderByDesc('is_main')->orderBy('sort_order')])
                ->get(['id', 'name', 'sku'])
                ->sortBy(fn (Product $p) => array_search($p->id, $homeWeekFavProductIds, true))
                ->values();

        $selectedWeekFavCategoryId = (int) Setting::getValue('home_week_fav_category_id', 0);
        $selectedWeekFavCategory = $selectedWeekFavCategoryId > 0
            ? Category::active()
                ->withCount(['products' => fn ($q) => $q->published()])
                ->find($selectedWeekFavCategoryId, ['id', 'name', 'parent_id'])
            : null;

        return view('admin.settings.index', [
            'pageTitle' => 'Store Settings',
            'settings' => $settings,
            'smsTemplates' => $smsService->getTemplates(),
            'allRootCategories' => $allRootCategories,
            'homeLatestCategories' => $homeLatestCategories,
            'homeTrustMarqueeItems' => $homeTrustMarqueeItems,
            'homeFreshProductIds' => $homeFreshProductIds,
            'selectedFreshProducts' => $selectedFreshProducts,
            'selectedFreshCategory' => $selectedFreshCategory,
            'homeWeekFavProductIds' => $homeWeekFavProductIds,
            'selectedWeekFavProducts' => $selectedWeekFavProducts,
            'selectedWeekFavCategory' => $selectedWeekFavCategory,
            'navMenuItems' => NavigationSettings::navMenuItems(),
            'megaMenuColumns' => NavigationSettings::megaMenuColumns(),
            'megaMenuPromo' => NavigationSettings::megaMenuPromo(),
            'navPresets' => NavigationSettings::presets(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'user_login_mode' => ['nullable', 'in:otp_only,password_only,both'],
            'sms_driver' => ['nullable', 'in:log,custom,twilio'],
            'sms_custom_method' => ['nullable', 'in:GET,POST'],
            'otp_channel' => ['nullable', 'string', 'max:50'],
            'gokwik_environment' => ['nullable', 'in:sandbox,production'],
            'gokwik_api_url' => ['nullable', 'url', 'max:255'],
            'gokwik_checkout_js_url' => ['nullable', 'url', 'max:255'],
            'kwikpass_pdp_base_url' => ['nullable', 'url', 'max:255'],
            'shiprocket_email' => ['nullable', 'email', 'max:150'],
            'shiprocket_webhook_token' => ['nullable', 'string', 'max:255'],
            'sms_custom_url' => ['nullable', 'string', 'max:1000', 'regex:/^https?:\/\/.+/i'],
            'sms_api_token' => ['nullable', 'string', 'max:500'],
            'sms_entity_id' => ['nullable', 'string', 'max:100'],
            'sms_templates_items' => ['nullable', 'array'],
            'sms_templates_items.*.key' => ['nullable', 'string', 'max:80'],
            'sms_templates_items.*.name' => ['nullable', 'string', 'max:120'],
            'sms_templates_items.*.template_id' => ['nullable', 'string', 'max:100'],
            'sms_templates_items.*.message' => ['nullable', 'string', 'max:1000'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'smart_cart_offer_type' => ['nullable', 'in:bogo,free_gift_threshold,coupon_promo'],
            'smart_cart_bogo_buy_qty' => ['nullable', 'integer', 'min:2', 'max:20'],
            'smart_cart_bogo_free_qty' => ['nullable', 'integer', 'min:1', 'max:10'],
            'smart_cart_offer_badge' => ['nullable', 'string', 'max:100'],
            'smart_cart_coupon_code' => ['nullable', 'string', 'max:50'],
            'smart_cart_upsell_title' => ['nullable', 'string', 'max:150'],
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
            'home_fresh_arrivals_cta_url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url === '') {
                        return;
                    }
                    if (! str_starts_with($url, '/') && ! preg_match('/^https?:\/\/.+/i', $url)) {
                        $fail('The button link must start with /, http://, or https://.');
                    }
                },
            ],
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
            'megamenu_promo_title' => ['nullable', 'string', 'max:60'],
            'megamenu_promo_desc' => ['nullable', 'string', 'max:200'],
            'megamenu_promo_cta_text' => ['nullable', 'string', 'max:40'],
            'megamenu_promo_cta_url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url !== '' && ! str_starts_with($url, '/') && ! preg_match('/^https?:\/\/.+/i', $url)) {
                        $fail('The promo button link must start with /, http://, or https://.');
                    }
                },
            ],
            'megamenu_promo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nav_menu_items_list' => ['nullable', 'array'],
            'nav_menu_items_list.*.label' => ['nullable', 'string', 'max:40'],
            'nav_menu_items_list.*.url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url !== '' && ! str_starts_with($url, '/') && ! preg_match('/^https?:\/\/.+/i', $url)) {
                        $fail('Menu item URL must start with /, http://, or https://.');
                    }
                },
            ],
            'nav_menu_items_list.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'megamenu_columns_list' => ['nullable', 'array', 'max:4'],
            'megamenu_columns_list.*.title' => ['nullable', 'string', 'max:60'],
            'megamenu_columns_list.*.links' => ['nullable', 'array'],
            'megamenu_columns_list.*.links.*.label' => ['nullable', 'string', 'max:60'],
            'megamenu_columns_list.*.links.*.url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = trim((string) $value);
                    if ($url !== '' && ! str_starts_with($url, '/') && ! preg_match('/^https?:\/\/.+/i', $url)) {
                        $fail('Mega menu link URL must start with /, http://, or https://.');
                    }
                },
            ],
            'megamenu_columns_list.*.links.*.badge' => ['nullable', 'in:,sale,new,hot'],
        ], [
            'sms_custom_url.regex' => 'Custom API URL must start with http:// or https://.',
        ]);

        try {
            DB::transaction(function () use ($request): void {
                foreach ($request->except([
                    '_token',
                    '_method',
                    'sms_templates_items',
                    'sms_templates_present',
                    'home_latest_categories_items',
                    'home_latest_categories_present',
                    'home_trust_marquee_items_list',
                    'home_trust_marquee_present',
                    'home_fresh_arrivals_bg_file',
                    'home_fresh_arrivals_remove_bg',
                    'home_fresh_arrivals_products_present',
                    'home_fresh_arrivals_product_ids_list',
                    'home_week_fav_products_present',
                    'home_week_fav_product_ids_list',
                    'nav_menu_items_present',
                    'nav_menu_items_list',
                    'megamenu_columns_present',
                    'megamenu_columns_list',
                    'megamenu_promo_file',
                    'megamenu_promo_remove_bg',
                ]) as $key => $value) {
                    if (! array_key_exists($key, self::$groupMap)) {
                        continue;
                    }

                    if (in_array($key, self::$booleanKeys, true)) {
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
                    }

                    Setting::setValue($key, $value, self::$groupMap[$key]);
                }

                if ($request->boolean('sms_templates_present')) {
                    $templates = [];
                    foreach ((array) $request->input('sms_templates_items', []) as $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $tplKey = trim((string) ($item['key'] ?? ''));
                        $tplName = trim((string) ($item['name'] ?? ''));
                        $tplId = trim((string) ($item['template_id'] ?? ''));
                        $tplMsg = trim((string) ($item['message'] ?? ''));

                        if ($tplKey === '' && $tplName === '' && $tplMsg === '') {
                            continue;
                        }

                        if ($tplKey === '') {
                            $tplKey = str($tplName ?: 'template_'.count($templates))->slug('_')->toString();
                        }

                        $templates[] = [
                            'key' => $tplKey,
                            'name' => $tplName !== '' ? $tplName : $tplKey,
                            'template_id' => $tplId,
                            'message' => $tplMsg,
                            'active' => filter_var($item['active'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        ];
                    }

                    Setting::setValue('sms_templates', json_encode($templates, JSON_UNESCAPED_UNICODE), 'sms');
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
                    $selectedProductIds = collect((array) $request->input('home_fresh_arrivals_product_ids_list', []))
                        ->map(fn ($id) => (int) $id)
                        ->filter(fn (int $id) => $id > 0)
                        ->unique()
                        ->values()
                        ->all();

                    Setting::setValue('home_fresh_arrivals_product_ids', json_encode($selectedProductIds), 'home');
                }

                if ($request->boolean('home_week_fav_products_present')) {
                    $selectedWeekFavIds = collect((array) $request->input('home_week_fav_product_ids_list', []))
                        ->map(fn ($id) => (int) $id)
                        ->filter(fn (int $id) => $id > 0)
                        ->unique()
                        ->values()
                        ->all();

                    Setting::setValue('home_week_fav_product_ids', json_encode($selectedWeekFavIds), 'home');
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
                    $existingPromo = (string) Setting::getValue('megamenu_promo_image', '');
                    if (str_starts_with($existingPromo, 'storage/navigation/megamenu/')) {
                        Storage::disk('public')->delete(substr($existingPromo, strlen('storage/')));
                    }
                    Setting::setValue('megamenu_promo_image', '', 'navigation');
                }

                if ($request->hasFile('megamenu_promo_file')) {
                    $existingPromo = (string) Setting::getValue('megamenu_promo_image', '');
                    if (str_starts_with($existingPromo, 'storage/navigation/megamenu/')) {
                        Storage::disk('public')->delete(substr($existingPromo, strlen('storage/')));
                    }
                    $storedPath = $request->file('megamenu_promo_file')->store('navigation/megamenu', 'public');
                    Setting::setValue('megamenu_promo_image', 'storage/'.$storedPath, 'navigation');
                }

                if ($request->boolean('home_fresh_arrivals_remove_bg') && ! $request->hasFile('home_fresh_arrivals_bg_file')) {
                    $existingBg = (string) Setting::getValue('home_fresh_arrivals_bg_image', '');
                    if (str_starts_with($existingBg, 'storage/home/fresh-arrivals/')) {
                        Storage::disk('public')->delete(substr($existingBg, strlen('storage/')));
                    }
                    Setting::setValue('home_fresh_arrivals_bg_image', '', 'home');
                }

                if ($request->hasFile('home_fresh_arrivals_bg_file')) {
                    $existingBg = (string) Setting::getValue('home_fresh_arrivals_bg_image', '');
                    if (str_starts_with($existingBg, 'storage/home/fresh-arrivals/')) {
                        Storage::disk('public')->delete(substr($existingBg, strlen('storage/')));
                    }
                    $storedPath = $request->file('home_fresh_arrivals_bg_file')->store('home/fresh-arrivals', 'public');
                    Setting::setValue('home_fresh_arrivals_bg_image', 'storage/'.$storedPath, 'home');
                }

                $brandingAssets = [
                    'site_logo' => ['file' => 'site_logo_file', 'remove' => 'site_logo_remove'],
                    'site_logo_dark' => ['file' => 'site_logo_dark_file', 'remove' => 'site_logo_dark_remove'],
                    'site_favicon' => ['file' => 'site_favicon_file', 'remove' => 'site_favicon_remove'],
                    'site_loader' => ['file' => 'site_loader_file', 'remove' => 'site_loader_remove'],
                ];

                foreach ($brandingAssets as $settingKey => $inputs) {
                    if ($request->boolean($inputs['remove']) && ! $request->hasFile($inputs['file'])) {
                        $existing = (string) Setting::getValue($settingKey, '');
                        if (str_starts_with($existing, 'storage/branding/')) {
                            Storage::disk('public')->delete(substr($existing, strlen('storage/')));
                        }
                        Setting::setValue($settingKey, '', 'general');
                    }

                    if ($request->hasFile($inputs['file'])) {
                        $existing = (string) Setting::getValue($settingKey, '');
                        if (str_starts_with($existing, 'storage/branding/')) {
                            Storage::disk('public')->delete(substr($existing, strlen('storage/')));
                        }
                        $storedPath = $request->file($inputs['file'])->store('branding', 'public');
                        Setting::setValue($settingKey, 'storage/'.$storedPath, 'general');
                    }
                }
            });

            if ($request->hasAny(['shiprocket_email', 'shiprocket_password', 'shiprocket_pickup_location'])) {
                Cache::forget('shiprocket_auth_token');
            }

            return back()->with('success', 'Settings updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Admin settings update failed', ['error' => $e->getMessage()]);

            return back()->with('error', 'Could not update settings. Please try again.');
        }
    }

    public function searchFreshProducts(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $products = Product::visibleInCatalog()
            ->when($query !== '', function ($q) use ($query): void {
                $like = '%'.$query.'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('sku', 'like', $like);
                });
            })
            ->with(['images' => fn ($q) => $q->orderByDesc('is_main')->orderBy('sort_order')])
            ->when($query === '', fn ($q) => $q->latest('id')->limit(10), fn ($q) => $q->orderBy('name')->limit(20))
            ->get(['id', 'name', 'sku'])
            ->map(function (Product $product): array {
                $mainImage = $product->images->first()?->path;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku ?? '',
                    'image' => $mainImage ? asset($mainImage) : asset('assets/images/default-product.png'),
                ];
            })
            ->values();

        return response()->json(['items' => $products]);
    }

    public function searchFreshCategories(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        $categories = Category::active()
            ->when($query !== '', fn ($q) => $q->where('name', 'like', '%'.$query.'%'))
            ->withCount(['products' => fn ($q) => $q->published()])
            ->ordered()
            ->limit(20)
            ->get(['id', 'name', 'parent_id'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'is_child' => $category->parent_id !== null,
                'products_count' => (int) ($category->products_count ?? 0),
            ])
            ->values();

        return response()->json(['items' => $categories]);
    }

    public function testGoKwik(GoKwikService $goKwikService): JsonResponse
    {
        try {
            return response()->json($goKwikService->testConnection());
        } catch (\Throwable $e) {
            Log::error('GoKwik test connection failed', ['error' => $e->getMessage()]);

            return response()->json(['status' => false, 'message' => 'Connection test failed.'], 500);
        }
    }

    public function testSms(Request $request, SmsService $smsService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'template_key' => ['nullable', 'string', 'max:80'],
        ]);

        $phone = preg_replace('/\D+/', '', (string) $request->input('phone')) ?? '';
        if (strlen($phone) === 10) {
            $phone = '91'.$phone;
        }

        if (strlen($phone) < 10) {
            return response()->json(['status' => false, 'message' => 'Please enter a valid 10-digit mobile number.'], 422);
        }

        $templateKey = (string) $request->input('template_key', 'login_otp');
        $sent = $smsService->sendTemplate(
            $phone,
            $templateKey,
            ['123456', 'TSB-TEST-1001'],
            'Dear user, Your OTP for login is 123456. Do not share this OTP with anyone. THE SECRET BOUTIQUE'
        );

        $latestLog = SmsLog::query()->latest('id')->first();

        return response()->json([
            'status' => $sent,
            'message' => $sent ? 'Test SMS dispatched successfully.' : 'SMS dispatch failed. Check response details below.',
            'log' => $latestLog?->only(['provider', 'status', 'template_id', 'response_payload']),
        ], $sent ? 200 : 422);
    }
}
