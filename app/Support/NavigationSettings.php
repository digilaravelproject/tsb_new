<?php

namespace App\Support;

use App\Models\Setting;

class NavigationSettings
{
    public const DEFAULT_PROMO_IMAGE = 'assets/images/frontend/banner/6af70e13c739e1794575891.webp';

    /**
     * @return array<int, array{label: string, url: string}>
     */
    public static function presets(): array
    {
        return [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'All Products', 'url' => route('product.all', [], false)],
            ['label' => 'Offers', 'url' => route('offers', [], false)],
            ['label' => 'Categories', 'url' => route('categories', [], false)],
            ['label' => 'LGBTQ+ Pride', 'url' => route('lgbtq', [], false)],
            ['label' => 'About Us', 'url' => route('about', [], false)],
            ['label' => 'Contact Us', 'url' => route('contact', [], false)],
            ['label' => 'Track Order', 'url' => route('order.track', [], false)],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string, has_megamenu: bool, sort_order: int, enabled: bool}>
     */
    public static function defaultNavItems(): array
    {
        return [
            ['label' => 'Home', 'url' => '/', 'has_megamenu' => false, 'sort_order' => 0, 'enabled' => true],
            ['label' => 'Shop', 'url' => route('product.all', [], false), 'has_megamenu' => true, 'sort_order' => 1, 'enabled' => true],
            ['label' => 'Bras', 'url' => route('product.by.category', 'bras', false), 'has_megamenu' => false, 'sort_order' => 2, 'enabled' => true],
            ['label' => 'Panties', 'url' => route('product.by.category', 'panties', false), 'has_megamenu' => false, 'sort_order' => 3, 'enabled' => true],
            ['label' => 'Nightwear', 'url' => route('product.by.category', 'iintimate-wear1', false), 'has_megamenu' => false, 'sort_order' => 4, 'enabled' => true],
            ['label' => 'LGBTQ+', 'url' => route('lgbtq', [], false), 'has_megamenu' => false, 'sort_order' => 5, 'enabled' => true],
        ];
    }

    /**
     * @return array<int, array{title: string, enabled: bool, links: array<int, array{label: string, url: string, badge: string, enabled: bool}>}>
     */
    public static function defaultMegaMenuColumns(): array
    {
        $all = route('product.all', [], false);
        $cat = fn (string $slug): string => route('product.by.category', $slug, false);

        return [
            [
                'title' => 'New Arrivals',
                'enabled' => true,
                'links' => [
                    ['label' => 'All New In', 'url' => $all, 'badge' => '', 'enabled' => true],
                    ['label' => 'Lace Bras', 'url' => $cat('bras'), 'badge' => 'sale', 'enabled' => true],
                    ['label' => 'Seamless Panties', 'url' => $cat('panties'), 'badge' => '', 'enabled' => true],
                    ['label' => 'Silk Nightwear', 'url' => $cat('iintimate-wear1'), 'badge' => 'new', 'enabled' => true],
                    ['label' => 'Sculpt Shapewear', 'url' => $cat('shape-wear'), 'badge' => 'hot', 'enabled' => true],
                ],
            ],
            [
                'title' => 'Shop By Category',
                'enabled' => true,
                'links' => [
                    ['label' => 'Everyday Bras', 'url' => $cat('bras'), 'badge' => 'sale', 'enabled' => true],
                    ['label' => 'Bikini & Briefs', 'url' => $cat('panties'), 'badge' => '', 'enabled' => true],
                    ['label' => 'Bridal Lingerie', 'url' => $cat('iintimate-wear1'), 'badge' => '', 'enabled' => true],
                    ['label' => 'Activewear', 'url' => $cat('active-wear'), 'badge' => 'sale', 'enabled' => true],
                    ['label' => 'Swimwear', 'url' => $cat('swim-wear'), 'badge' => '', 'enabled' => true],
                ],
            ],
            [
                'title' => 'Best Sellers',
                'enabled' => true,
                'links' => [
                    ['label' => 'Push-Up Bras', 'url' => $cat('bras'), 'badge' => '', 'enabled' => true],
                    ['label' => 'T-Shirt Bras', 'url' => $cat('bras'), 'badge' => 'sale', 'enabled' => true],
                    ['label' => 'Tummy Tucker', 'url' => $cat('shape-wear'), 'badge' => 'sale', 'enabled' => true],
                    ['label' => 'Satin Robes', 'url' => $cat('iintimate-wear1'), 'badge' => '', 'enabled' => true],
                    ['label' => 'Prothesis', 'url' => $cat('prothesis'), 'badge' => '', 'enabled' => true],
                ],
            ],
            [
                'title' => 'Trending Now',
                'enabled' => true,
                'links' => [
                    ['label' => 'Matching Sets', 'url' => $all, 'badge' => '', 'enabled' => true],
                    ['label' => 'Thongs & Cheekies', 'url' => $cat('panties'), 'badge' => '', 'enabled' => true],
                    ['label' => 'Babydolls', 'url' => $cat('iintimate-wear1'), 'badge' => '', 'enabled' => true],
                    ['label' => 'LGBTQ+ Pride', 'url' => route('lgbtq', [], false), 'badge' => 'new', 'enabled' => true],
                    ['label' => 'Gift Sets', 'url' => $all, 'badge' => '', 'enabled' => true],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string, has_megamenu: bool, sort_order: int, enabled: bool}>
     */
    public static function navMenuItems(): array
    {
        $raw = Setting::getValue('nav_menu_items', null);
        if ($raw === null) {
            return self::defaultNavItems();
        }

        $decoded = json_decode((string) $raw, true);
        if (! is_array($decoded)) {
            return self::defaultNavItems();
        }

        return collect($decoded)
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['label'] ?? '')) !== '')
            ->map(fn (array $row, int $idx) => [
                'label' => trim((string) $row['label']),
                'url' => self::sanitizeUrl((string) ($row['url'] ?? '/')),
                'has_megamenu' => filter_var($row['has_megamenu'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => (int) ($row['sort_order'] ?? $idx),
                'enabled' => filter_var($row['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ])
            ->sortBy('sort_order')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{title: string, enabled: bool, links: array<int, array{label: string, url: string, badge: string, enabled: bool}>}>
     */
    public static function megaMenuColumns(): array
    {
        $raw = Setting::getValue('megamenu_columns', null);
        if ($raw === null) {
            return self::defaultMegaMenuColumns();
        }

        $decoded = json_decode((string) $raw, true);
        if (! is_array($decoded) || empty($decoded)) {
            return self::defaultMegaMenuColumns();
        }

        $columns = [];
        foreach (array_slice($decoded, 0, 4) as $col) {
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
                    'url' => self::sanitizeUrl((string) ($link['url'] ?? '/')),
                    'badge' => $badge,
                    'enabled' => filter_var($link['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
                ];
            }

            $columns[] = [
                'title' => trim((string) ($col['title'] ?? '')),
                'enabled' => filter_var($col['enabled'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'links' => $links,
            ];
        }

        return empty($columns) ? self::defaultMegaMenuColumns() : $columns;
    }

    /**
     * @return array{title: string, image_path: string, image_url: string, desc: string, cta_text: string, cta_url: string}
     */
    public static function megaMenuPromo(): array
    {
        $imagePath = trim((string) Setting::getValue('megamenu_promo_image', ''));
        $imageUrl = $imagePath !== '' ? asset($imagePath) : asset(self::DEFAULT_PROMO_IMAGE);

        return [
            'title' => trim((string) Setting::getValue('megamenu_promo_title', 'Intimate Comfort')) ?: 'Intimate Comfort',
            'image_path' => $imagePath,
            'image_url' => $imageUrl,
            'desc' => trim((string) Setting::getValue('megamenu_promo_desc', 'Soft breathable fabrics & timeless silhouettes crafted for everyday confidence.')),
            'cta_text' => trim((string) Setting::getValue('megamenu_promo_cta_text', 'Shop now')) ?: 'Shop now',
            'cta_url' => self::sanitizeUrl((string) Setting::getValue('megamenu_promo_cta_url', route('product.all', [], false))),
        ];
    }

    public static function sanitizeUrl(string $url): string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return '/';
        }

        if (str_starts_with($trimmed, '/') || preg_match('/^https?:\/\/.+/i', $trimmed)) {
            return $trimmed;
        }

        return '/';
    }

    public static function badgeClass(string $badge): string
    {
        return match (strtolower($badge)) {
            'new' => 'faith-tag faith-tag-green',
            'hot' => 'faith-tag faith-tag-red',
            default => 'faith-tag faith-tag-dark',
        };
    }
}
