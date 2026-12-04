<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $catLingerie = Category::updateOrCreate(['slug' => 'lingerie'], [
            'name' => 'Lingerie',
            'description' => 'Luxury lace, silk, and satin lingerie crafted for confidence.',
            'image' => 'assets/images/category/68ac63e2cf8b51756128226.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $catBras = Category::updateOrCreate(['slug' => 'bras'], [
            'parent_id' => $catLingerie->id,
            'name' => 'Bras',
            'description' => 'Sculpted lace, push-up, bralette, and everyday luxury bras.',
            'image' => 'assets/images/category/68b01acb857631756371659.png',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $catPanties = Category::updateOrCreate(['slug' => 'panties'], [
            'parent_id' => $catLingerie->id,
            'name' => 'Panties',
            'description' => 'Silk thongs, French-cut briefs, and seamless lace panties.',
            'image' => 'assets/images/category/68b01d4dd06dd1756372301.png',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $catNightwear = Category::updateOrCreate(['slug' => 'nightwear'], [
            'parent_id' => $catLingerie->id,
            'name' => 'Nightwear',
            'description' => 'Silk slips, satin robes, and midnight babydolls.',
            'image' => 'assets/images/category/68b01d82bf7ac1756372354.png',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $catWellness = Category::updateOrCreate(['slug' => 'wellness-intimacy'], [
            'name' => 'Wellness & Intimacy',
            'description' => 'Body-safe massage oils, lubricants, and intimate care.',
            'image' => 'assets/images/category/68ac644fdb76f1756128335.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $catToys = Category::updateOrCreate(['slug' => 'adult-toys'], [
            'name' => 'Adult Toys',
            'description' => 'Discreet, medical-grade silicone pleasure essentials.',
            'image' => 'assets/images/category/68ad528de225d1756189325.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $catApparel = Category::updateOrCreate(['slug' => 'apparel-cosplay'], [
            'name' => 'Apparel & Cosplay',
            'description' => 'Statement corsets, bodystockings, and roleplay ensembles.',
            'image' => 'assets/images/category/68ad9b8426fe11756208004.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $catAccessories = Category::updateOrCreate(['slug' => 'accessories'], [
            'name' => 'Accessories',
            'description' => 'Silk blindfolds, restraints, and luxury gift sets.',
            'image' => 'assets/images/category/68b01acb857631756371659.png',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $catLgbtq = Category::updateOrCreate(['slug' => 'lgbtq-pride'], [
            'name' => 'LGBTQ+ Pride',
            'description' => 'Curated affirming essentials for every identity.',
            'image' => 'assets/images/category/68b01d4dd06dd1756372301.png',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 6,
        ]);

        // LGBTQ+ Subcategories (ordered: Prothesis, Wigs, Shoes, Nails, Makeup Station)
        $lgbtqSubcats = [
            'Prothesis' => ['prothesis', 'assets/images/category/68d7cc5f7b9d01758973023.jpg'],
            'Wigs' => ['wigs', 'assets/images/category/68d7cd428c01c1758973250.jpg'],
            'Shoes' => ['shoes', 'assets/images/TSB-shoes1.jpg'],
            'Nails' => ['nails', 'assets/images/TSB-nails.jpg'],
            'Makeup Station' => ['makeup-station', 'assets/images/TSB-makeup.jpg'],
        ];
        $subcatModels = [];
        $order = 1;
        foreach ($lgbtqSubcats as $name => [$slug, $image]) {
            $subcatModels[$name] = Category::updateOrCreate(['slug' => $slug], [
                'parent_id' => $catLgbtq->id,
                'name' => $name,
                'description' => "Curated {$name} collection for the LGBTQ+ community.",
                'image' => $image,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => $order++,
            ]);
        }

        // 2. Brands
        $brandTsb = Brand::updateOrCreate(['slug' => 'the-secret-boutique'], [
            'name' => 'The Secret Boutique',
            'logo' => 'assets/images/brand/68ac81ecc670a1756135916.jpeg',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $brandVelvet = Brand::updateOrCreate(['slug' => 'velvet-noir'], [
            'name' => 'Velvet Noir',
            'logo' => 'assets/images/brand/68b6b0b6420181756803254.png',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $brandAura = Brand::updateOrCreate(['slug' => 'aura-luxe'], [
            'name' => 'Aura Luxe',
            'logo' => 'assets/images/brand/68b6b36f83a491756803951.png',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $brandPride = Brand::updateOrCreate(['slug' => 'pride-studio'], [
            'name' => 'Pride Studio',
            'logo' => 'assets/images/brand/68b6b5a625eb81756804518.png',
            'is_featured' => true,
            'is_active' => true,
        ]);

        // 3. Attributes & Values
        $sizeAttr = Attribute::firstOrCreate(['name' => 'Size'], ['type' => 'text']);
        $sizeS = AttributeValue::firstOrCreate(['attribute_id' => $sizeAttr->id, 'name' => 'S'], ['value' => 'S']);
        $sizeM = AttributeValue::firstOrCreate(['attribute_id' => $sizeAttr->id, 'name' => 'M'], ['value' => 'M']);
        $sizeL = AttributeValue::firstOrCreate(['attribute_id' => $sizeAttr->id, 'name' => 'L'], ['value' => 'L']);

        $colorAttr = Attribute::firstOrCreate(['name' => 'Color'], ['type' => 'color']);
        $colorBlack = AttributeValue::firstOrCreate(['attribute_id' => $colorAttr->id, 'name' => 'Obsidian Black'], ['value' => '#111111']);
        $colorCrimson = AttributeValue::firstOrCreate(['attribute_id' => $colorAttr->id, 'name' => 'Crimson'], ['value' => '#B91C1C']);
        $colorRose = AttributeValue::firstOrCreate(['attribute_id' => $colorAttr->id, 'name' => 'Rose Gold'], ['value' => '#E11D48']);

        // 4. Offer
        $festiveOffer = Offer::updateOrCreate(['name' => 'Boutique Luxe 15% Off'], [
            'discount_type' => 'percent',
            'amount' => 15.00,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        // 5. Products
        $productsData = [
            [
                'slug' => 'midnight-velvet-lace-babydoll',
                'name' => 'Midnight Velvet Lace Babydoll',
                'sku' => 'TSB-LNG-001',
                'brand_id' => $brandVelvet->id,
                'offer_id' => null,
                'product_type' => 'variable',
                'regular_price' => 2499.00,
                'sale_price' => 1999.00,
                'in_stock' => 30,
                'is_featured' => true,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/08A0699_copy.jpg',
                'summary' => 'Sheer French lace babydoll with adjustable velvet straps and matching thong.',
                'categories' => [$catLingerie->id, $catBras->id, $catNightwear->id],
                'variants' => true,
            ],
            [
                'slug' => 'crimson-silk-kimono-robe',
                'name' => 'Crimson Silk Kimono Robe',
                'sku' => 'TSB-LNG-002',
                'brand_id' => $brandTsb->id,
                'offer_id' => $festiveOffer->id,
                'product_type' => 'variable',
                'regular_price' => 3499.00,
                'sale_price' => 2999.00,
                'in_stock' => 20,
                'is_featured' => true,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/08A5745_a58017d3-2aa4-4c20-86b5-9013d55207b8.jpg',
                'summary' => 'Pure mulberry-feel satin kimono robe with wide sleeves and waist tie.',
                'categories' => [$catLingerie->id, $catApparel->id, $catBras->id, $catPanties->id],
                'variants' => true,
            ],
            [
                'slug' => 'aura-pulse-whisper-massager',
                'name' => 'Aura Pulse Whisper Massager',
                'sku' => 'TSB-TOY-001',
                'brand_id' => $brandAura->id,
                'offer_id' => null,
                'product_type' => 'simple',
                'regular_price' => 4999.00,
                'sale_price' => 4299.00,
                'in_stock' => 18,
                'is_featured' => true,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/08A5762_2f921134-5a7a-4623-835f-ac78aba67cdc.jpg',
                'summary' => 'Whisper-quiet 10-mode waterproof medical-grade silicone wand massager.',
                'categories' => [$catToys->id, $catWellness->id],
                'variants' => false,
            ],
            [
                'slug' => 'botanical-silk-intimacy-elixir',
                'name' => 'Botanical Silk Intimacy Elixir (100ml)',
                'sku' => 'TSB-WLN-001',
                'brand_id' => $brandAura->id,
                'offer_id' => null,
                'product_type' => 'simple',
                'regular_price' => 1299.00,
                'sale_price' => 999.00,
                'in_stock' => 45,
                'is_featured' => true,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/08A5834.jpg',
                'summary' => 'pH-balanced, water-based organic aloe & chamomile personal moisturizer.',
                'categories' => [$catWellness->id],
                'variants' => false,
            ],
            [
                'slug' => 'noir-satin-restraint-gift-set',
                'name' => 'Noir Satin Blindfold & Cuff Gift Set',
                'sku' => 'TSB-ACC-001',
                'brand_id' => $brandVelvet->id,
                'offer_id' => null,
                'product_type' => 'simple',
                'regular_price' => 1899.00,
                'sale_price' => 1499.00,
                'in_stock' => 25,
                'is_featured' => false,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/1-5.jpg',
                'summary' => 'Plush satin blindfold paired with soft-padded adjustable wrist cuffs.',
                'categories' => [$catAccessories->id],
                'variants' => false,
            ],
            [
                'slug' => 'obsidian-boned-corset-bustier',
                'name' => 'Obsidian Steel-Boned Corset Bustier',
                'sku' => 'TSB-APP-001',
                'brand_id' => $brandVelvet->id,
                'offer_id' => $festiveOffer->id,
                'product_type' => 'variable',
                'regular_price' => 3999.00,
                'sale_price' => null,
                'in_stock' => 15,
                'is_featured' => true,
                'is_lgbtq' => false,
                'main_image' => 'assets/images/product/1-7.jpg',
                'summary' => 'Sculpting satin corset with front busk closure and lace-up back.',
                'categories' => [$catApparel->id, $catLingerie->id],
                'variants' => true,
            ],
            // LGBTQ+ Products across all 5 subcategories
            [
                'slug' => 'silhouette-realistic-breast-forms',
                'name' => 'Silhouette Realistic Silicone Breast Forms',
                'sku' => 'TSB-LGB-001',
                'brand_id' => $brandPride->id,
                'offer_id' => null,
                'product_type' => 'variable',
                'regular_price' => 6499.00,
                'sale_price' => 5499.00,
                'in_stock' => 14,
                'is_featured' => true,
                'is_lgbtq' => true,
                'main_image' => 'assets/images/product/16.jpg',
                'summary' => 'Ultra-soft medical-grade silicone teardrop forms with natural bounce and warmth.',
                'categories' => [$catLgbtq->id, $subcatModels['Prothesis']->id],
                'variants' => true,
            ],
            [
                'slug' => 'glamour-lace-front-wave-wig',
                'name' => 'Glamour HD Lace-Front Hollywood Wave Wig',
                'sku' => 'TSB-LGB-002',
                'brand_id' => $brandPride->id,
                'offer_id' => null,
                'product_type' => 'simple',
                'regular_price' => 5299.00,
                'sale_price' => 4499.00,
                'in_stock' => 12,
                'is_featured' => true,
                'is_lgbtq' => true,
                'main_image' => 'assets/images/product/1-60.png',
                'summary' => 'Heat-resistant 24-inch synthetic fiber wig with pre-plucked hairline.',
                'categories' => [$catLgbtq->id, $subcatModels['Wigs']->id],
                'variants' => false,
            ],
            [
                'slug' => 'runway-patent-stiletto-heels',
                'name' => 'Runway Patent Stiletto Platform Heels',
                'sku' => 'TSB-LGB-003',
                'brand_id' => $brandPride->id,
                'offer_id' => null,
                'product_type' => 'variable',
                'regular_price' => 4599.00,
                'sale_price' => 3899.00,
                'in_stock' => 20,
                'is_featured' => false,
                'is_lgbtq' => true,
                'main_image' => 'assets/images/TSB-shoes1.jpg',
                'summary' => 'Extended-size 5-inch patent stiletto heels with cushioned arch support.',
                'categories' => [$catLgbtq->id, $subcatModels['Shoes']->id],
                'variants' => true,
            ],
            [
                'slug' => 'prism-chrome-press-on-nails',
                'name' => 'Prism Chrome Coffin Press-On Nail Set',
                'sku' => 'TSB-LGB-004',
                'brand_id' => $brandPride->id,
                'offer_id' => null,
                'product_type' => 'simple',
                'regular_price' => 899.00,
                'sale_price' => 699.00,
                'in_stock' => 40,
                'is_featured' => false,
                'is_lgbtq' => true,
                'main_image' => 'assets/images/TSB-nails.jpg',
                'summary' => '24-piece reusable salon-grade gel press-on nails with adhesive tabs.',
                'categories' => [$catLgbtq->id, $subcatModels['Nails']->id],
                'variants' => false,
            ],
            [
                'slug' => 'pro-velvet-drag-makeup-palette',
                'name' => 'Pro Velvet Full-Coverage Makeup Station Kit',
                'sku' => 'TSB-LGB-005',
                'brand_id' => $brandPride->id,
                'offer_id' => $festiveOffer->id,
                'product_type' => 'simple',
                'regular_price' => 3299.00,
                'sale_price' => 2799.00,
                'in_stock' => 22,
                'is_featured' => true,
                'is_lgbtq' => true,
                'main_image' => 'assets/images/TSB-makeup.jpg',
                'summary' => 'High-pigment contour, color corrector, and shimmer palette for stage & everyday.',
                'categories' => [$catLgbtq->id, $subcatModels['Makeup Station']->id],
                'variants' => false,
            ],
        ];

        foreach ($productsData as $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'brand_id' => $item['brand_id'],
                    'offer_id' => $item['offer_id'],
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'product_type' => $item['product_type'],
                    'regular_price' => $item['regular_price'],
                    'sale_price' => $item['sale_price'],
                    'track_inventory' => true,
                    'in_stock' => $item['in_stock'],
                    'alert_quantity' => 5,
                    'summary' => $item['summary'],
                    'description' => '<p>' . $item['summary'] . ' Shipped in 100% discreet, plain brown packaging with zero external branding.</p>',
                    'specifications' => [
                        ['key' => 'Packaging', 'value' => '100% Discreet Plain Box'],
                        ['key' => 'Dispatch', 'value' => 'Same-day before 4 PM IST'],
                    ],
                    'main_image' => $item['main_image'],
                    'is_published' => true,
                    'show_in_products_page' => true,
                    'is_featured' => $item['is_featured'],
                    'is_lgbtq' => $item['is_lgbtq'],
                ]
            );

            $product->categories()->sync($item['categories']);

            ProductImage::firstOrCreate(
                ['product_id' => $product->id, 'path' => $item['main_image']],
                ['is_main' => true, 'sort_order' => 0]
            );

            if ($item['variants']) {
                $product->attributes()->sync([$sizeAttr->id, $colorAttr->id]);
                $product->attributeValues()->sync([$sizeS->id, $sizeM->id, $sizeL->id, $colorBlack->id, $colorCrimson->id]);

                $variantPairs = [
                    ['S / Obsidian Black', [$sizeS->id, $colorBlack->id], 'S-BLK'],
                    ['M / Crimson', [$sizeM->id, $colorCrimson->id], 'M-CRM'],
                    ['L / Obsidian Black', [$sizeL->id, $colorBlack->id], 'L-BLK'],
                ];

                foreach ($variantPairs as [$vName, $vIds, $vCode]) {
                    ProductVariant::updateOrCreate(
                        ['product_id' => $product->id, 'sku' => $item['sku'] . '-' . $vCode],
                        [
                            'name' => $vName,
                            'attribute_value_ids' => $vIds,
                            'regular_price' => $item['regular_price'],
                            'sale_price' => $item['sale_price'],
                            'manage_stock' => true,
                            'track_inventory' => true,
                            'in_stock' => 10,
                            'alert_quantity' => 3,
                            'is_published' => true,
                        ]
                    );
                }
            }

            ProductReview::firstOrCreate(
                ['product_id' => $product->id, 'reviewer_name' => 'Aarav M.'],
                [
                    'rating' => 5,
                    'title' => 'Discreet & Premium Quality',
                    'comment' => 'Loved the quality and the completely discreet packaging. Delivered in 2 days.',
                    'status' => 'approved',
                ]
            );
        }
    }
}
