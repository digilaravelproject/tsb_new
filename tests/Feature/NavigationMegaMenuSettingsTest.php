<?php

use App\Models\Admin;
use App\Models\Setting;
use App\Support\NavigationSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function actingAsAdminForNavigation(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'nav-admin@example.com',
        'username' => 'navadmin',
        'mobile' => '5555555555',
        'password' => 'password123',
    ]);
}

function renderHeaderNavFragment(): string
{
    $template = file_get_contents(resource_path('views/templates/basic/partials/header.blade.php'));
    $start = strpos($template, '$dynamicNavItems = \App\Support\NavigationSettings::navMenuItems();');
    $phpStart = strrpos(substr($template, 0, $start), '@php');
    $end = strpos($template, '<!-- Right: Search, Account, Wishlist, Bag -->', $phpStart);
    $snippet = substr($template, $phpStart, $end - $phpStart);

    return Blade::render($snippet, ['isHome' => true]);
}

it('shows header and mega menu tab in admin settings with presets and compact promo preview', function () {
    $admin = actingAsAdminForNavigation();

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('Header &amp; Mega Menu', false);
    $response->assertSee('Quick add page:', false);
    $response->assertSee('600 &times; 380 px', false);
    $response->assertSee('width: 240px; max-width: 100%; height: 150px;', false);
    $response->assertSee('name="megamenu_promo_file"', false);
});

it('saves nav menu items, mega menu columns with badges, promo image, and clears tsb_settings cache', function () {
    Storage::fake('public');
    Cache::put('tsb_settings', ['stale' => true], 3600);
    $admin = actingAsAdminForNavigation();
    $image = UploadedFile::fake()->image('promo.webp', 600, 380);

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'nav_menu_items_present' => '1',
        'nav_menu_items_list' => [
            ['label' => 'Shop Now', 'url' => '/products', 'has_megamenu' => '1', 'sort_order' => 1, 'enabled' => '1'],
            ['label' => 'Home', 'url' => '/', 'has_megamenu' => '0', 'sort_order' => 0, 'enabled' => '1'],
        ],
        'megamenu_columns_present' => '1',
        'megamenu_columns_list' => [
            [
                'title' => 'Featured Drops',
                'enabled' => '1',
                'links' => [
                    ['label' => 'Silk Slips', 'url' => '/category/silk-slips', 'badge' => 'hot', 'enabled' => '1'],
                    ['label' => 'Hidden Link', 'url' => '/hidden', 'badge' => 'sale', 'enabled' => '0'],
                ],
            ],
        ],
        'megamenu_promo_title' => 'Summer Glow',
        'megamenu_promo_desc' => 'Fresh breathable essentials.',
        'megamenu_promo_cta_text' => 'Explore',
        'megamenu_promo_cta_url' => '/offers',
        'megamenu_promo_file' => $image,
    ])->assertRedirect();

    expect(Cache::has('tsb_settings'))->toBeFalse();

    $navItems = NavigationSettings::navMenuItems();
    expect($navItems[0]['label'])->toBe('Home');
    expect($navItems[1]['label'])->toBe('Shop Now');
    expect($navItems[1]['has_megamenu'])->toBeTrue();

    $promoPath = (string) Setting::getValue('megamenu_promo_image');
    expect($promoPath)->toStartWith('storage/navigation/megamenu/');
    Storage::disk('public')->assertExists(substr($promoPath, strlen('storage/')));

    $html = renderHeaderNavFragment();
    expect($html)
        ->toContain('Shop Now')
        ->toContain('Featured Drops')
        ->toContain('Silk Slips')
        ->toContain('faith-tag-red')
        ->toContain('Hot')
        ->toContain('Summer Glow')
        ->toContain('Explore')
        ->not->toContain('Hidden Link');
});

it('rejects unsafe urls and invalid badges in navigation settings', function () {
    $admin = actingAsAdminForNavigation();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'nav_menu_items_present' => '1',
        'nav_menu_items_list' => [
            ['label' => 'Bad', 'url' => 'javascript:alert(1)', 'sort_order' => 0, 'enabled' => '1'],
        ],
        'megamenu_columns_present' => '1',
        'megamenu_columns_list' => [
            [
                'title' => 'Col',
                'enabled' => '1',
                'links' => [
                    ['label' => 'X', 'url' => 'javascript:evil()', 'badge' => 'invalid_badge', 'enabled' => '1'],
                ],
            ],
        ],
        'megamenu_promo_cta_url' => 'javascript:bad()',
    ])->assertSessionHasErrors([
        'nav_menu_items_list.0.url',
        'megamenu_columns_list.0.links.0.url',
        'megamenu_columns_list.0.links.0.badge',
        'megamenu_promo_cta_url',
    ]);
});
