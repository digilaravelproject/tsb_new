<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoKwikService
{
    public function __construct(
        protected CartService $cartService,
        protected SmsService $smsService,
    ) {}

    public function isMasterDisabled(): bool
    {
        return $this->boolSetting('gokwik_master_disabled', true);
    }

    public function isEnabled(): bool
    {
        if ($this->isMasterDisabled()) {
            return false;
        }

        return $this->boolSetting('gokwik_enabled', (bool) config('services.gokwik.enabled', false));
    }

    public function isKwikPassEnabled(): bool
    {
        if ($this->isMasterDisabled()) {
            return false;
        }

        return $this->boolSetting('kwikpass_enabled', (bool) config('services.gokwik.kwikpass_enabled', false));
    }

    public function environment(): string
    {
        $env = strtolower($this->stringSetting('gokwik_environment', (string) config('services.gokwik.environment', 'sandbox')));

        return $env === 'production' ? 'production' : 'sandbox';
    }

    public function isSandbox(): bool
    {
        return $this->environment() !== 'production';
    }

    public function merchantId(): string
    {
        return $this->stringSetting('gokwik_merchant_id', (string) config('services.gokwik.merchant_id', ''));
    }

    public function appId(): string
    {
        return $this->stringSetting('gokwik_app_id', (string) config('services.gokwik.app_id', ''));
    }

    public function appSecret(): string
    {
        return $this->stringSetting('gokwik_app_secret', (string) config('services.gokwik.app_secret', ''));
    }

    public function webhookSecret(): string
    {
        return $this->stringSetting('gokwik_webhook_secret', (string) config('services.gokwik.webhook_secret', ''));
    }

    public function kwikPassJwtSecret(): string
    {
        return $this->stringSetting('kwikpass_jwt_secret', (string) config('services.gokwik.kwikpass_jwt_secret', ''));
    }

    public function kwikPassJweSecret(): string
    {
        return $this->stringSetting('kwikpass_jwe_secret', (string) config('services.gokwik.kwikpass_jwe_secret', ''));
    }

    public function apiUrl(): string
    {
        $custom = $this->stringSetting('gokwik_api_url', (string) config('services.gokwik.api_url', ''));
        if ($custom !== '') {
            return rtrim($custom, '/');
        }

        return $this->isSandbox() ? 'https://sandbox.gokwik.co/v1' : 'https://api.gokwik.co/v1';
    }

    public function checkoutJsUrl(): string
    {
        $custom = $this->stringSetting('gokwik_checkout_js_url', (string) config('services.gokwik.checkout_js_url', ''));
        if ($custom !== '') {
            return $custom;
        }

        return $this->isSandbox()
            ? 'https://sandbox.gokwik.co/v1/checkout.js'
            : 'https://checkout.gokwik.co/v1/checkout.js';
    }

    public function pdpBaseUrl(): string
    {
        $custom = $this->stringSetting('kwikpass_pdp_base_url', (string) config('services.gokwik.kwikpass_pdp_base_url', ''));
        if ($custom !== '') {
            return rtrim($custom, '/');
        }

        return $this->isSandbox() ? 'https://sandbox.pdp.gokwik.co' : 'https://pdp.gokwik.co';
    }

    public function showInCartDrawer(): bool
    {
        if ($this->isMasterDisabled()) {
            return false;
        }

        return $this->isEnabled() && $this->boolSetting('gokwik_show_in_cart_drawer', true);
    }

    public function showInCartPage(): bool
    {
        if ($this->isMasterDisabled()) {
            return false;
        }

        return $this->isEnabled() && $this->boolSetting('gokwik_show_in_cart_page', true);
    }

    public function showInCheckout(): bool
    {
        if ($this->isMasterDisabled()) {
            return false;
        }

        return $this->isEnabled() && $this->boolSetting('gokwik_show_in_checkout', true);
    }

    /**
     * Public configuration exposed safely to frontend templates (no secrets).
     */
    public function frontendConfig(): array
    {
        return [
            'enabled' => $this->isEnabled(),
            'kwikpass_enabled' => $this->isKwikPassEnabled(),
            'environment' => $this->environment(),
            'merchant_id' => $this->merchantId(),
            'checkout_js_url' => $this->checkoutJsUrl(),
            'pdp_base_url' => $this->pdpBaseUrl(),
            'cod_enabled' => $this->boolSetting('gokwik_cod_enabled', true),
        ];
    }

    public function createCheckoutSession(array $cartSummary, ?User $user = null, float $shippingCharge = 0.0): array
    {
        $merchantId = $this->merchantId();
        $appId = $this->appId();
        $appSecret = $this->appSecret();
        $apiUrl = $this->apiUrl();
        $merchantOrderId = Order::generateOrderNumber();

        $subtotal = round((float) ($cartSummary['subtotal'] ?? 0), 2);
        $discount = round((float) ($cartSummary['discount'] ?? 0), 2);
        $totalInr = round(max(0, $subtotal - $discount + $shippingCharge), 2);
        $amountPaise = (int) round($totalInr * 100);

        $cartItems = collect($cartSummary['items'] ?? [])->map(fn ($item) => [
            'product_id' => $item->product_id,
            'variant_id' => $item->product_variant_id,
            'name' => $item->product?->name ?? 'Product',
            'sku' => $item->productVariant?->sku ?? $item->product?->sku,
            'image' => $item->product?->mainImage() ?? null,
            'quantity' => $item->quantity,
            'unit_price' => round($item->unitPrice(), 2),
            'price' => (int) round($item->unitPrice() * 100),
        ])->values()->all();

        $orderPayload = [
            'merchant_id' => $merchantId,
            'merchant_order_id' => $merchantOrderId,
            'amount' => $amountPaise,
            'total_amount' => $totalInr,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'shipping_charge' => round($shippingCharge, 2),
            'coupon_code' => $cartSummary['coupon_code'] ?? null,
            'currency' => 'INR',
            'cod_enabled' => $this->boolSetting('gokwik_cod_enabled', true),
            'cart_items' => $cartItems,
            'customer' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ] : null,
        ];

        $checkoutToken = null;
        $remoteSession = null;

        if ($appId !== '' && $appSecret !== '' && $merchantId !== '') {
            try {
                $response = Http::withHeaders([
                    'appid' => $appId,
                    'appsecret' => $appSecret,
                    'Content-Type' => 'application/json',
                ])->timeout(15)->post("{$apiUrl}/checkout/session", $orderPayload);

                if ($response->successful()) {
                    $checkoutToken = $response->json('checkout_token') ?? $response->json('data.checkout_token');
                    $remoteSession = $response->json();
                }
            } catch (\Throwable $e) {
                Log::warning('GoKwik remote session call failed, falling back to signed session token', [
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (! $checkoutToken) {
            $checkoutToken = hash_hmac('sha256', $merchantOrderId.'|'.$amountPaise, $appSecret ?: config('app.key'));
        }

        Cache::put("gokwik_cart_session_{$checkoutToken}", [
            'items' => $cartItems,
            'checkout_url' => route('checkout.index'),
            'merchant_order_id' => $merchantOrderId,
            'user_id' => $user?->id,
            'is_checkout_initiated' => true,
            'checkout_initiated_at' => now()->toIso8601String(),
        ], now()->addHours(2));

        return [
            'checkout_token' => $checkoutToken,
            'merchant_id' => $merchantId,
            'environment' => $this->environment(),
            'checkout_js_url' => $this->checkoutJsUrl(),
            'order_payload' => $orderPayload,
            'remote' => $remoteSession !== null,
        ];
    }

    /**
     * Verifies both legacy X-GoKwik-Signature (SHA-256 of raw body) and V3 payload data.hmac (SHA-512).
     */
    public function verifyWebhook(string $rawBody, string $signature, ?array $payload = null): bool
    {
        $secret = $this->webhookSecret() ?: $this->appSecret();
        if ($secret === '') {
            return false;
        }

        if ($signature !== '') {
            $expectedSha256 = hash_hmac('sha256', $rawBody, $secret);
            if (hash_equals($expectedSha256, $signature)) {
                return true;
            }
        }

        if (is_array($payload) && ! empty($payload['data']['hmac'])) {
            return $this->verifyWebhookV3Hmac($payload, $secret);
        }

        return false;
    }

    public function verifyWebhookV3Hmac(array $payload, string $secret): bool
    {
        $data = $payload['data'] ?? [];
        $provided = strtolower((string) ($data['hmac'] ?? ''));
        $entity = strtolower((string) ($payload['entity'] ?? 'transaction'));
        $merchantRef = (string) ($data['merchantReferenceId'] ?? '');
        $paymentId = (string) ($data['paymentId'] ?? '');
        $amount = (string) ($data['amount'] ?? '');
        $currency = (string) ($data['currency'] ?? 'INR');

        if ($provided === '' || $merchantRef === '' || $paymentId === '') {
            return false;
        }

        $stringToSign = $entity === 'refund'
            ? "{$merchantRef}|{$paymentId}|{$amount}"
            : "{$merchantRef}|{$paymentId}|{$amount}|{$currency}";

        $expectedHmac = strtolower(hash_hmac('sha512', $stringToSign, $secret));
        $expectedRawSha512 = strtolower(hash('sha512', $stringToSign.'|'.$secret));

        return hash_equals($expectedHmac, $provided) || hash_equals($expectedRawSha512, $provided);
    }

    public function handleOrderWebhook(array $payload): Order
    {
        $order = DB::transaction(function () use ($payload) {
            // Support GoKwik Payment Webhooks V3 ({ entity, event, data }) and direct order payloads.
            if (isset($payload['entity'], $payload['event'], $payload['data']) && is_array($payload['data'])) {
                return $this->handleV3Webhook($payload);
            }

            $gokwikOrderId = (string) ($payload['gokwik_order_id'] ?? $payload['order_id'] ?? '');
            $existing = $this->findExistingOrder($gokwikOrderId, $payload['merchant_order_id'] ?? null);

            $isCod = strtolower((string) ($payload['payment_method'] ?? 'prepaid')) === 'cod';
            $paymentStatus = $isCod
                ? 'pending'
                : (in_array(strtolower((string) ($payload['payment_status'] ?? 'paid')), ['paid', 'success', 'captured'], true) ? 'paid' : 'pending');

            if ($existing) {
                $existing->update([
                    'payment_status' => $paymentStatus,
                    'order_status' => $existing->order_status === 'pending' ? 'processing' : $existing->order_status,
                    'gokwik_order_id' => $existing->gokwik_order_id ?: ($gokwikOrderId ?: null),
                ]);

                PaymentLog::create([
                    'order_id' => $existing->id,
                    'gateway' => 'gokwik',
                    'gateway_order_id' => $gokwikOrderId ?: $existing->order_number,
                    'gateway_payment_id' => $payload['payment_id'] ?? null,
                    'amount' => $existing->total_amount,
                    'currency' => 'INR',
                    'status' => $paymentStatus,
                    'payload' => $payload,
                ]);

                return $existing->fresh(['items']);
            }

            $addr = $payload['shipping_address'] ?? [];
            $customerName = trim(($addr['firstname'] ?? $payload['customer_name'] ?? 'Guest').' '.($addr['lastname'] ?? ''));
            $customerPhone = (string) ($addr['mobile'] ?? $payload['customer_phone'] ?? '');
            $subtotal = (float) ($payload['subtotal'] ?? $payload['total_amount'] ?? 0);
            $discount = (float) ($payload['discount_amount'] ?? 0);
            $shipping = (float) ($payload['shipping_charge'] ?? 0);
            $total = (float) ($payload['total_amount'] ?? max(0, $subtotal - $discount + $shipping));

            $order = Order::create([
                'order_number' => $payload['merchant_order_id'] ?? Order::generateOrderNumber(),
                'user_id' => $payload['user_id'] ?? $this->matchUserIdByPhone($customerPhone),
                'session_id' => $payload['session_id'] ?? null,
                'customer_name' => $customerName,
                'customer_email' => $addr['email'] ?? $payload['customer_email'] ?? null,
                'customer_phone' => $customerPhone,
                'shipping_address' => $addr,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_charge' => $shipping,
                'total_amount' => $total,
                'coupon_code' => $payload['coupon_code'] ?? null,
                'payment_method' => 'gokwik',
                'payment_status' => $paymentStatus,
                'is_cod' => $isCod,
                'order_status' => 'processing',
                'gokwik_order_id' => $gokwikOrderId ?: null,
            ]);

            foreach ($payload['items'] ?? [] as $item) {
                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $unitPrice = (float) ($item['unit_price'] ?? 0);
                $product = ! empty($item['product_id']) ? Product::find($item['product_id']) : null;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product?->id,
                    'product_variant_id' => $item['product_variant_id'] ?? null,
                    'product_name' => $item['product_name'] ?? $product?->name ?? 'Item',
                    'sku' => $item['sku'] ?? $product?->sku,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => round($unitPrice * $qty, 2),
                ]);
            }

            PaymentLog::create([
                'order_id' => $order->id,
                'gateway' => 'gokwik',
                'gateway_order_id' => $gokwikOrderId ?: $order->order_number,
                'gateway_payment_id' => $payload['payment_id'] ?? null,
                'amount' => $order->total_amount,
                'currency' => 'INR',
                'status' => $paymentStatus,
                'payload' => $payload,
            ]);

            if (! empty($order->coupon_code)) {
                Coupon::where('code', $order->coupon_code)->increment('used_count');
            }

            return $order->fresh(['items']);
        });

        $this->runPostOrderAutomations($order);

        return $order;
    }

    protected function handleV3Webhook(array $payload): Order
    {
        $event = strtolower((string) ($payload['event'] ?? ''));
        $data = $payload['data'] ?? [];
        $merchantRef = (string) ($data['merchantReferenceId'] ?? '');
        $paymentId = (string) ($data['paymentId'] ?? '');
        $amount = (float) ($data['amount'] ?? 0);

        $order = $this->findExistingOrder($merchantRef, $data['udf1'] ?? null);

        if (! $order) {
            $order = Order::create([
                'order_number' => $merchantRef ?: Order::generateOrderNumber(),
                'customer_name' => 'GoKwik Customer',
                'customer_phone' => (string) ($data['customerReferenceId'] ?? ''),
                'shipping_address' => ['country' => 'India'],
                'subtotal' => $amount,
                'discount_amount' => 0,
                'shipping_charge' => 0,
                'total_amount' => $amount,
                'payment_method' => 'gokwik',
                'payment_status' => 'pending',
                'is_cod' => false,
                'order_status' => 'pending',
                'gokwik_order_id' => $merchantRef ?: $paymentId,
            ]);
        }

        $logStatus = match ($event) {
            'transaction.successful' => 'paid',
            'transaction.failure' => 'failed',
            'transaction.auto_refund', 'refund.successful' => 'refunded',
            default => $event,
        };

        if ($event === 'transaction.successful') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                'gokwik_order_id' => $order->gokwik_order_id ?: $merchantRef,
            ]);
        } elseif ($event === 'transaction.failure') {
            $order->update([
                'payment_status' => $order->payment_status === 'paid' ? 'paid' : 'failed',
            ]);
        } elseif (in_array($event, ['transaction.auto_refund', 'refund.successful'], true)) {
            $order->update([
                'payment_status' => 'refunded',
                'order_status' => 'cancelled',
            ]);
        }

        PaymentLog::create([
            'order_id' => $order->id,
            'gateway' => 'gokwik',
            'gateway_order_id' => $merchantRef ?: $order->order_number,
            'gateway_payment_id' => $paymentId ?: null,
            'amount' => $amount > 0 ? $amount : $order->total_amount,
            'currency' => (string) ($data['currency'] ?? 'INR'),
            'status' => $logStatus,
            'payload' => $payload,
        ]);

        return $order->fresh(['items']);
    }

    protected function runPostOrderAutomations(Order $order): void
    {
        if (! in_array($order->payment_status, ['paid', 'pending'], true) || $order->order_status === 'cancelled') {
            return;
        }

        if ($this->boolSetting('gokwik_send_sms', true) && ! empty($order->customer_phone)) {
            try {
                $this->smsService->sendTemplate(
                    $order->customer_phone,
                    'order_placed',
                    [$order->customer_name ?? 'Customer', $order->order_number],
                    "Thank you for shopping at The Secret Boutique! Your order {$order->order_number} is confirmed."
                );
            } catch (\Throwable $e) {
                Log::warning('GoKwik order SMS failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }

        if (
            $this->boolSetting('gokwik_auto_shiprocket', false)
            && empty($order->courier_order_id)
            && ($order->payment_status === 'paid' || $order->is_cod)
        ) {
            try {
                app(ShiprocketService::class)->createOrder($order);
            } catch (\Throwable $e) {
                Log::warning('GoKwik auto-Shiprocket push failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Verify incoming Authorization: Bearer <jwt> (HS256) signed with KwikPass JWT secret.
     */
    public function verifyKwikPassJwt(string $bearerHeader): array|false
    {
        $secret = $this->kwikPassJwtSecret();
        if ($secret === '') {
            return false;
        }

        $token = trim(preg_replace('/^Bearer\s+/i', '', $bearerHeader));
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        [$headerB64, $payloadB64, $sigB64] = $parts;
        $header = json_decode($this->base64UrlDecode($headerB64), true);
        if (! is_array($header) || strtoupper((string) ($header['alg'] ?? '')) !== 'HS256') {
            return false;
        }

        $expectedSig = $this->base64UrlEncode(hash_hmac('sha256', "{$headerB64}.{$payloadB64}", $secret, true));
        if (! hash_equals($expectedSig, $sigB64)) {
            return false;
        }

        $claims = json_decode($this->base64UrlDecode($payloadB64), true);
        if (! is_array($claims)) {
            return false;
        }

        if (isset($claims['exp']) && is_numeric($claims['exp']) && (int) $claims['exp'] < time()) {
            return false;
        }

        return $claims;
    }

    public function issueMerchantAuthToken(User $user): string
    {
        $payload = base64_encode(json_encode([
            'uid' => $user->id,
            'phone' => $user->phone,
            'exp' => now()->addMinutes(15)->timestamp,
        ]));
        $sig = hash_hmac('sha256', $payload, config('app.key'));

        return $payload.'.'.$sig;
    }

    public function verifyMerchantAuthToken(string $token): ?User
    {
        $parts = explode('.', $token, 2);
        if (count($parts) !== 2) {
            return null;
        }

        [$payload, $sig] = $parts;
        if (! hash_equals(hash_hmac('sha256', $payload, config('app.key')), $sig)) {
            return null;
        }

        $data = json_decode((string) base64_decode($payload, true), true);
        if (! is_array($data) || empty($data['uid']) || ((int) ($data['exp'] ?? 0)) < time()) {
            return null;
        }

        return User::find($data['uid']);
    }

    /**
     * Admin Settings diagnostic check for GoKwik & KwikPass credentials and endpoints.
     */
    public function testConnection(): array
    {
        $checks = [];
        $mid = $this->merchantId();
        $appId = $this->appId();
        $appSecret = $this->appSecret();
        $webhookSecret = $this->webhookSecret();
        $jwtSecret = $this->kwikPassJwtSecret();

        $checks[] = [
            'name' => 'Environment & Base URLs',
            'ok' => true,
            'detail' => strtoupper($this->environment())." · API: {$this->apiUrl()} · PDP: {$this->pdpBaseUrl()}",
        ];
        $checks[] = [
            'name' => 'Merchant ID (mid)',
            'ok' => $mid !== '',
            'detail' => $mid !== '' ? "Configured ({$mid})" : 'Missing — copy mid from GoKwik Setup Hub / Dashboard',
        ];
        $checks[] = [
            'name' => 'App ID & App Secret',
            'ok' => $appId !== '' && $appSecret !== '',
            'detail' => ($appId !== '' && $appSecret !== '') ? 'Both configured' : 'Missing App ID or App Secret',
        ];
        $checks[] = [
            'name' => 'Webhook Secret (V3 HMAC)',
            'ok' => $webhookSecret !== '',
            'detail' => $webhookSecret !== '' ? 'Configured (SHA-512 HMAC ready)' : 'Not set — V3 webhook signature check will reject events',
        ];
        $checks[] = [
            'name' => 'KwikPass JWT Secret',
            'ok' => ! $this->isKwikPassEnabled() || $jwtSecret !== '',
            'detail' => $jwtSecret !== ''
                ? 'Configured (/api/gokwik/user/login & /create secured)'
                : ($this->isKwikPassEnabled() ? 'KwikPass is enabled but JWT Secret is missing' : 'Optional (KwikPass login is currently OFF)'),
        ];

        $remoteOk = null;
        $remoteDetail = 'Skipped (enter Merchant ID, App ID, App Secret first)';

        if ($mid !== '' && $appId !== '' && $appSecret !== '') {
            $start = microtime(true);
            try {
                $resp = Http::withHeaders([
                    'appid' => $appId,
                    'appsecret' => $appSecret,
                    'Accept' => 'application/json',
                ])->timeout(8)->get($this->pdpBaseUrl().'/kwikpass/non-shopify-core-functions.min.js');
                $ms = (int) round((microtime(true) - $start) * 1000);
                $remoteOk = $resp->successful();
                $remoteDetail = $remoteOk
                    ? "KwikPass/GoKwik host reachable ({$resp->status()} in {$ms}ms)"
                    : "Host returned HTTP {$resp->status()} ({$ms}ms)";
            } catch (\Throwable $e) {
                $remoteOk = false;
                $remoteDetail = 'Connection error: '.$e->getMessage();
            }
        }

        $checks[] = [
            'name' => 'Live GoKwik Host Reachability',
            'ok' => $remoteOk ?? false,
            'detail' => $remoteDetail,
        ];

        $allOk = collect($checks)->every(fn ($c) => $c['ok'] === true);

        return [
            'ok' => $allOk,
            'environment' => $this->environment(),
            'checks' => $checks,
        ];
    }

    public function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);

        return strlen($digits) >= 10 ? substr($digits, -10) : $digits;
    }

    protected function findExistingOrder(?string $gokwikOrderId, ?string $merchantOrderId): ?Order
    {
        if ($gokwikOrderId) {
            $byGokwik = Order::where('gokwik_order_id', $gokwikOrderId)
                ->orWhere('order_number', $gokwikOrderId)
                ->first();
            if ($byGokwik) {
                return $byGokwik;
            }
        }

        if ($merchantOrderId) {
            return Order::where('order_number', $merchantOrderId)->first();
        }

        return null;
    }

    protected function matchUserIdByPhone(string $phone): ?int
    {
        $normalized = $this->normalizePhone($phone);
        if ($normalized === '') {
            return null;
        }

        return User::where('phone', $normalized)->orWhere('phone', $phone)->value('id');
    }

    protected function stringSetting(string $key, string $default = ''): string
    {
        $val = Setting::getValue($key);
        if ($val === null || trim((string) $val) === '') {
            return $default;
        }

        return trim((string) $val);
    }

    protected function boolSetting(string $key, bool $default = false): bool
    {
        $val = Setting::getValue($key);
        if ($val === null || $val === '') {
            return $default;
        }

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }

    protected function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}
