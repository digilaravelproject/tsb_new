<?php

namespace App\Console\Commands;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\LgbtqCollection;
use App\Models\LgbtqPromoBanner;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportLegacySql extends Command
{
    protected $signature = 'tsb:import-live-sql
                            {file : Path to the legacy ViserMart .sql dump}
                            {--base-url= : Live domain base URL to download any missing images}';

    protected $description = 'Import real production catalog, products, variants, LGBTQ collections, banners, and orders from a ViserMart SQL dump into TSB Laravel 13';

    /** @var array<int, string> */
    private array $mediaPaths = [];

    /** @var array<int, string> */
    private array $referencedImages = [];

    public function handle(): int
    {
        $file = (string) $this->argument('file');
        if (! is_file($file)) {
            $this->error("SQL file not found: {$file}");

            return self::FAILURE;
        }

        $this->info('Parsing SQL dump...');
        $sql = file_get_contents($file);
        if ($sql === false) {
            $this->error('Failed to read SQL file.');

            return self::FAILURE;
        }

        $tables = $this->parseAllInserts($sql);
        $this->info('Parsed tables: ' . implode(', ', array_keys($tables)));

        $isSqlite = DB::getDriverName() === 'sqlite';
        DB::statement($isSqlite ? 'PRAGMA foreign_keys = OFF;' : 'SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->truncateTargetTables();

            $this->buildMediaMap($tables['media'] ?? []);
            $this->importCategories($tables['categories'] ?? []);
            $this->importBrands($tables['brands'] ?? []);
            $this->importAttributes($tables['attributes'] ?? [], $tables['attribute_values'] ?? []);
            $this->importOffers($tables['offers'] ?? []);
            $this->importProducts($tables['products'] ?? []);
            $this->importVariants($tables['product_variants'] ?? []);
            $this->importPivotTables(
                $tables['category_product'] ?? [],
                $tables['attribute_product'] ?? [],
                $tables['attribute_value_product'] ?? [],
                $tables['media_product'] ?? []
            );
            $this->importShippingMethods($tables['shipping_methods'] ?? []);
            $this->importBanners($tables['frontends'] ?? []);
            $this->importLgbtq(
                $tables['product_collections'] ?? [],
                $tables['promotional_banners'] ?? [],
                $tables['promotional_banner_images'] ?? []
            );
            $this->importUsersAndOrders(
                $tables['users'] ?? [],
                $tables['orders'] ?? [],
                $tables['order_details'] ?? []
            );
        } finally {
            DB::statement($isSqlite ? 'PRAGMA foreign_keys = ON;' : 'SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->syncMissingImages((string) $this->option('base-url'));

        $this->info('Live production data imported cleanly!');

        return self::SUCCESS;
    }

    private function truncateTargetTables(): void
    {
        $tables = [
            'order_items',
            'orders',
            'carts',
            'wishlists',
            'attribute_value_product',
            'attribute_product',
            'category_product',
            'product_images',
            'product_variants',
            'products',
            'offers',
            'attribute_values',
            'attributes',
            'brands',
            'categories',
            'banners',
            'lgbtq_collections',
            'lgbtq_promo_banners',
            'shipping_methods',
            'users',
        ];

        foreach ($tables as $table) {
            DB::table($table)->delete();
        }
    }

    private function buildMediaMap(array $rows): void
    {
        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            $path = trim((string) ($row['path'] ?? ''), '/');
            $file = ltrim((string) ($row['file_name'] ?? ''), '/');
            if ($id > 0 && $file !== '') {
                $full = $path !== '' ? "{$path}/{$file}" : $file;
                $this->mediaPaths[$id] = $full;
            }
        }
        $this->line('Indexed ' . count($this->mediaPaths) . ' media records.');
    }

    private function importCategories(array $rows): void
    {
        $activeIds = [];
        $count = 0;

        foreach ($rows as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }

            $id = (int) $row['id'];
            $image = $this->resolveExistingAsset($row['image'] ?? null, ['assets/images/category', 'assets/images/categories']);
            $icon = $this->resolveExistingAsset($row['icon'] ?? null, ['assets/images/category/icons', 'assets/images/category_icons', 'assets/images/category']);
            $headerBanner = $this->resolveExistingAsset($row['header_banner'] ?? null, ['assets/images/category_banners', 'assets/images/header_banner']);

            DB::table('categories')->insert([
                'id' => $id,
                'parent_id' => ! empty($row['parent_id']) ? (int) $row['parent_id'] : null,
                'name' => (string) $row['name'],
                'slug' => $this->uniqueSlug('categories', (string) ($row['slug'] ?: Str::slug($row['name'])), $id),
                'description' => $row['meta_description'] ?? null,
                'image' => $image,
                'icon' => $icon,
                'header_banner' => $headerBanner,
                'is_featured' => ! empty($row['is_featured']),
                'is_active' => true,
                'sort_order' => (int) ($row['position'] ?? 0),
                'meta_title' => $row['meta_title'] ?? null,
                'meta_description' => $row['meta_description'] ?? null,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);

            $activeIds[$id] = true;
            $count++;
        }

        // Nullify any parent_id pointing to a soft-deleted parent
        DB::table('categories')
            ->whereNotNull('parent_id')
            ->whereNotIn('parent_id', array_keys($activeIds))
            ->update(['parent_id' => null]);

        $this->line("Imported {$count} categories.");
    }

    private function importBrands(array $rows): void
    {
        $count = 0;
        foreach ($rows as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }

            $id = (int) $row['id'];
            $logo = $this->resolveExistingAsset($row['logo'] ?? null, ['assets/images/brand']);

            DB::table('brands')->insert([
                'id' => $id,
                'name' => (string) $row['name'],
                'slug' => $this->uniqueSlug('brands', (string) ($row['slug'] ?: Str::slug($row['name'])), $id),
                'logo' => $logo,
                'is_featured' => ! empty($row['is_featured']),
                'is_active' => true,
                'meta_title' => $row['meta_title'] ?? null,
                'meta_description' => $row['meta_description'] ?? null,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
            $count++;
        }
        $this->line("Imported {$count} brands.");
    }

    private function importAttributes(array $attrRows, array $valRows): void
    {
        $typeMap = [1 => 'text', 2 => 'color', 3 => 'image'];
        $attrIds = [];

        foreach ($attrRows as $row) {
            $id = (int) $row['id'];
            $typeInt = (int) ($row['type'] ?? 1);
            DB::table('attributes')->insert([
                'id' => $id,
                'name' => (string) $row['name'],
                'type' => $typeMap[$typeInt] ?? 'text',
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
            $attrIds[$id] = true;
        }

        $valCount = 0;
        foreach ($valRows as $row) {
            $attrId = (int) ($row['attribute_id'] ?? 0);
            if (! isset($attrIds[$attrId])) {
                continue;
            }
            DB::table('attribute_values')->insert([
                'id' => (int) $row['id'],
                'attribute_id' => $attrId,
                'name' => (string) $row['name'],
                'value' => (string) ($row['value'] ?? $row['name']),
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
            $valCount++;
        }

        $this->line('Imported ' . count($attrIds) . " attributes and {$valCount} values.");
    }

    private function importOffers(array $rows): void
    {
        $count = 0;
        foreach ($rows as $row) {
            $banner = $this->resolveExistingAsset($row['banner'] ?? null, ['assets/images/offer_banner', 'assets/images/offers']);
            DB::table('offers')->insert([
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'discount_type' => ((int) ($row['discount_type'] ?? 2)) === 1 ? 'fixed' : 'percent',
                'amount' => (float) ($row['amount'] ?? 0),
                'starts_at' => $row['starts_from'] ?? null,
                'ends_at' => $row['ends_at'] ?? null,
                'banner_image' => $banner,
                'is_active' => ! empty($row['status']),
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
            $count++;
        }
        $this->line("Imported {$count} offers.");
    }

    private function importProducts(array $rows): void
    {
        $count = 0;
        foreach ($rows as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }

            $id = (int) $row['id'];
            $mainMediaId = (int) ($row['main_image_id'] ?? 0);
            $mainImage = $mainMediaId > 0 ? ($this->mediaPaths[$mainMediaId] ?? null) : null;
            if ($mainImage) {
                $this->referencedImages[] = $mainImage;
            }

            DB::table('products')->insert([
                'id' => $id,
                'brand_id' => ! empty($row['brand_id']) ? (int) $row['brand_id'] : null,
                'offer_id' => ! empty($row['offer_id']) ? (int) $row['offer_id'] : null,
                'name' => (string) $row['name'],
                'slug' => $this->uniqueSlug('products', (string) ($row['slug'] ?: Str::slug($row['name'])), $id),
                'sku' => $row['sku'] ?? null,
                'product_type' => ((int) ($row['product_type'] ?? 1)) === 2 ? 'variable' : 'simple',
                'regular_price' => (float) ($row['regular_price'] ?? 0),
                'sale_price' => $row['sale_price'] !== null ? (float) $row['sale_price'] : null,
                'sale_starts_from' => $row['sale_starts_from'] ?? null,
                'sale_ends_at' => $row['sale_ends_at'] ?? null,
                'track_inventory' => ! empty($row['track_inventory']),
                'in_stock' => (int) ($row['in_stock'] ?? 0),
                'alert_quantity' => (int) ($row['alert_quantity'] ?? 5),
                'summary' => $row['summary'] ?? null,
                'description' => $row['description'] ?? null,
                'extra_descriptions' => $row['extra_descriptions'] ?? null,
                'specifications' => $row['specification'] ?? null,
                'main_image' => $mainImage,
                'is_published' => ! empty($row['is_published']),
                'show_in_products_page' => ! empty($row['show_in_products_page']),
                'is_featured' => false,
                'is_lgbtq' => false,
                'meta_title' => $row['meta_title'] ?? null,
                'meta_description' => $row['meta_description'] ?? null,
                'meta_keywords' => $row['meta_keywords'] ?? null,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);

            if ($mainImage) {
                DB::table('product_images')->insert([
                    'product_id' => $id,
                    'path' => $mainImage,
                    'is_main' => true,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $count++;
        }
        $this->line("Imported {$count} products.");
    }

    private function importVariants(array $rows): void
    {
        $productIds = DB::table('products')->pluck('id')->flip()->all();
        $count = 0;

        foreach ($rows as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }
            $productId = (int) ($row['product_id'] ?? 0);
            if (! isset($productIds[$productId])) {
                continue;
            }

            $mediaId = (int) ($row['main_image_id'] ?? 0);
            $image = $mediaId > 0 ? ($this->mediaPaths[$mediaId] ?? null) : null;
            if ($image) {
                $this->referencedImages[] = $image;
            }

            DB::table('product_variants')->insert([
                'id' => (int) $row['id'],
                'product_id' => $productId,
                'sku' => $row['sku'] ?? null,
                'name' => $row['name'] ?? null,
                'attribute_value_ids' => $row['attribute_values'] ?? '[]',
                'regular_price' => (float) ($row['regular_price'] ?? 0),
                'sale_price' => $row['sale_price'] !== null ? (float) $row['sale_price'] : null,
                'sale_starts_from' => $row['sale_starts_from'] ?? null,
                'sale_ends_at' => $row['sale_ends_at'] ?? null,
                'manage_stock' => ! empty($row['manage_stock']),
                'track_inventory' => ! empty($row['track_inventory']),
                'in_stock' => (int) ($row['in_stock'] ?? 0),
                'alert_quantity' => (int) ($row['alert_quantity'] ?? 5),
                'image' => $image,
                'is_published' => ! empty($row['is_published']),
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
            $count++;
        }

        $this->line("Imported {$count} product variants.");
    }

    private function importPivotTables(array $catProd, array $attrProd, array $attrValProd, array $mediaProd): void
    {
        $productIds = DB::table('products')->pluck('id')->flip()->all();
        $categoryIds = DB::table('categories')->pluck('id')->flip()->all();
        $attrIds = DB::table('attributes')->pluck('id')->flip()->all();
        $valIds = DB::table('attribute_values')->pluck('id')->flip()->all();

        foreach ($catProd as $row) {
            $cId = (int) ($row['category_id'] ?? 0);
            $pId = (int) ($row['product_id'] ?? 0);
            if (isset($categoryIds[$cId], $productIds[$pId])) {
                DB::table('category_product')->insertOrIgnore(['category_id' => $cId, 'product_id' => $pId]);
            }
        }

        foreach ($attrProd as $row) {
            $aId = (int) ($row['attribute_id'] ?? 0);
            $pId = (int) ($row['product_id'] ?? 0);
            if (isset($attrIds[$aId], $productIds[$pId])) {
                DB::table('attribute_product')->insertOrIgnore(['attribute_id' => $aId, 'product_id' => $pId]);
            }
        }

        foreach ($attrValProd as $row) {
            $vId = (int) ($row['attribute_value_id'] ?? 0);
            $pId = (int) ($row['product_id'] ?? 0);
            if (isset($valIds[$vId], $productIds[$pId])) {
                DB::table('attribute_value_product')->insertOrIgnore(['attribute_value_id' => $vId, 'product_id' => $pId]);
            }
        }

        $sort = 1;
        foreach ($mediaProd as $row) {
            $mId = (int) ($row['media_id'] ?? 0);
            $pId = (int) ($row['product_id'] ?? 0);
            $path = $this->mediaPaths[$mId] ?? null;
            if ($path && isset($productIds[$pId])) {
                $this->referencedImages[] = $path;
                DB::table('product_images')->insert([
                    'product_id' => $pId,
                    'path' => $path,
                    'is_main' => false,
                    'sort_order' => $sort++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Mark LGBTQ products if they belong to LGBTQ+ or its subcategories
        $lgbtqParent = DB::table('categories')->where('slug', 'lgbtq')->orWhere('name', 'like', '%LGBTQ%')->first();
        if ($lgbtqParent) {
            $lgbtqCatIds = DB::table('categories')->where('id', $lgbtqParent->id)->orWhere('parent_id', $lgbtqParent->id)->pluck('id')->all();
            $lgbtqProductIds = DB::table('category_product')->whereIn('category_id', $lgbtqCatIds)->pluck('product_id')->all();
            if (! empty($lgbtqProductIds)) {
                DB::table('products')->whereIn('id', $lgbtqProductIds)->update(['is_lgbtq' => true]);
            }
        }
    }

    private function importShippingMethods(array $rows): void
    {
        foreach ($rows as $row) {
            DB::table('shipping_methods')->insert([
                'id' => (int) $row['id'],
                'name' => (string) $row['name'],
                'description' => $row['description'] ?? null,
                'charge' => (float) ($row['charge'] ?? 0),
                'estimated_days' => isset($row['shipping_time']) ? (string) $row['shipping_time'] . ' days' : null,
                'is_active' => ! empty($row['status']),
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }
    }

    private function importBanners(array $frontends): void
    {
        $sortHome = 1;
        $sortLgbtq = 1;

        foreach ($frontends as $row) {
            $key = (string) ($row['data_keys'] ?? '');
            $values = json_decode((string) ($row['data_values'] ?? '{}'), true) ?: [];

            if ($key === 'banner.element') {
                $desktop = $this->resolveExistingAsset($values['slider'] ?? null, ['assets/images/frontend/banner', 'assets/images/header_banner', 'assets/images']);
                $mobile = $this->resolveExistingAsset($values['mobile_slider'] ?? null, ['assets/images/frontend/banner', 'assets/images/header_banner', 'assets/images']);

                DB::table('banners')->insert([
                    'placement' => 'home_hero',
                    'title' => $values['title'] ?? null,
                    'subtitle' => $values['subtitle'] ?? null,
                    'button_text' => $values['button_text'] ?? 'Shop Now',
                    'link' => $values['link'] ?? '/products',
                    'desktop_image' => $desktop,
                    'mobile_image' => $mobile,
                    'sort_order' => $sortHome++,
                    'is_active' => true,
                    'created_at' => $row['created_at'] ?? now(),
                    'updated_at' => $row['updated_at'] ?? now(),
                ]);
            } elseif ($key === 'lgbtq_banner.element') {
                $desktop = $this->resolveExistingAsset($values['slider'] ?? null, ['assets/images/frontend/lgbtq_banner', 'assets/images']);
                $mobile = $this->resolveExistingAsset($values['mobile_slider'] ?? null, ['assets/images/frontend/lgbtq_banner', 'assets/images']);

                DB::table('banners')->insert([
                    'placement' => 'lgbtq_hero',
                    'title' => $values['title'] ?? 'Pride Studio',
                    'subtitle' => $values['subtitle'] ?? null,
                    'button_text' => $values['button_text'] ?? 'Shop Pride',
                    'link' => $values['link'] ?? '/lgbtq',
                    'desktop_image' => $desktop,
                    'mobile_image' => $mobile,
                    'sort_order' => $sortLgbtq++,
                    'is_active' => true,
                    'created_at' => $row['created_at'] ?? now(),
                    'updated_at' => $row['updated_at'] ?? now(),
                ]);
            } elseif ($key === 'policy_pages.element') {
                $slug = (string) ($row['slug'] ?? Str::slug($values['title'] ?? 'policy'));
                DB::table('pages')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'title' => (string) ($values['title'] ?? Str::title(str_replace('-', ' ', $slug))),
                        'content' => (string) ($values['details'] ?? ''),
                        'is_active' => true,
                        'created_at' => $row['created_at'] ?? now(),
                        'updated_at' => $row['updated_at'] ?? now(),
                    ]
                );
            }
        }
    }

    private function importLgbtq(array $collections, array $promoBanners, array $promoImages): void
    {
        $sort = 1;
        foreach ($collections as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }
            $uniqueKey = (string) ($row['unique_key'] ?? '');
            if (! str_starts_with($uniqueKey, 'lgbtq')) {
                continue;
            }

            $productIds = json_decode((string) ($row['product_ids'] ?? '[]'), true) ?: [];
            $banner = $this->resolveExistingAsset($row['banner'] ?? null, ['assets/images/collection']);
            DB::table('lgbtq_collections')->insert([
                'title' => (string) ($row['title'] ?? 'Pride Collection'),
                'slug' => Str::slug(($row['title'] ?? 'pride') . '-' . $row['id']),
                'description' => null,
                'banner' => $banner,
                'banner_position' => $row['banner_position'] ?? 'left',
                'product_ids' => json_encode(array_map('intval', $productIds)),
                'sort_order' => $sort++,
                'is_active' => true,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }

        $imagesByBanner = [];
        foreach ($promoImages as $img) {
            $bId = (int) ($img['promotional_banner_id'] ?? 0);
            $path = $this->resolveExistingAsset($img['image'] ?? null, ['assets/images/promo_banner', 'assets/images/frontend/lgbtq_promo']);
            $imagesByBanner[$bId][] = [
                'image' => $path,
                'link' => $img['link'] ?? '/lgbtq',
            ];
        }

        $pSort = 1;
        foreach ($promoBanners as $row) {
            if (! empty($row['deleted_at'])) {
                continue;
            }
            $bId = (int) $row['id'];
            DB::table('lgbtq_promo_banners')->insert([
                'title' => $row['title'] ?? null,
                'unique_key' => (string) ($row['unique_key'] ?? 'promo_' . $bId),
                'type' => (int) ($row['type'] ?? 1),
                'images' => json_encode($imagesByBanner[$bId] ?? []),
                'sort_order' => $pSort++,
                'is_active' => true,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }
    }

    private function importUsersAndOrders(array $users, array $orders, array $orderDetails): void
    {
        foreach ($users as $row) {
            $id = (int) $row['id'];
            $email = (string) ($row['email'] ?? "user{$id}@example.com");
            DB::table('users')->insertOrIgnore([
                'id' => $id,
                'name' => trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? '')) ?: ($row['username'] ?? "Customer {$id}"),
                'email' => $email,
                'phone' => $row['mobile'] ?? null,
                'password' => (string) ($row['password'] ?? bcrypt('password123')),
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }

        $orderStatusMap = [0 => 'pending', 1 => 'processing', 2 => 'dispatched', 3 => 'delivered', 4 => 'cancelled', 9 => 'initiated'];

        foreach ($orders as $row) {
            $id = (int) $row['id'];
            $shipping = json_decode((string) ($row['shipping_address'] ?? '{}'), true) ?: [];

            DB::table('orders')->insert([
                'id' => $id,
                'order_number' => (string) ($row['order_number'] ?? 'TSB-' . $id),
                'user_id' => ! empty($row['user_id']) ? (int) $row['user_id'] : null,
                'session_id' => $row['guest_id'] ?? null,
                'customer_name' => $shipping['name'] ?? ($shipping['firstname'] ?? 'Guest Customer'),
                'customer_email' => $shipping['email'] ?? null,
                'customer_phone' => (string) ($shipping['mobile'] ?? '0000000000'),
                'shipping_address' => json_encode($shipping),
                'shipping_method_id' => ! empty($row['shipping_method_id']) ? (int) $row['shipping_method_id'] : null,
                'shipping_charge' => (float) ($row['shipping_charge'] ?? 0),
                'subtotal' => (float) ($row['subtotal'] ?? 0),
                'discount_amount' => 0,
                'total_amount' => (float) ($row['total_amount'] ?? 0),
                'payment_method' => ! empty($row['is_cod']) ? 'cod' : 'razorpay',
                'payment_status' => ((int) ($row['payment_status'] ?? 0)) === 1 ? 'paid' : 'pending',
                'is_cod' => ! empty($row['is_cod']),
                'order_status' => $orderStatusMap[(int) ($row['status'] ?? 0)] ?? 'pending',
                'tracking_number' => $row['tracking_number'] ?? null,
                'courier_name' => $row['courier_service'] ?? null,
                'courier_order_id' => $row['courier_order_id'] ?? null,
                'courier_shipment_id' => $row['courier_shipment_id'] ?? null,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }

        $orderIds = DB::table('orders')->pluck('id')->flip()->all();
        $productNames = DB::table('products')->pluck('name', 'id')->all();

        foreach ($orderDetails as $row) {
            $oId = (int) ($row['order_id'] ?? 0);
            if (! isset($orderIds[$oId])) {
                continue;
            }
            $pId = ! empty($row['product_id']) ? (int) $row['product_id'] : null;
            $qty = max(1, (int) ($row['quantity'] ?? 1));
            $price = (float) ($row['price'] ?? 0);

            DB::table('order_items')->insert([
                'order_id' => $oId,
                'product_id' => $pId,
                'product_variant_id' => ! empty($row['product_variant_id']) ? (int) $row['product_variant_id'] : null,
                'product_name' => $productNames[$pId] ?? 'Boutique Item',
                'quantity' => $qty,
                'unit_price' => $price,
                'total_price' => $qty * $price,
                'created_at' => $row['created_at'] ?? now(),
                'updated_at' => $row['updated_at'] ?? now(),
            ]);
        }

        $this->line('Imported ' . count($users) . ' users and ' . count($orders) . ' orders.');
    }

    private function resolveExistingAsset(?string $filename, array $dirs): ?string
    {
        if (! $filename) {
            return null;
        }
        $filename = ltrim($filename, '/');
        if (str_starts_with($filename, 'assets/')) {
            $this->referencedImages[] = $filename;

            return $filename;
        }

        foreach ($dirs as $dir) {
            $candidate = "{$dir}/{$filename}";
            if (is_file(public_path($candidate))) {
                $this->referencedImages[] = $candidate;

                return $candidate;
            }
        }

        $fallback = "{$dirs[0]}/{$filename}";
        $this->referencedImages[] = $fallback;

        return $fallback;
    }

    private function syncMissingImages(string $baseUrl): void
    {
        $unique = array_values(array_unique(array_filter($this->referencedImages)));
        $missing = array_values(array_filter($unique, fn (string $p) => ! is_file(public_path($p))));

        $this->info('Total referenced images: ' . count($unique) . ' | Missing locally: ' . count($missing));

        if (empty($missing) || $baseUrl === '') {
            return;
        }

        $baseUrl = rtrim($baseUrl, '/');
        $downloaded = 0;

        foreach ($missing as $relativePath) {
            $encoded = implode('/', array_map('rawurlencode', explode('/', $relativePath)));
            $url = "{$baseUrl}/{$encoded}";
            try {
                $response = Http::timeout(10)->get($url);
                if ($response->successful()) {
                    $dest = public_path($relativePath);
                    if (! is_dir(dirname($dest))) {
                        mkdir(dirname($dest), 0755, true);
                    }
                    file_put_contents($dest, $response->body());
                    $downloaded++;
                }
            } catch (\Throwable) {
                // Ignore individual download failures
            }
        }

        $this->info("Downloaded {$downloaded} missing image(s) from {$baseUrl}.");
    }

    private function uniqueSlug(string $table, string $baseSlug, int $id): string
    {
        $slug = $baseSlug !== '' ? $baseSlug : "{$table}-{$id}";
        if (! DB::table($table)->where('slug', $slug)->exists()) {
            return $slug;
        }

        return "{$slug}-{$id}";
    }

    /**
     * Parse all INSERT INTO `table` (`col1`, ...) VALUES (...), (...); statements.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function parseAllInserts(string $sql): array
    {
        $result = [];
        $len = strlen($sql);
        $offset = 0;

        while (preg_match('/INSERT INTO `([^`]+)` \(([^)]+)\) VALUES\s*/i', $sql, $match, PREG_OFFSET_CAPTURE, $offset)) {
            $table = $match[1][0];
            $cols = array_map(fn ($c) => trim($c, " `\t\r\n"), explode(',', $match[2][0]));
            $pos = $match[0][1] + strlen($match[0][0]);

            $rows = [];
            while ($pos < $len) {
                while ($pos < $len && ctype_space($sql[$pos])) {
                    $pos++;
                }
                if ($pos >= $len || $sql[$pos] === ';') {
                    $pos++;
                    break;
                }
                if ($sql[$pos] === ',') {
                    $pos++;
                    continue;
                }
                if ($sql[$pos] !== '(') {
                    break;
                }

                [$values, $pos] = $this->parseTuple($sql, $pos, $len);
                if (count($values) === count($cols)) {
                    $rows[] = array_combine($cols, $values);
                }
            }

            $result[$table] = array_merge($result[$table] ?? [], $rows);
            $offset = $pos;
        }

        return $result;
    }

    /**
     * @return array{0: array<int, mixed>, 1: int}
     */
    private function parseTuple(string $sql, int $pos, int $len): array
    {
        $pos++; // skip '('
        $values = [];

        while ($pos < $len) {
            while ($pos < $len && ctype_space($sql[$pos])) {
                $pos++;
            }
            if ($pos >= $len) {
                break;
            }
            if ($sql[$pos] === ')') {
                $pos++;
                break;
            }

            if ($sql[$pos] === "'") {
                $pos++;
                $str = '';
                while ($pos < $len) {
                    $ch = $sql[$pos];
                    if ($ch === '\\' && $pos + 1 < $len) {
                        $next = $sql[$pos + 1];
                        $str .= match ($next) {
                            'n' => "\n",
                            'r' => "\r",
                            't' => "\t",
                            '0' => "\0",
                            default => $next,
                        };
                        $pos += 2;
                        continue;
                    }
                    if ($ch === "'") {
                        if ($pos + 1 < $len && $sql[$pos + 1] === "'") {
                            $str .= "'";
                            $pos += 2;
                            continue;
                        }
                        $pos++;
                        break;
                    }
                    $str .= $ch;
                    $pos++;
                }
                $values[] = $str;
            } else {
                $start = $pos;
                while ($pos < $len && $sql[$pos] !== ',' && $sql[$pos] !== ')') {
                    $pos++;
                }
                $raw = trim(substr($sql, $start, $pos - $start));
                if (strcasecmp($raw, 'NULL') === 0) {
                    $values[] = null;
                } elseif (is_numeric($raw)) {
                    $values[] = str_contains($raw, '.') ? (float) $raw : (int) $raw;
                } else {
                    $values[] = $raw;
                }
            }

            while ($pos < $len && ctype_space($sql[$pos])) {
                $pos++;
            }
            if ($pos < $len && $sql[$pos] === ',') {
                $pos++;
            }
        }

        return [$values, $pos];
    }
}
