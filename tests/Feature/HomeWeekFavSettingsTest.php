<?php

use App\Http\Controllers\SiteController;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

function actingAsAdminForWeekFav(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'weekfav-admin@example.com',
        'username' => 'weekfavadmin',
        'mobile' => '6666666666',
        'password' => 'password123',
    ]);
}

function createWeekFavProduct(string $name, string $slug, string $sku, ?Category $category = null): Product
{
    $product = Product::create([
        'name' => $name,
        'slug' => $slug,
        'sku' => $sku,
        'regular_price' => 1599,
        'status' => 'published',
        'is_active' => true,
        'stock' => 12,
    ]);

    if ($category) {
        $category->products()->attach($product->id);
    }

    return $product;
}

function renderWeekFavFragment(array $data): string
{
    $template = file_get_contents(resource_path('views/templates/basic/home.blade.php'));
    $startMarker = '14. FAITH DEMO: "THIS WEEK\'S FAVOURITES" CAROUSEL SLIDER';
    $startComment = strpos($template, $startMarker);
    $phpStart = strpos($template, '@php', $startComment);
    $endComment = strpos($template, 'CLIENT REVIEWS & TESTIMONIALS', $phpStart);
    $end = strrpos(substr($template, 0, $endComment), '<!--');
    $snippet = substr($template, $phpStart, $end - $phpStart);

    return Blade::render($snippet, $data);
}

it('shows this weeks favourites tab with debounced search pickers without preloading all products', function () {
    $admin = actingAsAdminForWeekFav();
    $cat = Category::create(['name' => 'Lace Edit', 'slug' => 'lace-edit', 'is_active' => true]);
    $unselected = createWeekFavProduct('Hidden Bra', 'hidden-bra', 'HB-001', $cat);
    $selected = createWeekFavProduct('Picked Bodysuit', 'picked-bodysuit', 'PB-002', $cat);

    Setting::setValue('home_week_fav_product_ids', json_encode([$selected->id]), 'home');
    Setting::setValue('home_week_fav_category_id', $cat->id, 'home');

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('This Week', false);
    $response->assertSee('name="home_week_fav_heading"', false);
    $response->assertSee('name="home_week_fav_heading_accent"', false);
    $response->assertSee('name="home_week_fav_source_mode"', false);
    $response->assertSee('debouncedSearchWfProducts', false);
    $response->assertSee('debouncedSearchWfCategories', false);
    $response->assertSee($selected->name);
    $response->assertDontSee($unselected->name);
    $response->assertSee($cat->name);
});

it('saves custom heading text and clears tsb_settings cache', function () {
    Cache::put('tsb_settings', ['stale' => true], 3600);
    $admin = actingAsAdminForWeekFav();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_week_fav_heading' => 'Editor',
        'home_week_fav_heading_accent' => 'Obsessions',
    ])->assertRedirect();

    expect(Cache::has('tsb_settings'))->toBeFalse();
    expect(Setting::getValue('home_week_fav_heading'))->toBe('Editor');
    expect(Setting::getValue('home_week_fav_heading_accent'))->toBe('Obsessions');
});

it('validates invalid values for this weeks favourites settings', function () {
    $admin = actingAsAdminForWeekFav();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_week_fav_heading' => str_repeat('X', 61),
        'home_week_fav_heading_accent' => str_repeat('Y', 61),
        'home_week_fav_source_mode' => 'bad_mode',
        'home_week_fav_category_id' => 999999,
        'home_week_fav_product_ids_list' => [999999],
    ])->assertSessionHasErrors([
        'home_week_fav_heading',
        'home_week_fav_heading_accent',
        'home_week_fav_source_mode',
        'home_week_fav_category_id',
        'home_week_fav_product_ids_list.0',
    ]);
});

it('saves specific products mode and renders only selected products in order', function () {
    $admin = actingAsAdminForWeekFav();
    $p1 = createWeekFavProduct('First Pick', 'first-pick', 'FP-1');
    $p2 = createWeekFavProduct('Excluded Pick', 'excluded-pick', 'EP-2');
    $p3 = createWeekFavProduct('Third Pick', 'third-pick', 'TP-3');

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_week_fav_heading' => 'Top',
        'home_week_fav_heading_accent' => 'Picks',
        'home_week_fav_source_mode' => 'products',
        'home_week_fav_products_present' => '1',
        'home_week_fav_product_ids_list' => [$p3->id, $p1->id],
    ])->assertRedirect();

    $controller = app(SiteController::class);
    $method = new ReflectionMethod($controller, 'resolveWeekFavData');
    $method->setAccessible(true);
    $wfData = $method->invoke($controller, collect([$p2]), collect(), collect());

    expect($wfData['products']->pluck('id')->all())->toBe([$p3->id, $p1->id]);

    $html = renderWeekFavFragment([
        'bestSellingProducts' => collect([$p2]),
        'homeWeekFav' => $wfData,
    ]);

    expect($html)
        ->toContain('Top')
        ->toContain('<span>Picks</span>')
        ->toContain($p3->name)
        ->toContain($p1->name)
        ->not->toContain($p2->name);
});

it('saves single category mode and returns only that categorys products', function () {
    $admin = actingAsAdminForWeekFav();
    $catA = Category::create(['name' => 'Bridal', 'slug' => 'bridal', 'is_active' => true]);
    $catB = Category::create(['name' => 'Casual', 'slug' => 'casual', 'is_active' => true]);

    $prodA = createWeekFavProduct('Bridal Lace Set', 'bridal-lace-set', 'BLS-1', $catA);
    $prodB = createWeekFavProduct('Casual Tee', 'casual-tee', 'CT-2', $catB);

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_week_fav_source_mode' => 'category',
        'home_week_fav_category_id' => $catA->id,
    ])->assertRedirect();

    $controller = app(SiteController::class);
    $method = new ReflectionMethod($controller, 'resolveWeekFavData');
    $method->setAccessible(true);
    $wfData = $method->invoke($controller, collect([$prodA, $prodB]), collect(), collect());

    expect($wfData['source_mode'])->toBe('category');
    expect($wfData['products']->pluck('id')->all())->toBe([$prodA->id]);
});
