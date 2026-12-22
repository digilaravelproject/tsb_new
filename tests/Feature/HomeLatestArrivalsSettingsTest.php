<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

function actingAsAdminForLatestArrivals(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'latest-admin@example.com',
        'username' => 'latestadmin',
        'mobile' => '8888888888',
        'password' => 'password123',
    ]);
}

function createCategoryWithProduct(string $name, string $slug, string $sku): Category
{
    $category = Category::create([
        'name' => $name,
        'slug' => $slug,
        'is_active' => true,
    ]);

    $product = Product::create([
        'name' => $name.' Item',
        'slug' => $slug.'-item',
        'sku' => $sku,
        'regular_price' => 999,
        'status' => 'published',
        'is_active' => true,
        'stock' => 10,
    ]);

    $category->products()->attach($product->id);

    return $category;
}

function renderLatestArrivalsHeaderFragment(array $data): string
{
    $template = file_get_contents(resource_path('views/templates/basic/home.blade.php'));
    $start = strpos($template, '$dynamicTabCategories = $dynamicTabCategories ?? collect();');
    $end = strpos($template, '<!-- Tab 1: New in (Swiper Slider) -->');
    $snippet = "@php\n            ".substr($template, $start, $end - $start);

    return Blade::render($snippet, $data);
}

it('shows our latest arrivals tab and category repeater in admin settings', function () {
    $admin = actingAsAdminForLatestArrivals();
    $cat = createCategoryWithProduct('Bras', 'bras', 'BR-001');

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('Our Latest Arrivals');
    $response->assertSee('name="home_latest_categories_present"', false);
    $response->assertSee($cat->name);
});

it('saves ordered enabled and disabled categories and deduplicates ids', function () {
    $admin = actingAsAdminForLatestArrivals();
    $catA = createCategoryWithProduct('Shape Wear', 'shape-wear', 'SW-001');
    $catB = createCategoryWithProduct('Bras', 'bras', 'BR-002');
    $catC = createCategoryWithProduct('Active Wear', 'active-wear', 'AW-003');
    $catD = createCategoryWithProduct('Swim Wear', 'swim-wear', 'SM-004');

    $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_latest_categories_present' => '1',
        'home_latest_categories_items' => [
            ['id' => $catD->id, 'sort_order' => 2, 'enabled' => '1'],
            ['id' => $catB->id, 'sort_order' => 0, 'enabled' => '1'],
            ['id' => $catC->id, 'sort_order' => 1, 'enabled' => '0'],
            ['id' => $catA->id, 'sort_order' => 3, 'enabled' => '1'],
            ['id' => $catB->id, 'sort_order' => 4, 'enabled' => '1'],
        ],
    ]);

    $response->assertRedirect();

    $saved = json_decode((string) Setting::getValue('home_latest_categories'), true);
    expect($saved)->toBeArray()->toHaveCount(4);
    expect($saved[0])->toMatchArray(['id' => $catB->id, 'sort_order' => 0, 'enabled' => true]);
    expect($saved[1])->toMatchArray(['id' => $catC->id, 'sort_order' => 1, 'enabled' => false]);
    expect($saved[2])->toMatchArray(['id' => $catD->id, 'sort_order' => 2, 'enabled' => true]);
    expect($saved[3])->toMatchArray(['id' => $catA->id, 'sort_order' => 3, 'enabled' => true]);
});

it('persists empty array when admin removes all category tabs', function () {
    $admin = actingAsAdminForLatestArrivals();
    $cat = createCategoryWithProduct('Bras', 'bras', 'BR-005');

    Setting::setValue('home_latest_categories', json_encode([
        ['id' => $cat->id, 'sort_order' => 0, 'enabled' => true],
    ]), 'home');

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_latest_categories_present' => '1',
    ])->assertRedirect();

    expect(Setting::getValue('home_latest_categories'))->toBe('[]');
});

it('validates invalid category id in latest arrivals settings', function () {
    $admin = actingAsAdminForLatestArrivals();

    $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_latest_categories_present' => '1',
        'home_latest_categories_items' => [
            ['id' => 999999, 'sort_order' => 0, 'enabled' => '1'],
        ],
    ]);

    $response->assertSessionHasErrors(['home_latest_categories_items.0.id']);
});

it('renders New, Best Sellers, and dynamic category tabs in header markup', function () {
    $catA = createCategoryWithProduct('Swim Wear', 'swim-wear', 'SM-006');
    $catB = createCategoryWithProduct('Intimate Wear', 'intimate-wear', 'IW-007');
    $catA->products_count = 1;
    $catB->products_count = 1;

    $html = renderLatestArrivalsHeaderFragment([
        'newArrivals' => collect([1, 2, 3]),
        'bestSellers' => collect([1, 2]),
        'dynamicTabCategories' => collect([$catA, $catB]),
    ]);

    expect($html)
        ->toContain('Our Latest')
        ->toContain('<em>Arrivals</em>')
        ->toContain('New (3)')
        ->toContain('Best Sellers (2)')
        ->toContain('Swim Wear (1)')
        ->toContain('Intimate Wear (1)');
});

it('allows admin to customize the section heading and italic accent', function () {
    $admin = actingAsAdminForLatestArrivals();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_latest_heading' => 'Trending Now',
        'home_latest_heading_accent' => 'Drops',
    ])->assertRedirect();

    expect(Setting::getValue('home_latest_heading'))->toBe('Trending Now');
    expect(Setting::getValue('home_latest_heading_accent'))->toBe('Drops');

    $html = renderLatestArrivalsHeaderFragment([
        'newArrivals' => collect([1]),
        'bestSellers' => collect([1]),
        'dynamicTabCategories' => collect(),
        'homeLatestHeading' => [
            'text' => 'Trending Now',
            'accent' => 'Drops',
        ],
    ]);

    expect($html)
        ->toContain('Trending Now <em>Drops</em>')
        ->not->toContain('Our Latest');
});

it('validates max length for latest arrivals heading fields', function () {
    $admin = actingAsAdminForLatestArrivals();
    $tooLong = str_repeat('X', 61);

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_latest_heading' => $tooLong,
        'home_latest_heading_accent' => $tooLong,
    ])->assertSessionHasErrors([
        'home_latest_heading',
        'home_latest_heading_accent',
    ]);
});
