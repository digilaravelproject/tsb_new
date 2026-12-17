<?php

use App\Models\Admin;
use App\Models\Order;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

function makeHs256Jwt(array $claims, string $secret): string
{
    $b64 = fn (string $data) => rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    $header = $b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $payload = $b64(json_encode($claims));
    $sig = $b64(hash_hmac('sha256', "{$header}.{$payload}", $secret, true));

    return "{$header}.{$payload}.{$sig}";
}

function addTestProductToCart($test, array $cookies = []): array
{
    $variant = ProductVariant::where('is_published', true)->where('in_stock', '>', 0)->whereHas('product', fn ($q) => $q->published())->first();
    $uri = $variant ? "/add-to-cart/{$variant->product_id}" : '/add-to-cart/'.Product::published()->where('in_stock', '>', 0)->firstOrFail()->id;
    $payload = $variant ? ['product_variant_id' => $variant->id, 'quantity' => 1] : ['quantity' => 1];

    $resp = $test->withUnencryptedCookies($cookies)->postJson($uri, $payload)->assertOk();
    $cookieName = config('session.cookie');
    $rawCookie = collect($resp->headers->getCookies())->first(fn ($c) => $c->getName() === $cookieName);

    return $rawCookie ? [$cookieName => $rawCookie->getValue()] : $cookies;
}

test('admin can save dynamic GoKwik and KwikPass settings and run connection diagnostics', function () {
    Http::fake([
        'https://sandbox.pdp.gokwik.co/*' => Http::response('// ok', 200),
    ]);

    $admin = Admin::query()->where('email', 'admin@thesecretboutique.in')->firstOrFail();
    $this->actingAs($admin, 'admin');

    $this->post('/admin/settings', [
        'gokwik_enabled' => '1',
        'kwikpass_enabled' => '1',
        'gokwik_environment' => 'sandbox',
        'gokwik_merchant_id' => 'mid_sandbox_999',
        'gokwik_app_id' => 'app_sandbox_111',
        'gokwik_app_secret' => 'sec_sandbox_222',
        'gokwik_webhook_secret' => 'whsec_sandbox_333',
        'kwikpass_jwt_secret' => 'jwt_secret_444',
        'gokwik_show_in_cart_drawer' => '1',
        'gokwik_show_in_cart_page' => '1',
        'gokwik_show_in_checkout' => '1',
        'gokwik_auto_shiprocket' => '1',
        'gokwik_send_sms' => '1',
    ])->assertRedirect();

    expect(Setting::getValue('gokwik_merchant_id'))->toBe('mid_sandbox_999');
    expect(Setting::getValue('kwikpass_jwt_secret'))->toBe('jwt_secret_444');
    expect(Setting::getValue('gokwik_auto_shiprocket'))->toBe('1');

    $this->postJson('/admin/settings/gokwik/test')
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('environment', 'sandbox');
});

test('kwikpass custom web user login, create, and session bridge respect JWT auth and merge cart', function () {
    $jwtSecret = 'kp_test_jwt_secret_key';
    Setting::setValue('kwikpass_enabled', '1', 'gokwik');
    Setting::setValue('kwikpass_jwt_secret', $jwtSecret, 'gokwik');
    Setting::setValue('gokwik_merchant_id', 'mid_test_1', 'gokwik');

    // Invalid JWT must return 401
    $this->postJson('/api/gokwik/user/login', ['phone' => '919811223344'])
        ->assertStatus(401);

    $jwt = makeHs256Jwt(['sub' => 'kwikpass', 'exp' => time() + 300], $jwtSecret);

    // Unknown phone must return HTTP 200 with isSuccess: false per GoKwik contract
    $this->withHeader('Authorization', "Bearer {$jwt}")
        ->postJson('/api/gokwik/user/login', ['phone' => '919811223344'])
        ->assertOk()
        ->assertJson(['isSuccess' => false]);

    // /user/create registers customer and returns merchantAuthToken
    $createResp = $this->withHeader('Authorization', "Bearer {$jwt}")
        ->postJson('/api/gokwik/user/create', [
            'phone' => '919811223344',
            'email' => 'anya@example.com',
            'name' => 'Anya Sharma',
        ])
        ->assertOk()
        ->assertJsonPath('isSuccess', true)
        ->assertJsonPath('data.email', 'anya@example.com');

    $token = $createResp->json('data.merchantAuthToken');
    expect($token)->not->toBeEmpty();

    // Subsequent /user/login succeeds
    $this->withHeader('Authorization', "Bearer {$jwt}")
        ->postJson('/api/gokwik/user/login', ['phone' => '9811223344'])
        ->assertOk()
        ->assertJsonPath('isSuccess', true);

    // Add item as guest, then bridge login via /gokwik/session-login (carrying browser session cookie)
    $cookies = addTestProductToCart($this);

    $this->withCredentials()
        ->withUnencryptedCookies($cookies)
        ->postJson('/gokwik/session-login', ['merchantAuthToken' => $token])
        ->assertOk()
        ->assertJsonPath('status', true)
        ->assertJsonPath('user.phone', '9811223344');

    $user = User::where('phone', '9811223344')->firstOrFail();
    expect(auth()->id())->toBe($user->id);
    expect($user->carts()->count())->toBe(1);
});

test('gokwik checkout session, cart details endpoint, and V3 payment webhook with Shiprocket + SMS work end-to-end', function () {
    Setting::setValue('gokwik_enabled', '1', 'gokwik');
    Setting::setValue('gokwik_merchant_id', 'mid_tsb_live', 'gokwik');
    Setting::setValue('gokwik_app_id', 'appid_test', 'gokwik');
    Setting::setValue('gokwik_app_secret', 'appsec_test', 'gokwik');
    Setting::setValue('gokwik_webhook_secret', 'whsec_test_512', 'gokwik');
    Setting::setValue('gokwik_auto_shiprocket', '1', 'gokwik');
    Setting::setValue('gokwik_send_sms', '1', 'gokwik');
    Setting::setValue('sms_driver', 'log', 'sms');
    Setting::setValue('shiprocket_email', 'ship@example.com', 'shiprocket');
    Setting::setValue('shiprocket_password', 'secret', 'shiprocket');

    Http::fake([
        'https://sandbox.gokwik.co/v1/checkout/session' => Http::response(['checkout_token' => 'gk_tok_abc123'], 200),
        'https://apiv2.shiprocket.in/v1/external/auth/login' => Http::response(['token' => 'sr_token_xyz'], 200),
        'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc' => Http::response([
            'order_id' => 778899,
            'shipment_id' => 665544,
            'awb_code' => 'AWB123456',
        ], 200),
    ]);

    // Storefront cart page displays dynamic GoKwik button (and guest checkout modal renders cleanly)
    Setting::setValue('guest_checkout', '1', 'general');
    $cookies = addTestProductToCart($this);
    $this->withUnencryptedCookies($cookies)->get('/')->assertOk();
    $this->withUnencryptedCookies($cookies)->get('/cart')->assertOk()->assertSee('Express Checkout via GoKwik');

    // Create GoKwik session & fetch cart details for KwikChat
    $sessResp = $this->withCredentials()->withUnencryptedCookies($cookies)->postJson('/gokwik/session')->assertOk();
    $sessResp->assertJsonPath('status', true)
        ->assertJsonPath('data.checkout_token', 'gk_tok_abc123')
        ->assertJsonPath('data.merchant_id', 'mid_tsb_live');

    $merchantOrderId = $sessResp->json('data.order_payload.merchant_order_id');
    $amountInr = (float) $sessResp->json('data.order_payload.total_amount');

    $this->getJson('/api/gokwik/cart/gk_tok_abc123')
        ->assertOk()
        ->assertJsonPath('is_checkout_initiated', true);

    // Pre-create order or complete via GoKwik verify-payment then fire V3 webhook
    $verifyResp = $this->withCredentials()->withUnencryptedCookies($cookies)->postJson('/gokwik/verify-payment', [
        'merchant_order_id' => $merchantOrderId,
        'gokwik_order_id' => 'KWIK_'.$merchantOrderId,
        'payment_id' => 'PAY_GK_001',
        'payment_method' => 'gokwik',
        'status' => 'success',
        'shipping_address' => [
            'firstname' => 'Riya',
            'lastname' => 'Kapoor',
            'mobile' => '9822334455',
            'address' => '21 Marine Drive',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'zip' => '400001',
        ],
    ])->assertOk()->assertJsonPath('status', true);

    $order = Order::where('order_number', $merchantOrderId)->firstOrFail();
    expect($order->payment_status)->toBe('paid');
    expect($order->courier_order_id)->toBe('778899');
    expect($order->tracking_number)->toBe('AWB123456');
    expect(SmsLog::where('phone', '9822334455')->count())->toBeGreaterThan(0);

    // Invalid V3 webhook HMAC must be rejected with 401
    $this->postJson('/webhooks/gokwik', [
        'entity' => 'transaction',
        'event' => 'transaction.successful',
        'data' => [
            'merchantReferenceId' => 'KWIK_'.$merchantOrderId,
            'paymentId' => 'PAY_GK_001',
            'amount' => $amountInr,
            'currency' => 'INR',
            'hmac' => 'tampered_hmac',
        ],
    ])->assertStatus(401);

    // Valid V3 webhook SHA-512 HMAC succeeds
    $gokwikRef = 'KWIK_'.$merchantOrderId;
    $payId = 'PAY_GK_001';
    $validHmac = hash_hmac('sha512', "{$gokwikRef}|{$payId}|{$amountInr}|INR", 'whsec_test_512');

    $this->postJson('/webhooks/gokwik', [
        'entity' => 'transaction',
        'event' => 'transaction.successful',
        'data' => [
            'merchantReferenceId' => $gokwikRef,
            'paymentId' => $payId,
            'amount' => $amountInr,
            'currency' => 'INR',
            'hmac' => $validHmac,
        ],
    ])->assertOk()->assertJsonPath('order_number', $merchantOrderId);

    expect(PaymentLog::where('gateway', 'gokwik')->where('order_id', $order->id)->count())->toBe(2);

    // Turning GoKwik OFF hides buttons and blocks session creation
    Setting::setValue('gokwik_enabled', '0', 'gokwik');
    $this->withCredentials()->withUnencryptedCookies($cookies)->postJson('/gokwik/session')->assertStatus(403);
    $cookies2 = addTestProductToCart($this, $cookies);
    $this->withUnencryptedCookies($cookies2)->get('/cart')->assertOk()->assertDontSee('Express Checkout via GoKwik');
});
