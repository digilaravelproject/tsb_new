<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\LgbtqCollection;
use App\Models\LgbtqPromoBanner;
use App\Models\Page;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Banners
        Banner::updateOrCreate(['placement' => 'home_hero', 'sort_order' => 1], [
            'title' => 'Discreet Luxury, Delivered',
            'subtitle' => 'Curated lingerie, intimate wellness & pride essentials with 100% discreet packaging.',
            'button_text' => 'Shop Collection',
            'link' => '/products',
            'desktop_image' => 'assets/images/TSB-Banner-home.jpg',
            'mobile_image' => 'assets/images/TSB-Banner1.jpg',
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['placement' => 'home_hero', 'sort_order' => 2], [
            'title' => 'Celebrate Every Identity',
            'subtitle' => 'Explore our inclusive LGBTQ+ Pride boutique — prosthesis, wigs, heels & more.',
            'button_text' => 'Explore Pride',
            'link' => '/lgbtq',
            'desktop_image' => 'assets/images/TSB-Banner2.jpg',
            'mobile_image' => 'assets/images/TSB-Banner3.jpg',
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['placement' => 'home_offer', 'sort_order' => 1], [
            'title' => 'Flat 15% Off Boutique Luxe',
            'subtitle' => 'Use code SECRET10 at checkout for an extra 10% off orders above ₹999.',
            'button_text' => 'Shop Offers',
            'link' => '/offers',
            'desktop_image' => 'assets/images/offer_banner/6a5215e8262da1783764456.png',
            'is_active' => true,
        ]);

        Banner::updateOrCreate(['placement' => 'lgbtq_hero', 'sort_order' => 1], [
            'title' => 'Pride Studio by The Secret Boutique',
            'subtitle' => 'Affirming essentials crafted for confidence, comfort, and self-expression.',
            'button_text' => 'Shop Pride',
            'link' => '#lgbtq-collections',
            'desktop_image' => 'assets/images/TSB-Banner4.jpg',
            'mobile_image' => 'assets/images/TSB-Banner6.jpg',
            'is_active' => true,
        ]);

        // LGBTQ+ Collections
        $lgbtqIds = Product::where('is_lgbtq', true)->pluck('id')->all();
        LgbtqCollection::updateOrCreate(['slug' => 'pride-essentials'], [
            'title' => 'Pride Essentials Edit',
            'description' => 'Our most-loved affirming products curated by the Pride Studio team.',
            'product_ids' => array_slice($lgbtqIds, 0, 4),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        LgbtqCollection::updateOrCreate(['slug' => 'stage-and-glamour'], [
            'title' => 'Stage & Glamour',
            'description' => 'High-impact wigs, heels, nails, and full-coverage makeup kits.',
            'product_ids' => $lgbtqIds,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // LGBTQ+ Promo Banners
        LgbtqPromoBanner::updateOrCreate(['unique_key' => 'pride_duo_1'], [
            'title' => 'Affirming Silhouettes & Lace-Front Wigs',
            'type' => 2,
            'images' => [
                ['image' => 'assets/images/promo_banner/69046a4a072371761897034.png', 'link' => '/products/prothesis'],
                ['image' => 'assets/images/promo_banner/69086963108dc1762158947.png', 'link' => '/products/wigs'],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Shipping Methods
        ShippingMethod::updateOrCreate(['name' => 'Standard Discreet Delivery'], [
            'description' => 'Plain brown box, no brand name on label. 3-5 business days.',
            'charge' => 99.00,
            'free_above_amount' => 1999.00,
            'estimated_days' => '3-5 business days',
            'is_active' => true,
        ]);

        ShippingMethod::updateOrCreate(['name' => 'Express Discreet Air'], [
            'description' => 'Priority air shipping in unmarked packaging. 1-2 business days.',
            'charge' => 199.00,
            'free_above_amount' => 4999.00,
            'estimated_days' => '1-2 business days',
            'is_active' => true,
        ]);

        // Coupons
        Coupon::updateOrCreate(['code' => 'SECRET10'], [
            'name' => 'Welcome 10% Off',
            'discount_type' => 'percent',
            'amount' => 10.00,
            'minimum_spend' => 999.00,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addYear(),
            'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'PRIDE500'], [
            'name' => 'Flat ₹500 Off Pride Orders',
            'discount_type' => 'fixed',
            'amount' => 500.00,
            'minimum_spend' => 2499.00,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addYear(),
            'is_active' => true,
        ]);

        // Static Pages
        $pages = [
            'about-us' => ['About The Secret Boutique', '<p>The Secret Boutique is India\'s premier discreet luxury destination for intimate wellness, lingerie, and LGBTQ+ affirming essentials.</p>'],
            'faq' => ['Frequently Asked Questions', '<p><strong>Is packaging discreet?</strong> Yes, 100% plain packaging with no logo or product description on the label.</p>'],
            'privacy-policy' => ['Privacy Policy', '<p>We respect your privacy and never share customer data with third parties.</p>'],
            'terms-of-service' => ['Terms of Service', '<p>All orders are subject to availability and discreet courier guidelines.</p>'],
            'shipping-policy' => ['Discreet Shipping Policy', '<p>Orders placed before 4 PM IST are dispatched the same day via Shiprocket.</p>'],
            'refund-policy' => ['Returns & Refund Policy', '<p>Due to hygiene standards, intimate items are non-returnable unless damaged on arrival.</p>'],
        ];

        foreach ($pages as $slug => [$title, $content]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => $content,
                'is_active' => true,
            ]);
        }
    }
}
