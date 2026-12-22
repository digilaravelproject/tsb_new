<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

function createPublishedCategoryForMarquee(): Category
{
    $category = Category::create([
        'name' => 'Lingerie',
        'slug' => 'lingerie',
        'is_active' => true,
        'is_featured' => true,
    ]);

    $product = Product::create([
        'name' => 'Silk Bra',
        'slug' => 'silk-bra',
        'sku' => 'SB-001',
        'regular_price' => 1299,
        'status' => 'published',
        'is_active' => true,
        'stock' => 10,
    ]);

    $category->products()->attach($product->id);

    return $category;
}

function actingAsAdminForMarquee(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'username' => 'adminuser',
        'mobile' => '9999999999',
        'password' => 'password123',
    ]);
}

function renderMarqueeFragment(array $homeMarquee): string
{
    $template = file_get_contents(resource_path('views/templates/basic/home.blade.php'));
    $start = strpos($template, '$mqEnabled = $homeMarquee');
    $end = strpos($template, '<!-- Row 2: Category Pills');
    $snippet = "@php\n    ".substr($template, $start, $end - $start)."\n</section>\n@endif";

    return Blade::render($snippet, [
        'scCategories' => collect([createPublishedCategoryForMarquee()]),
        'homeMarquee' => $homeMarquee,
    ]);
}

it('renders default marquee texts when settings are unset', function () {
    $html = renderMarqueeFragment([
        'enabled' => filter_var(Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
        'solid' => trim((string) Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')),
        'stroke' => trim((string) Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')),
    ]);

    expect($html)
        ->toContain('faith-sc-row-text')
        ->toContain('EVERYDAY ESSENTIALS')
        ->toContain('SEASONAL EDITS');
});

it('shows home marquee tab and inputs in admin settings', function () {
    $admin = actingAsAdminForMarquee();

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('Home Marquee');
    $response->assertSee('name="home_marquee_enabled"', false);
    $response->assertSee('name="home_marquee_solid_text"', false);
    $response->assertSee('name="home_marquee_stroke_text"', false);
});

it('allows admin to update marquee texts and immediately reflects in rendered markup', function () {
    $admin = actingAsAdminForMarquee();

    $updateResponse = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_marquee_enabled' => '1',
        'home_marquee_solid_text' => 'WINTER DROPS',
        'home_marquee_stroke_text' => 'DAILY COMFORT',
    ]);

    $updateResponse->assertRedirect();
    expect(Setting::getValue('home_marquee_solid_text'))->toBe('WINTER DROPS');
    expect(Setting::getValue('home_marquee_stroke_text'))->toBe('DAILY COMFORT');
    expect(Setting::getValue('home_marquee_enabled'))->toBe('1');

    $html = renderMarqueeFragment([
        'enabled' => filter_var(Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
        'solid' => trim((string) Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')),
        'stroke' => trim((string) Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')),
    ]);

    expect($html)
        ->toContain('WINTER DROPS')
        ->toContain('DAILY COMFORT')
        ->not->toContain('EVERYDAY ESSENTIALS')
        ->not->toContain('SEASONAL EDITS');
});

it('hides the marquee text row when disabled', function () {
    $admin = actingAsAdminForMarquee();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_marquee_enabled' => '0',
        'home_marquee_solid_text' => 'WINTER DROPS',
        'home_marquee_stroke_text' => 'DAILY COMFORT',
    ])->assertRedirect();

    $html = renderMarqueeFragment([
        'enabled' => filter_var(Setting::getValue('home_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN),
        'solid' => trim((string) Setting::getValue('home_marquee_solid_text', 'EVERYDAY ESSENTIALS')),
        'stroke' => trim((string) Setting::getValue('home_marquee_stroke_text', 'SEASONAL EDITS')),
    ]);

    expect($html)->not->toContain('faith-sc-row-text');
});

it('validates max length for marquee text inputs', function () {
    $admin = actingAsAdminForMarquee();
    $tooLong = str_repeat('A', 81);

    $response = $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_marquee_enabled' => '1',
        'home_marquee_solid_text' => $tooLong,
        'home_marquee_stroke_text' => $tooLong,
    ]);

    $response->assertSessionHasErrors([
        'home_marquee_solid_text',
        'home_marquee_stroke_text',
    ]);
});
