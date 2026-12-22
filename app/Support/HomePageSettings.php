<?php

namespace App\Support;

use App\Models\Setting;

class HomePageSettings
{
    /**
     * Ordered metadata for the 9 draggable storefront home body sections.
     *
     * @var array<string, array{label: string, description: string, default_enabled: bool}>
     */
    public const SECTIONS = [
        'hero' => [
            'label' => 'Hero Banner Slider',
            'description' => 'Desktop & mobile hero slides with overlay text and CTA.',
            'default_enabled' => true,
        ],
        'categories_marquee' => [
            'label' => 'Categories & Text Marquee',
            'description' => 'Lime-green scrolling heading and category pills strip.',
            'default_enabled' => true,
        ],
        'latest_arrivals' => [
            'label' => 'Our Latest Arrivals',
            'description' => 'Tabbed product slider with New, Best Sellers & category tabs.',
            'default_enabled' => true,
        ],
        'trust_marquee' => [
            'label' => 'Trust Scrolling Marquee',
            'description' => 'Horizontal store highlights strip with italic styling.',
            'default_enabled' => true,
        ],
        'promo_banner' => [
            'label' => 'Promotional Offer Banner',
            'description' => 'Full-width promotional graphic banner with link.',
            'default_enabled' => true,
        ],
        'fresh_arrivals' => [
            'label' => 'Fresh Arrivals',
            'description' => 'Two opposite-scrolling vertical product columns with backdrop.',
            'default_enabled' => true,
        ],
        'week_fav' => [
            'label' => "This Week's Favourites",
            'description' => 'Curated weekly favourites product carousel.',
            'default_enabled' => true,
        ],
        'customer_reviews' => [
            'label' => 'Customer Reviews',
            'description' => 'Testimonials slider with heading, subtitle & review cards.',
            'default_enabled' => true,
        ],
        'instagram_gallery' => [
            'label' => 'Instagram Gallery',
            'description' => 'Auto-filled from products or custom uploaded tiles.',
            'default_enabled' => true,
        ],
    ];

    /**
     * @return array<int, string>
     */
    public static function defaultOrder(): array
    {
        return array_keys(self::SECTIONS);
    }

    /**
     * @return array<int, string>
     */
    public static function sectionOrder(): array
    {
        $raw = Setting::getValue('home_section_order', null);
        $decoded = $raw !== null ? json_decode((string) $raw, true) : null;
        $validKeys = self::defaultOrder();

        if (! is_array($decoded)) {
            return $validKeys;
        }

        $ordered = [];
        foreach ($decoded as $key) {
            if (is_string($key) && in_array($key, $validKeys, true) && ! in_array($key, $ordered, true)) {
                $ordered[] = $key;
            }
        }

        foreach ($validKeys as $key) {
            if (! in_array($key, $ordered, true)) {
                $ordered[] = $key;
            }
        }

        return $ordered;
    }

    /**
     * @return array<string, bool>
     */
    public static function sectionVisibility(): array
    {
        $raw = Setting::getValue('home_section_visibility', null);
        $decoded = $raw !== null ? json_decode((string) $raw, true) : null;

        $visibility = [];
        foreach (self::SECTIONS as $key => $meta) {
            $visibility[$key] = $meta['default_enabled'];
        }

        if (is_array($decoded)) {
            foreach ($decoded as $key => $val) {
                if (array_key_exists($key, $visibility)) {
                    $visibility[$key] = filter_var($val, FILTER_VALIDATE_BOOLEAN);
                }
            }
        }

        return $visibility;
    }

    /**
     * @return array<int, array{name: string, designation: string, rating: int, text: string}>
     */
    public static function defaultReviews(): array
    {
        return [
            [
                'name' => 'Sneha R.',
                'designation' => 'Mumbai',
                'rating' => 5,
                'text' => 'The fabrics and silhouettes are simply breathtaking. Comfort and luxury feel truly like a second skin.',
            ],
            [
                'name' => 'Riya V.',
                'designation' => 'New Delhi',
                'rating' => 5,
                'text' => 'Fast delivery and genuinely discreet luxury packaging. The fits are so comfortable and flattering!',
            ],
            [
                'name' => 'Priya M.',
                'designation' => 'Bengaluru',
                'rating' => 5,
                'text' => 'Finally a luxury boutique in India that understands authentic feminine elegance without pinching or stiffness.',
            ],
            [
                'name' => 'Ananya K.',
                'designation' => 'Pune',
                'rating' => 5,
                'text' => 'Ordered the shapewear and lace bra set—super soft material and zero visible lines under fitted dresses.',
            ],
            [
                'name' => 'Meera S.',
                'designation' => 'Hyderabad',
                'rating' => 5,
                'text' => 'Loved the plain unbranded parcel and premium quality. Already recommended The Secret Boutique to my friends.',
            ],
            [
                'name' => 'Kavya D.',
                'designation' => 'Chennai',
                'rating' => 5,
                'text' => 'Size guide was spot on and customer support helped me pick the perfect fit. Worth every rupee.',
            ],
            [
                'name' => 'Nisha T.',
                'designation' => 'Ahmedabad',
                'rating' => 5,
                'text' => 'The satin nightwear feels effortless and elegant. Packaging was 100% discreet as promised.',
            ],
        ];
    }

    /**
     * @return array{heading: string, heading_accent: string, subtitle: string, items: array<int, array{name: string, designation: string, rating: int, text: string}>}
     */
    public static function reviewsConfig(): array
    {
        $rawItems = Setting::getValue('home_reviews_items', null);
        $decoded = $rawItems !== null ? json_decode((string) $rawItems, true) : null;

        $items = [];
        if (is_array($decoded)) {
            foreach ($decoded as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $text = trim((string) ($row['text'] ?? ''));
                $name = trim((string) ($row['name'] ?? ''));
                if ($text === '' && $name === '') {
                    continue;
                }
                $rating = (int) ($row['rating'] ?? 5);
                $items[] = [
                    'name' => $name !== '' ? $name : 'Verified Buyer',
                    'designation' => trim((string) ($row['designation'] ?? 'Verified buyer')),
                    'rating' => max(1, min(5, $rating)),
                    'text' => $text,
                ];
            }
        } else {
            $items = self::defaultReviews();
        }

        return [
            'heading' => trim((string) Setting::getValue('home_reviews_heading', 'Customer')),
            'heading_accent' => trim((string) Setting::getValue('home_reviews_heading_accent', 'Reviews')),
            'subtitle' => trim((string) Setting::getValue(
                'home_reviews_subtitle',
                "Every review here comes from a verified order, published exactly as it was written. We don't edit them, and we don't filter the middling ones out."
            )),
            'items' => $items,
        ];
    }

    /**
     * @return array{eyebrow: string, title: string, mode: string, items: array<int, array{image: string, image_url: string, title: string, price: string, link: string}>}
     */
    public static function instagramConfig(): array
    {
        $mode = (string) Setting::getValue('home_instagram_mode', 'auto');
        if (! in_array($mode, ['auto', 'manual'], true)) {
            $mode = 'auto';
        }

        $rawItems = Setting::getValue('home_instagram_items', '[]');
        $decoded = json_decode((string) $rawItems, true);

        $items = [];
        if (is_array($decoded)) {
            foreach ($decoded as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $image = trim((string) ($row['image'] ?? ''));
                if ($image === '') {
                    continue;
                }
                $imageUrl = preg_match('/^https?:\/\//i', $image)
                    ? $image
                    : asset(ltrim($image, '/'));

                $items[] = [
                    'image' => $image,
                    'image_url' => $imageUrl,
                    'title' => trim((string) ($row['title'] ?? '')),
                    'price' => trim((string) ($row['price'] ?? '')),
                    'link' => NavigationSettings::sanitizeUrl((string) ($row['link'] ?? '/products')),
                ];
            }
        }

        return [
            'eyebrow' => trim((string) Setting::getValue('home_instagram_eyebrow', "Tag us and we'll feature you here.")),
            'title' => trim((string) Setting::getValue('home_instagram_title', 'Instagram Gallery')),
            'mode' => $mode,
            'items' => $items,
        ];
    }

    /**
     * @return array<int, array{text: string, italic: bool}>
     */
    public static function trustMarqueeItems(): array
    {
        $rawTrustItems = Setting::getValue('home_trust_marquee_items', null);
        $decoded = $rawTrustItems !== null ? json_decode((string) $rawTrustItems, true) : null;

        if (! is_array($decoded)) {
            return [
                ['text' => 'ONLINE SUPPORT', 'italic' => false],
                ['text' => 'FLEXIBLE PAYMENT', 'italic' => true],
                ['text' => 'FREE SHIPPING', 'italic' => false],
                ['text' => 'EASY REFUND', 'italic' => true],
            ];
        }

        $items = [];
        foreach ($decoded as $row) {
            if (! is_array($row)) {
                continue;
            }
            $text = trim((string) ($row['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $items[] = [
                'text' => $text,
                'italic' => filter_var($row['italic'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        return $items;
    }
}
