<?php

use App\Models\Banner;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

if (! function_exists('gs')) {
    function gs(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return new class
            {
                public string $site_name;

                public string $cur_sym;

                public string $cur_text;

                public string $base_color = 'e11d48';

                public string $secondary_color = '111111';

                public bool $preloader = false;

                public bool $cod;

                public bool $product_wishlist = true;

                public bool $product_compare = false;

                public bool $registration = true;

                public bool $guest_checkout = true;

                public function __construct()
                {
                    $this->site_name = (string) Setting::getValue('site_name', 'The Secret Boutique');
                    $this->cur_sym = (string) Setting::getValue('cur_sym', '₹');
                    $this->cur_text = (string) Setting::getValue('cur_text', 'INR');
                    $this->cod = (bool) Setting::getValue('cod_enabled', true);
                }

                public function siteName(?string $pageTitle = null): string
                {
                    $title = $pageTitle ? $pageTitle.' - ' : '';

                    return $title.$this->site_name;
                }
            };
        }

        return Setting::getValue($key, $default);
    }
}

if (! function_exists('siteLogo')) {
    function siteLogo(?string $type = null): string
    {
        $settingKey = $type === 'dark' ? 'site_logo_dark' : 'site_logo';
        $custom = (string) \App\Models\Setting::getValue($settingKey, '');
        if ($custom !== '') {
            return asset($custom);
        }

        $file = $type === 'dark' ? 'logo_dark.png' : 'logo.png';
        $path = public_path('assets/images/logo_icon/'.$file);

        return file_exists($path)
            ? asset('assets/images/logo_icon/'.$file)
            : asset('assets/images/logo_icon/logo.png');
    }
}

if (! function_exists('siteFavicon')) {
    function siteFavicon(): string
    {
        $custom = (string) \App\Models\Setting::getValue('site_favicon', '');
        if ($custom !== '') {
            $full = public_path($custom);
            $ver = file_exists($full) ? filemtime($full) : time();

            return asset($custom).'?v='.$ver;
        }

        return asset('assets/images/logo_icon/favicon.png');
    }
}

if (! function_exists('siteLoader')) {
    function siteLoader(): ?string
    {
        $custom = (string) \App\Models\Setting::getValue('site_loader', '');
        if ($custom === '') {
            return null;
        }
        $full = public_path($custom);
        $ver = file_exists($full) ? filemtime($full) : time();

        return asset($custom).'?v='.$ver;
    }
}

if (! function_exists('getImage')) {
    function getImage(?string $image, ?string $size = null): string
    {
        if (! $image) {
            return asset('assets/images/default.png');
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        // Collapse duplicated prefix like assets/images/categories/assets/images/categories/foo.jpg
        if (($pos = strrpos($image, 'assets/images/')) !== false && $pos > 0) {
            $image = substr($image, $pos);
        }

        $clean = ltrim($image, '/');
        $encodePath = fn (string $path): string => implode('/', array_map('rawurlencode', explode('/', $path)));

        if (file_exists(public_path($clean))) {
            return asset($encodePath($clean));
        }

        if (file_exists(storage_path('app/public/'.$clean))) {
            return asset('storage/'.$encodePath($clean));
        }

        return asset($encodePath($clean));
    }
}

if (! function_exists('getFilePath')) {
    function getFilePath(string $key): string
    {
        return match ($key) {
            'product' => 'assets/images/products',
            'category' => 'assets/images/categories',
            'brand' => 'assets/images/brands',
            'banner' => 'assets/images/banners',
            'offer' => 'assets/images/offers',
            'collection' => 'assets/images/collections',
            'seo' => 'assets/images/seo',
            default => 'assets/images',
        };
    }
}

if (! function_exists('getFileSize')) {
    function getFileSize(string $key): string
    {
        return '800x800';
    }
}

if (! function_exists('getSectionData')) {
    function getSectionData(string $section, bool $isFrontend = true): array
    {
        return [];
    }
}

if (! function_exists('frontendImage')) {
    function frontendImage(string $section, ?string $image = null, ?string $size = null): string
    {
        if (! $image) {
            return asset('assets/images/default.png');
        }

        if (str_starts_with($image, 'assets/') || str_starts_with($image, 'storage/') || str_starts_with($image, 'http')) {
            return getImage($image, $size);
        }

        return getImage('assets/images/frontend/'.$section.'/'.ltrim($image, '/'), $size);
    }
}

if (! function_exists('getAmount')) {
    function getAmount(float|int|string|null $amount, int $length = 2): float
    {
        return round((float) ($amount ?? 0), $length);
    }
}

if (! function_exists('strLimit')) {
    function strLimit(?string $title, int $length = 100): string
    {
        return Str::limit((string) $title, $length);
    }
}

if (! function_exists('showAmount')) {
    function showAmount(float|int|string|null $amount, int $decimals = 2, bool $currencyFormat = true): string
    {
        $val = number_format((float) ($amount ?? 0), $decimals, '.', ',');

        if (! $currencyFormat) {
            return $val;
        }

        return (string) gs('cur_sym', '₹').$val;
    }
}

if (! function_exists('menuActive')) {
    function menuActive(string|array $routeName, ?string $className = 'active'): string
    {
        $routes = is_array($routeName) ? $routeName : [$routeName];

        foreach ($routes as $route) {
            if (Route::is($route)) {
                return $className ?? 'active';
            }
        }

        return '';
    }
}

if (! function_exists('frontendComponent')) {
    function frontendComponent(string $name): string
    {
        if (file_exists(resource_path("views/components/frontend/basic/{$name}.blade.php"))) {
            return 'frontend.basic.'.$name;
        }

        return 'frontend.'.$name;
    }
}

if (! function_exists('getContent')) {
    function getContent(string $dataKeys, bool $singleQuery = false, ?int $limit = null, bool $orderById = false): mixed
    {
        if ($dataKeys === 'banner.element') {
            $banners = Banner::placement('home_hero')->active()->ordered()->get();

            return $singleQuery ? $banners->first() : $banners;
        }

        if ($dataKeys === 'lgbtq_banner.element') {
            $banners = Banner::placement('lgbtq_hero')->active()->ordered()->get();

            return $singleQuery ? $banners->first() : $banners;
        }

        if ($dataKeys === 'lgbtq_testimonials.content') {
            return (object) [
                'data_values' => (object) [
                    'title' => 'What Our Community Says',
                    'subtitle' => '“Here’s what our LGBTQ+ stars have to say!”',
                ],
            ];
        }

        if ($dataKeys === 'lgbtq_testimonials.element') {
            $items = collect([
                ['name' => 'Sherry', 'designation' => 'Drag Performer', 'testimonial_text' => '“The wigs and makeup here are a total game-changer! I’ve never felt more confident walking into a show — pure perfection from head to heel.”', 'avatar' => '69084b5818adc1762151256.png'],
                ['name' => 'Lilly', 'designation' => 'Drag Artist', 'testimonial_text' => '“Their nails and lashes bring out the diva in me every single time. I love how every product celebrates bold Indian beauty.”', 'avatar' => '69084b5028ebd1762151248.png'],
                ['name' => 'Simran', 'designation' => 'Drag Queen', 'testimonial_text' => '“From shoes that slay to face masks that shine — this brand makes me feel ready for every spotlight!”', 'avatar' => '69084b47bb5a11762151239.png'],
                ['name' => 'Riva Spark', 'designation' => 'Performer', 'testimonial_text' => '“The color range and textures are unmatched. Every wig and lip shade tells a story of power, pride, and passion.”', 'avatar' => '69084b3e557d21762151230.png'],
                ['name' => 'Meher Flame', 'designation' => 'Drag Artist', 'testimonial_text' => '“Every performance starts with confidence — and your makeup gives me exactly that! Fierce, flawless, and fabulous.”', 'avatar' => '69084b35406461762151221.png'],
                ['name' => 'Coco Noor', 'designation' => 'Drag Artist', 'testimonial_text' => '“Every performance starts with confidence — and your makeup gives me exactly that! Fierce, flawless, and fabulous.”', 'avatar' => '69084b2c610011762151212.png'],
            ])->map(fn (array $row) => (object) ['data_values' => (object) $row]);

            return $singleQuery ? $items->first() : $items;
        }

        if ($dataKeys === 'policy_pages.element') {
            $order = ['privacy-policy', 'terms-and-conditions', 'return-policy'];
            $pages = Page::active()
                ->whereIn('slug', $order)
                ->get()
                ->sortBy(fn (Page $p) => array_search($p->slug, $order, true))
                ->values()
                ->map(fn (Page $p) => (object) [
                    'slug' => $p->slug,
                    'data_values' => (object) [
                        'title' => $p->title,
                        'details' => $p->content,
                    ],
                ]);

            return $singleQuery ? $pages->first() : $pages;
        }

        $empty = (object) ['data_values' => new Fluent];

        return $singleQuery ? $empty : collect();
    }
}

if (! function_exists('loadExtension')) {
    function loadExtension(string $alias): string
    {
        return '';
    }
}

if (! function_exists('checkWishList')) {
    function checkWishList(int $productId): bool
    {
        $query = Wishlist::where('product_id', $productId);
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        return $query->exists();
    }
}

if (! function_exists('checkCompareList')) {
    function checkCompareList(int $productId): bool
    {
        $compare = session()->get('compare_list', []);

        return in_array($productId, $compare, true);
    }
}

if (! function_exists('activeTemplate')) {
    function activeTemplate(bool $asset = false): string
    {
        return $asset ? 'assets/templates/basic/' : 'templates.basic.';
    }
}

if (! function_exists('activeTemplateName')) {
    function activeTemplateName(): string
    {
        return 'basic';
    }
}

if (! function_exists('getFileSize')) {
    function getFileSize(string $key): string
    {
        return '800x800';
    }
}

if (! function_exists('getSectionData')) {
    function getSectionData(string $sec, bool $isFrontend = false): array
    {
        return [];
    }
}

if (! function_exists('paginateLinks')) {
    function paginateLinks(mixed $data): mixed
    {
        return method_exists($data, 'links') ? $data->links('pagination::bootstrap-5') : '';
    }
}

if (! function_exists('displayRating')) {
    function displayRating(mixed $rating = 0): string
    {
        $rating = (float) ($rating ?? 0);
        $html = '';

        for ($i = 1; $i <= 5; $i++) {
            if ($rating >= $i) {
                $html .= '<i class="las la-star"></i>';
            } elseif ($rating >= ($i - 0.5)) {
                $html .= '<i class="las la-star-half-alt"></i>';
            } else {
                $html .= '<i class="lar la-star"></i>';
            }
        }

        return $html;
    }
}

if (! function_exists('svg')) {
    function svg(string $name): string
    {
        return asset('assets/images/svg/'.ltrim($name, '/').'.svg');
    }
}

if (! function_exists('getIpInfo')) {
    function getIpInfo(): array
    {
        return [
            'ip' => request()->ip() ?? '127.0.0.1',
            'country' => ['India'],
            'code' => ['IN'],
        ];
    }
}

if (! function_exists('getCountries')) {
    function getCountries(): array
    {
        return [
            'IN' => (object) ['country' => 'India', 'dial_code' => '91'],
            'US' => (object) ['country' => 'United States', 'dial_code' => '1'],
            'GB' => (object) ['country' => 'United Kingdom', 'dial_code' => '44'],
            'AE' => (object) ['country' => 'United Arab Emirates', 'dial_code' => '971'],
            'CA' => (object) ['country' => 'Canada', 'dial_code' => '1'],
            'AU' => (object) ['country' => 'Australia', 'dial_code' => '61'],
            'SG' => (object) ['country' => 'Singapore', 'dial_code' => '65'],
        ];
    }
}

if (! function_exists('__')) {
    // Laravel's built-in __() is already loaded by framework.
}
