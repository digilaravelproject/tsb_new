<?php

use App\Models\Admin;
use App\Models\Attribute;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('all storefront pages render cleanly with HTTP 200', function () {
    $routes = [
        '/',
        '/products',
        '/products/bras',
        '/lgbtq',
        '/categories',
        '/brands',
        '/offers',
        '/cart',
        '/wishlist',
        '/track-order',
        '/about-us',
        '/faq',
        '/contact',
    ];

    foreach ($routes as $uri) {
        $this->get($uri)->assertStatus(200);
    }

    $this->get('/category/bras/2')->assertRedirect('/products/bras');
    $this->get('/lgbtq')->assertStatus(200)->assertDontSee('contactPopup');

    $product = Product::query()->firstOrFail();
    $this->get('/product/'.$product->slug)->assertStatus(200);
});

test('admin routes require authentication and work after login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertStatus(200);

    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();

    $this->actingAs($admin, 'admin');

    $adminRoutes = [
        '/admin',
        '/admin/products',
        '/admin/categories',
        '/admin/brands',
        '/admin/attributes',
        '/admin/orders',
        '/admin/coupons',
        '/admin/offers',
        '/admin/shipping',
        '/admin/banners',
        '/admin/lgbtq',
        '/admin/pages',
        '/admin/settings',
        '/admin/logs/payments',
        '/admin/logs/sms',
    ];

    foreach ($adminRoutes as $uri) {
        $this->get($uri)->assertStatus(200);
    }
});

test('admin can sign in using mobile number and temporary OTP 123456', function () {
    $this->post('/admin/login/send-otp', ['mobile' => '9876543210'])
        ->assertSessionHas('otp_sent', true);

    $this->post('/admin/login/verify-otp', [
        'mobile' => '9876543210',
        'otp' => '000000',
    ])->assertSessionHasErrors('otp');

    $this->post('/admin/login/verify-otp', [
        'mobile' => '9876543210',
        'otp' => '123456',
    ])->assertRedirect('/admin');

    $this->assertAuthenticated('admin');
});

test('admin can manage attributes, auto-generate product variants, and duplicate products', function () {
    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $this->post('/admin/attributes', [
        'name' => 'Cup Size',
        'type' => 'text',
        'values' => 'B, C',
    ])->assertRedirect();

    $attr = Attribute::query()->where('name', 'Cup Size')->firstOrFail();
    expect($attr->attributeValues()->count())->toBe(2);

    $this->post('/admin/attributes/'.$attr->id.'/values', [
        'name' => 'D',
        'value' => 'D',
    ])->assertRedirect();
    expect($attr->attributeValues()->count())->toBe(3);

    $this->get('/admin/attributes/'.$attr->id.'/values')->assertStatus(200);
    $valD = $attr->attributeValues()->where('name', 'D')->firstOrFail();
    $this->put('/admin/attributes/values/'.$valD->id, [
        'name' => 'DD',
        'value' => 'DD',
    ])->assertRedirect();
    expect($valD->fresh()->name)->toBe('DD');

    $valIds = $attr->attributeValues()->pluck('id')->all();

    $this->post('/admin/products', [
        'name' => 'Silk Plunge Bra',
        'sku' => 'TSB-SPB',
        'product_type' => 'variable',
        'regular_price' => 2499,
        'in_stock' => 20,
        'is_published' => 1,
        'show_in_products_page' => 1,
        'attribute_value_ids' => $valIds,
    ])->assertRedirect('/admin/products');

    $product = Product::query()->where('name', 'Silk Plunge Bra')->firstOrFail();

    $this->post("/admin/products/{$product->id}/generate-variants", [
        'attribute_value_ids' => $valIds,
    ])->assertRedirect("/admin/products/{$product->id}/edit");

    expect($product->productVariants()->count())->toBe(3);

    $this->post("/admin/products/{$product->id}/duplicate")->assertRedirect();
    expect(Product::query()->where('name', 'Silk Plunge Bra (Copy)')->exists())->toBeTrue();
});

test('webhook endpoints reject invalid signatures when secrets are configured', function () {
    config()->set('services.razorpay.webhook_secret', 'rzp_test_secret');
    config()->set('services.shiprocket.webhook_token', 'sr_test_token');
    config()->set('services.gokwik.webhook_secret', 'gk_test_secret');

    $this->postJson('/webhooks/razorpay', ['event' => 'payment.captured'], [
        'X-Razorpay-Signature' => 'invalid',
    ])->assertStatus(400);

    $this->postJson('/webhooks/shiprocket', ['order_id' => '123'], [
        'X-Api-Key' => 'invalid',
    ])->assertStatus(401);

    $this->postJson('/webhooks/gokwik', ['order_id' => 'GK123'], [
        'X-GoKwik-Signature' => 'invalid',
    ])->assertStatus(401);
});
