<?php

use App\Models\Admin;
use App\Models\Banner;
use App\Models\Setting;
use App\Support\HomePageSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = Admin::create([
        'name' => 'Test Admin',
        'username' => 'admin_hp',
        'email' => 'admin-hp@test.com',
        'password' => bcrypt('password123'),
    ]);
});

test('admin can view home page setup studio with all sections', function () {
    $response = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.homepage.index'));

    $response->assertOk();
    $response->assertSee('Home Page Setup');
    $response->assertSee('Navigation &amp; Mega Menu', false);
    foreach (HomePageSettings::SECTIONS as $meta) {
        $response->assertSee($meta['label']);
    }
});

test('admin can reorder home page sections via ajax', function () {
    $newOrder = [
        'hero',
        'promo_banner',
        'trust_marquee',
        'categories_marquee',
        'latest_arrivals',
        'fresh_arrivals',
        'week_fav',
        'customer_reviews',
        'instagram_gallery',
    ];

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.homepage.reorder'), ['order' => $newOrder])
        ->assertOk()
        ->assertJson(['status' => true, 'order' => $newOrder]);

    expect(HomePageSettings::sectionOrder())->toBe($newOrder);
});

test('admin can toggle section visibility and storefront hides disabled section', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.homepage.toggle'), [
            'section' => 'trust_marquee',
            'enabled' => false,
        ])
        ->assertOk()
        ->assertJson(['status' => true, 'section' => 'trust_marquee', 'enabled' => false]);

    expect(HomePageSettings::sectionVisibility()['trust_marquee'])->toBeFalse();

    $home = $this->get('/');
    $home->assertOk();
    $home->assertDontSee('z-marquee-bar');
});

test('admin can save custom customer reviews and storefront renders them', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.homepage.update'), [
            'active_section' => 'customer_reviews',
            'home_reviews_heading' => 'Client',
            'home_reviews_heading_accent' => 'Love',
            'home_reviews_subtitle' => 'Honest stories from real shoppers.',
            'home_reviews_present' => '1',
            'home_reviews_items_list' => [
                [
                    'name' => 'Zoya Khan',
                    'designation' => 'Jaipur',
                    'rating' => 5,
                    'text' => 'Absolutely loved the discreet luxury parcel!',
                ],
            ],
        ])
        ->assertRedirect();

    $home = $this->get('/');
    $home->assertOk();
    $home->assertSee('Client');
    $home->assertSee('Love');
    $home->assertSee('Zoya Khan');
    $home->assertSee('Absolutely loved the discreet luxury parcel!');
});

test('admin can switch instagram gallery to manual mode and render custom tiles', function () {
    Setting::setValue('home_instagram_mode', 'manual', 'home');
    Setting::setValue('home_instagram_eyebrow', 'Follow us @tsb', 'home');
    Setting::setValue('home_instagram_title', 'Community Looks', 'home');
    Setting::setValue('home_instagram_items', json_encode([
        [
            'image' => 'assets/images/TSB-Banner1.jpg',
            'title' => 'Silk Robe Edit',
            'price' => '₹2,499',
            'link' => '/products',
        ],
    ]), 'home');

    $home = $this->get('/');
    $home->assertOk();
    $home->assertSee('Follow us @tsb');
    $home->assertSee('Community Looks');
    $home->assertSee('Silk Robe Edit');
});

test('admin can create and delete a home hero banner inline', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.homepage.banners.store'), [
            'placement' => 'home_hero',
            'title' => 'Summer Edit | Now Live',
            'subtitle' => 'Light fabrics for warm days.',
            'button_text' => 'Explore',
            'link' => '/products',
            'sort_order' => 1,
            'is_active' => 1,
        ])
        ->assertRedirect();

    $banner = Banner::where('placement', 'home_hero')->where('title', 'Summer Edit | Now Live')->first();
    expect($banner)->not->toBeNull();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.homepage.banners.destroy', $banner))
        ->assertRedirect();

    expect(Banner::find($banner->id))->toBeNull();
});

test('store settings page no longer renders moved home and navigation tabs', function () {
    $response = $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.index'));

    $response->assertOk();
    $response->assertDontSee('tab-panel-home_marquee');
    $response->assertDontSee('tab-panel-home_latest');
    $response->assertDontSee('tab-panel-home_fresh_arrivals');
    $response->assertDontSee('tab-panel-home_week_fav');
    $response->assertDontSee('tab-panel-navigation');
    $response->assertSee('Home Page Setup');
});
