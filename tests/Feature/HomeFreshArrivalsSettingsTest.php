<?php

use App\Http\Controllers\SiteController;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function actingAsAdminForFreshArrivals(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'fresh-admin@example.com',
        'username' => 'freshadmin',
        'mobile' => '7777777777',
        'password' => 'password123',
    ]);
}

function createFreshProduct(string $name, string $slug, string $sku, ?Category $category = null): Product
{
    $product = Product::create([
        'name' => $name,
        'slug' => $slug,
        'sku' => $sku,
        'regular_price' => 1299,
        'status' => 'published',
        'is_active' => true,
        'stock' => 10,
    ]);

    if ($category) {
        $category->products()->attach($product->id);
    }

    return $product;
}

function renderFreshArrivalsFragment(array $data): string
{
    $template = file_get_contents(resource_path('views/templates/basic/home.blade.php'));
    $startMarker = 'FAITH DEMO: FRESH ARRIVALS (2 VERTICAL OPPOSITE-SCROLLING PRODUCT COLUMNS)';
    $startComment = strpos($template, $startMarker);
    $phpStart = strpos($template, '@php', $startComment);
    $end = strpos($template, '<!-- =========================================================================='.PHP_EOL.'     14. FAITH DEMO', $phpStart);
    if ($end === false) {
        $end = strpos($template, '14. FAITH DEMO: "THIS WEEK\'S FAVOURITES"', $phpStart);
        $end = strrpos(substr($template, 0, $end), '<!--');
    }
    $snippet = substr($template, $phpStart, $end - $phpStart);

    return Blade::render($snippet, $data);
}

it('shows fresh arrivals tab with compact preview, text/link options, and debounced search pickers without preloading all products', function () {
    $admin = actingAsAdminForFreshArrivals();
    $cat = Category::create(['name' => 'Silk Wear', 'slug' => 'silk-wear', 'is_active' => true]);
    $unselectedProduct = createFreshProduct('Velvet Robe', 'velvet-robe', 'VR-001', $cat);
    $selectedProduct = createFreshProduct('Satin Chemise', 'satin-chemise', 'SC-002', $cat);

    Setting::setValue('home_fresh_arrivals_product_ids', json_encode([$selectedProduct->id]), 'home');
    Setting::setValue('home_fresh_arrivals_category_id', $cat->id, 'home');

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('Fresh Arrivals Section');
    $response->assertSee('width: 240px; max-width: 100%; height: 126px;', false);
    $response->assertSee('1920');
    $response->assertSee('705 px');
    $response->assertSee('name="home_fresh_arrivals_bg_file"', false);
    $response->assertSee('name="home_fresh_arrivals_heading_solid"', false);
    $response->assertSee('name="home_fresh_arrivals_heading_stroke"', false);
    $response->assertSee('name="home_fresh_arrivals_subtitle"', false);
    $response->assertSee('name="home_fresh_arrivals_cta_text"', false);
    $response->assertSee('name="home_fresh_arrivals_cta_url"', false);
    $response->assertSee('name="home_fresh_arrivals_source_mode"', false);
    $response->assertSee('Quick fill:', false);
    $response->assertSee('debouncedSearchFreshProducts', false);
    $response->assertSee('debouncedSearchFreshCategories', false);
    $response->assertSee($selectedProduct->name);
    $response->assertDontSee($unselectedProduct->name);
    $response->assertSee($cat->name);
});

it('returns debounced search results for products and categories endpoints', function () {
    $admin = actingAsAdminForFreshArrivals();
    $catSilk = Category::create(['name' => 'Luxury Silk', 'slug' => 'luxury-silk', 'is_active' => true]);
    $catCotton = Category::create(['name' => 'Everyday Cotton', 'slug' => 'everyday-cotton', 'is_active' => true]);
    $prodSilk = createFreshProduct('Crimson Silk Slip', 'crimson-silk-slip', 'CSS-101', $catSilk);
    $prodCotton = createFreshProduct('Basic Cotton Top', 'basic-cotton-top', 'BCT-202', $catCotton);

    $this->actingAs($admin, 'admin')
        ->getJson(route('admin.settings.search-products', ['q' => 'Crimson']))
        ->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonFragment(['id' => $prodSilk->id, 'name' => 'Crimson Silk Slip', 'sku' => 'CSS-101'])
        ->assertJsonMissing(['name' => $prodCotton->name]);

    $this->actingAs($admin, 'admin')
        ->getJson(route('admin.settings.search-products', ['q' => 'BCT-202']))
        ->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonFragment(['id' => $prodCotton->id]);

    $this->actingAs($admin, 'admin')
        ->getJson(route('admin.settings.search-categories', ['q' => 'Silk']))
        ->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonFragment(['id' => $catSilk->id, 'name' => 'Luxury Silk', 'products_count' => 1])
        ->assertJsonMissing(['name' => $catCotton->name]);
});

it('saves custom text, cta url, background image upload, and clears tsb_settings cache', function () {
    Storage::fake('public');
    Cache::put('tsb_settings', ['stale' => true], 3600);
    $admin = actingAsAdminForFreshArrivals();

    $image = UploadedFile::fake()->image('fresh-bg.jpg', 1920, 950);

    $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_fresh_arrivals_heading_solid' => 'Season',
        'home_fresh_arrivals_heading_stroke' => 'Spotlight',
        'home_fresh_arrivals_subtitle' => 'Hand-picked icons scrolling live.',
        'home_fresh_arrivals_cta_text' => 'Explore Collection',
        'home_fresh_arrivals_cta_url' => '/collections/spotlight',
        'home_fresh_arrivals_bg_file' => $image,
    ]);

    $response->assertRedirect();
    expect(Cache::has('tsb_settings'))->toBeFalse();
    expect(Setting::getValue('home_fresh_arrivals_heading_solid'))->toBe('Season');
    expect(Setting::getValue('home_fresh_arrivals_heading_stroke'))->toBe('Spotlight');
    expect(Setting::getValue('home_fresh_arrivals_subtitle'))->toBe('Hand-picked icons scrolling live.');
    expect(Setting::getValue('home_fresh_arrivals_cta_text'))->toBe('Explore Collection');
    expect(Setting::getValue('home_fresh_arrivals_cta_url'))->toBe('/collections/spotlight');

    $savedBg = (string) Setting::getValue('home_fresh_arrivals_bg_image');
    expect($savedBg)->toStartWith('storage/home/fresh-arrivals/');
    Storage::disk('public')->assertExists(substr($savedBg, strlen('storage/')));

    // Removing the custom background image deletes the stored file and clears setting
    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_fresh_arrivals_remove_bg' => '1',
    ])->assertRedirect();

    expect(Setting::getValue('home_fresh_arrivals_bg_image'))->toBe('');
    Storage::disk('public')->assertMissing(substr($savedBg, strlen('storage/')));
});

it('rejects unsafe cta url schemes and invalid fresh arrivals values', function () {
    $admin = actingAsAdminForFreshArrivals();

    $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_fresh_arrivals_cta_url' => 'javascript:alert(1)',
        'home_fresh_arrivals_source_mode' => 'invalid_mode',
        'home_fresh_arrivals_category_id' => 999999,
        'home_fresh_arrivals_product_ids_list' => [999999],
        'home_fresh_arrivals_heading_solid' => str_repeat('A', 61),
    ]);

    $response->assertSessionHasErrors([
        'home_fresh_arrivals_cta_url',
        'home_fresh_arrivals_source_mode',
        'home_fresh_arrivals_category_id',
        'home_fresh_arrivals_product_ids_list.0',
        'home_fresh_arrivals_heading_solid',
    ]);
});

it('saves specific products mode and renders only selected products and dynamic copy', function () {
    $admin = actingAsAdminForFreshArrivals();
    $p1 = createFreshProduct('Alpha Gown', 'alpha-gown', 'AG-1');
    $p2 = createFreshProduct('Beta Slip', 'beta-slip', 'BS-2');
    $p3 = createFreshProduct('Gamma Wrap', 'gamma-wrap', 'GW-3');

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_fresh_arrivals_source_mode' => 'products',
        'home_fresh_arrivals_products_present' => '1',
        'home_fresh_arrivals_product_ids_list' => [$p3->id, $p1->id],
    ])->assertRedirect();

    $savedIds = json_decode((string) Setting::getValue('home_fresh_arrivals_product_ids'), true);
    expect($savedIds)->toBe([$p3->id, $p1->id]);

    $html = renderFreshArrivalsFragment([
        'newArrivals' => collect([$p2]),
        'homeFreshArrivals' => [
            'heading_solid' => 'Curated',
            'heading_stroke' => 'Picks',
            'subtitle' => 'Editor favourites updated weekly.',
            'cta_text' => 'Shop Picks',
            'cta_url' => 'https://example.com/picks',
            'bg_image_url' => 'https://example.com/custom-bg.jpg',
            'source_mode' => 'products',
            'products' => collect([$p3, $p1]),
        ],
    ]);

    expect($html)
        ->toContain('Curated')
        ->toContain('Picks')
        ->toContain('Editor favourites updated weekly.')
        ->toContain('Shop Picks')
        ->toContain('href="https://example.com/picks"')
        ->toContain('src="https://example.com/custom-bg.jpg"')
        ->toContain($p3->name)
        ->toContain($p1->name)
        ->not->toContain($p2->name);
});

it('saves single category mode and renders only that categorys products on homepage', function () {
    $admin = actingAsAdminForFreshArrivals();
    $catA = Category::create(['name' => 'Luxury Silk', 'slug' => 'luxury-silk', 'is_active' => true]);
    $catB = Category::create(['name' => 'Cotton Basics', 'slug' => 'cotton-basics', 'is_active' => true]);

    $prodA = createFreshProduct('Silk Camisole', 'silk-camisole', 'SC-1', $catA);
    $prodB = createFreshProduct('Cotton Tee', 'cotton-tee', 'CT-2', $catB);

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_fresh_arrivals_source_mode' => 'category',
        'home_fresh_arrivals_category_id' => $catA->id,
        'home_fresh_arrivals_heading_solid' => 'Silk',
        'home_fresh_arrivals_heading_stroke' => 'Edit',
    ])->assertRedirect();

    expect(Setting::getValue('home_fresh_arrivals_source_mode'))->toBe('category');
    expect((int) Setting::getValue('home_fresh_arrivals_category_id'))->toBe($catA->id);

    $controller = app(SiteController::class);
    $method = new ReflectionMethod($controller, 'resolveFreshArrivalsData');
    $method->setAccessible(true);
    $freshData = $method->invoke($controller, collect([$prodA, $prodB]), collect());

    expect($freshData['source_mode'])->toBe('category');
    expect($freshData['heading_solid'])->toBe('Silk');
    expect($freshData['heading_stroke'])->toBe('Edit');
    expect($freshData['products']->pluck('id')->all())->toBe([$prodA->id]);

    $sectionHtml = renderFreshArrivalsFragment([
        'newArrivals' => collect([$prodA, $prodB]),
        'homeFreshArrivals' => $freshData,
    ]);

    expect($sectionHtml)
        ->toContain('class="faith-sp-solid">Silk<')
        ->toContain('class="faith-sp-stroke">Edit<')
        ->toContain($prodA->name)
        ->not->toContain($prodB->name);
});
