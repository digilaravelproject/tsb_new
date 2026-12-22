<?php

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

function actingAsAdminForTrustMarquee(): Admin
{
    return Admin::create([
        'name' => 'Admin User',
        'email' => 'trust-admin@example.com',
        'username' => 'trustadmin',
        'mobile' => '7777777777',
        'password' => 'password123',
    ]);
}

function renderTrustMarqueeFragment(array $homeTrustMarquee): string
{
    $template = file_get_contents(resource_path('views/templates/basic/home.blade.php'));
    $start = strpos($template, '$tmEnabled = $homeTrustMarquee');
    $end = strpos($template, '<!-- ==========================================================================', $start);
    $snippet = "@php\n    ".substr($template, $start, $end - $start);

    return Blade::render($snippet, [
        'homeTrustMarquee' => $homeTrustMarquee,
    ]);
}

it('shows trust highlights marquee inputs in admin settings', function () {
    $admin = actingAsAdminForTrustMarquee();

    $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.index'));

    $response->assertSuccessful();
    $response->assertSee('Trust Highlights Marquee Strip');
    $response->assertSee('name="home_trust_marquee_present"', false);
    $response->assertSee('name="home_trust_marquee_enabled"', false);
    $response->assertSee('ONLINE SUPPORT');
    $response->assertSee('FLEXIBLE PAYMENT');
});

it('saves custom trust marquee items with italic toggles and renders them', function () {
    $admin = actingAsAdminForTrustMarquee();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_trust_marquee_enabled' => '1',
        'home_trust_marquee_present' => '1',
        'home_trust_marquee_items_list' => [
            ['text' => 'DISCREET DELIVERY', 'italic' => '0'],
            ['text' => 'SECURE CHECKOUT', 'italic' => '1'],
            ['text' => '   ', 'italic' => '0'],
        ],
    ])->assertRedirect();

    $saved = json_decode((string) Setting::getValue('home_trust_marquee_items'), true);
    expect($saved)->toBe([
        ['text' => 'DISCREET DELIVERY', 'italic' => false],
        ['text' => 'SECURE CHECKOUT', 'italic' => true],
    ]);

    $html = renderTrustMarqueeFragment([
        'enabled' => true,
        'items' => $saved,
    ]);

    expect($html)
        ->toContain('DISCREET DELIVERY')
        ->toContain('is-italic')
        ->toContain('SECURE CHECKOUT')
        ->not->toContain('ONLINE SUPPORT');
});

it('hides trust marquee strip when disabled or cleared', function () {
    $admin = actingAsAdminForTrustMarquee();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_trust_marquee_enabled' => '0',
        'home_trust_marquee_present' => '1',
    ])->assertRedirect();

    expect(Setting::getValue('home_trust_marquee_enabled'))->toBe('0');
    expect(Setting::getValue('home_trust_marquee_items'))->toBe('[]');

    $html = renderTrustMarqueeFragment([
        'enabled' => false,
        'items' => [['text' => 'TEST', 'italic' => false]],
    ]);

    expect($html)->not->toContain('z-marquee-bar');
});

it('validates max length for trust marquee items', function () {
    $admin = actingAsAdminForTrustMarquee();

    $this->actingAs($admin, 'admin')->post(route('admin.settings.update'), [
        'home_trust_marquee_present' => '1',
        'home_trust_marquee_items_list' => [
            ['text' => str_repeat('Z', 61), 'italic' => '0'],
        ],
    ])->assertSessionHasErrors(['home_trust_marquee_items_list.0.text']);
});
