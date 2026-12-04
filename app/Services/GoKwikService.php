<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class GoKwikService
{
    protected string $merchantId;
    protected string $appId;
    protected string $appSecret;
    protected string $webhookSecret;
    protected bool $sandbox;
    protected string $apiUrl;

    public function __construct(
        protected CartService $cartService,
        protected SmsService $smsService,
    ) {
        $this->merchantId = (string) Setting::getValue('gokwik_merchant_id', config('services.gokwik.merchant_id', 'tsb_demo_merchant'));
        $this->appId = (string) Setting::getValue('gokwik_app_id', config('services.gokwik.app_id', ''));
        $this->appSecret = (string) Setting::getValue('gokwik_app_secret', config('services.gokwik.app_secret', ''));
        $this->webhookSecret = (string) Setting::getValue('gokwik_webhook_secret', config('services.gokwik.webhook_secret', ''));
        $this->sandbox = (bool) config('services.gokwik.sandbox', true);
        $this->apiUrl = rtrim((string) config('services.gokwik.api_url', 'https://sandbox.gokwik.co/v1'), '/');
    }

    public function createCheckoutSession(array $cartSummary, ?User $user = null): array
    {
        $merchantOrderId = Order::generateOrderNumber();
        $amountPaise = (int) round(((float) ($cartSummary['total'] ?? 0)) * 100);

        $cartItems = collect($cartSummary['items'] ?? [])->map(fn ($item) => [
            'product_id' => $item->product_id,
            'variant_id' => $item->product_variant_id,
            'name' => $item->product?->name ?? 'Product',
            'sku' => $item->productVariant?->sku ?? $item->product?->sku,
            'quantity' => $item->quantity,
            'price' => (int) round($item->unitPrice() * 100),
        ])->values()->all();

        $orderPayload = [
            'merchant_id' => $this->merchantId,
            'merchant_order_id' => $merchantOrderId,
            'amount' => $amountPaise,
            'currency' => 'INR',
            'cart_items' => $cartItems,
            'customer' => $user ? [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ] : null,
        ];

        $checkoutToken = null;
        if (! $this->sandbox && $this->appId !== '' && $this->appSecret !== '') {
            $response = Http::withHeaders([
                'appid' => $this->appId,
                'appsecret' => $this->appSecret,
            ])->timeout(15)->post("{$this->apiUrl}/checkout/session", $orderPayload);

            if ($response->successful()) {
                $checkoutToken = $response->json('checkout_token');
            }
        }

        if (! $checkoutToken) {
            $checkoutToken = hash_hmac('sha256', $merchantOrderId . '|' . $amountPaise, $this->appSecret ?: config('app.key'));
        }

        return [
            'checkout_token' => $checkoutToken,
            'merchant_id' => $this->merchantId,
            'order_payload' => $orderPayload,
        ];
    }

    public function verifyWebhook(string $rawBody, string $signature): bool
    {
        if ($this->webhookSecret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $this->webhookSecret);

        return hash_equals($expected, $signature);
    }

    public function handleOrderWebhook(array $payload): Order
    {
        return DB::transaction(function () use ($payload) {
            $gokwikOrderId = (string) ($payload['gokwik_order_id'] ?? $payload['order_id'] ?? '');
            $existing = $gokwikOrderId !== ''
                ? Order::where('gokwik_order_id', $gokwikOrderId)->first()
                : null;

            $isCod = strtolower((string) ($payload['payment_method'] ?? 'prepaid')) === 'cod';
            $paymentStatus = $isCod ? 'pending' : (($payload['payment_status'] ?? 'paid') === 'paid' ? 'paid' : 'pending');

            if ($existing) {
                $existing->update([
                    'payment_status' => $paymentStatus,
                    'order_status' => $existing->order_status === 'pending' ? 'processing' : $existing->order_status,
                ]);

                return $existing->fresh();
            }

            $addr = $payload['shipping_address'] ?? [];
            $customerName = trim(($addr['firstname'] ?? $payload['customer_name'] ?? 'Guest') . ' ' . ($addr['lastname'] ?? ''));
            $customerPhone = (string) ($addr['mobile'] ?? $payload['customer_phone'] ?? '');
            $subtotal = (float) ($payload['subtotal'] ?? $payload['total_amount'] ?? 0);
            $discount = (float) ($payload['discount_amount'] ?? 0);
            $shipping = (float) ($payload['shipping_charge'] ?? 0);
            $total = (float) ($payload['total_amount'] ?? max(0, $subtotal - $discount + $shipping));

            $order = Order::create([
                'order_number' => $payload['merchant_order_id'] ?? Order::generateOrderNumber(),
                'user_id' => $payload['user_id'] ?? null,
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

            if ($customerPhone !== '') {
                $this->smsService->send(
                    $customerPhone,
                    "Thank you for shopping at The Secret Boutique! Your order {$order->order_number} is confirmed."
                );
            }

            return $order;
        });
    }
}
