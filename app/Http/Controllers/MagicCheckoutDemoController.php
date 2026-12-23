<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MagicCheckoutDemoController extends Controller
{
    /**
     * @return array{key_id: string, key_secret: string, webhook_secret: string}
     */
    protected function credentials(): array
    {
        return [
            'key_id' => (string) Setting::getValue('razorpay_key_id', config('services.razorpay.key_id', '')),
            'key_secret' => (string) Setting::getValue('razorpay_key_secret', config('services.razorpay.key_secret', '')),
            'webhook_secret' => (string) Setting::getValue('razorpay_webhook_secret', config('services.razorpay.webhook_secret', '')),
        ];
    }

    public function index(): View
    {
        $creds = $this->credentials();
        $isConfigured = $creds['key_id'] !== '' && $creds['key_secret'] !== '';
        $isTestMode = str_starts_with($creds['key_id'], 'rzp_test_');

        return view('templates.basic.magic_checkout_demo', [
            'isConfigured' => $isConfigured,
            'isTestMode' => $isTestMode,
            'keyIdMasked' => $isConfigured
                ? substr($creds['key_id'], 0, 12).'...'
                : 'Not Configured',
            'urls' => [
                'shipping_info' => url('/api/magic-demo/shipping-info'),
                'get_promotions' => url('/api/magic-demo/promotions'),
                'apply_promotions' => url('/api/magic-demo/promotions/apply'),
                'abandoned_webhook' => url('/api/magic-demo/abandoned'),
            ],
        ]);
    }

    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_name' => ['nullable', 'string', 'max:120'],
            'amount_inr' => ['required', 'numeric', 'min:1', 'max:50000'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
        ]);

        $creds = $this->credentials();
        if ($creds['key_id'] === '' || $creds['key_secret'] === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Razorpay Key ID / Key Secret is not configured in Settings or .env.',
            ], 422);
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $unitPricePaise = (int) round((float) $validated['amount_inr'] * 100);
        $totalPaise = $unitPricePaise * $quantity;
        $itemName = trim((string) ($validated['item_name'] ?? 'Magic Checkout Demo Product'));
        $receipt = 'MAGIC_DEMO_'.strtoupper(Str::random(8));

        $payload = [
            'amount' => $totalPaise,
            'currency' => 'INR',
            'receipt' => $receipt,
            'payment_capture' => 1,
            'line_items_total' => $totalPaise,
            'line_items' => [
                [
                    'sku' => 'DEMO-SKU-001',
                    'variant_id' => 'demo_var_1',
                    'price' => $unitPricePaise,
                    'offer_price' => $unitPricePaise,
                    'tax_amount' => 0,
                    'quantity' => $quantity,
                    'name' => $itemName,
                    'description' => 'Isolated Magic Checkout Demo Item',
                ],
            ],
            'notes' => [
                'source' => 'magic_checkout_demo',
                'receipt' => $receipt,
            ],
        ];

        $response = Http::withBasicAuth($creds['key_id'], $creds['key_secret'])
            ->timeout(15)
            ->post('https://api.razorpay.com/v1/orders', $payload);

        if (! $response->successful()) {
            return response()->json([
                'ok' => false,
                'message' => 'Razorpay order creation failed.',
                'status' => $response->status(),
                'error' => $response->json('error.description') ?? $response->body(),
            ], 422);
        }

        $order = $response->json();

        return response()->json([
            'ok' => true,
            'key_id' => $creds['key_id'],
            'order_id' => $order['id'] ?? null,
            'amount' => $order['amount'] ?? $totalPaise,
            'currency' => $order['currency'] ?? 'INR',
            'receipt' => $receipt,
            'prefill' => [
                'contact' => $validated['phone'] ?? '',
                'email' => $validated['email'] ?? '',
            ],
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        $creds = $this->credentials();
        if ($creds['key_secret'] === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Razorpay Key Secret is missing.',
            ], 422);
        }

        $expectedSignature = hash_hmac(
            'sha256',
            $validated['razorpay_order_id'].'|'.$validated['razorpay_payment_id'],
            $creds['key_secret']
        );

        $verified = hash_equals($expectedSignature, $validated['razorpay_signature']);

        $orderDetails = null;
        if ($verified && $creds['key_id'] !== '') {
            $res = Http::withBasicAuth($creds['key_id'], $creds['key_secret'])
                ->timeout(15)
                ->get('https://api.razorpay.com/v1/orders/'.$validated['razorpay_order_id']);

            if ($res->successful()) {
                $data = $res->json();
                $orderDetails = [
                    'id' => $data['id'] ?? null,
                    'status' => $data['status'] ?? null,
                    'amount' => $data['amount'] ?? null,
                    'customer_details' => $data['customer_details'] ?? null,
                ];
            }
        }

        return response()->json([
            'ok' => $verified,
            'signature_verified' => $verified,
            'razorpay_order_id' => $validated['razorpay_order_id'],
            'razorpay_payment_id' => $validated['razorpay_payment_id'],
            'order_details' => $orderDetails,
        ], $verified ? 200 : 400);
    }

    public function shippingInfo(Request $request): JsonResponse
    {
        $addresses = $request->input('addresses', []);
        $shippingInfo = [];

        foreach ($addresses as $address) {
            $zipcode = (string) ($address['zipcode'] ?? '');
            $isDeliverable = strlen(preg_replace('/\D/', '', $zipcode) ?? '') === 6;

            $shippingInfo[] = [
                'id' => $address['id'] ?? '',
                'zipcode' => $zipcode,
                'country' => $address['country'] ?? 'IN',
                'shipping_methods' => [
                    [
                        'id' => 'demo_standard',
                        'name' => 'Standard Delivery (Demo)',
                        'description' => $isDeliverable ? 'Delivers in 3-5 business days' : 'Invalid pincode',
                        'serviceable' => $isDeliverable,
                        'shipping_fee' => 0,
                        'cod' => $isDeliverable,
                        'cod_fee' => 0,
                    ],
                ],
            ];
        }

        return response()->json([
            'addresses' => $shippingInfo,
        ]);
    }

    public function getPromotions(Request $request): JsonResponse
    {
        return response()->json([
            'promotions' => [
                [
                    'code' => 'DEMO50',
                    'summary' => 'Flat ₹50 Off (Demo Coupon)',
                    'description' => 'Sample promotion returned by your Laravel demo endpoint.',
                ],
            ],
        ]);
    }

    public function applyPromotions(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code', '')));
        $amountPaise = (int) $request->input('amount', 0);

        if ($code !== 'DEMO50') {
            return response()->json([
                'failure_code' => 'INVALID_COUPON',
                'failure_reason' => 'Only DEMO50 is enabled for this demo.',
            ], 400);
        }

        $discountPaise = min(5000, max(0, $amountPaise));

        return response()->json([
            'promotion' => [
                'reference_id' => 'DEMO50',
                'type' => 'coupon',
                'code' => 'DEMO50',
                'value' => $discountPaise,
                'value_type' => 'fixed_amount',
                'description' => 'Flat ₹50 Off (Demo)',
            ],
        ]);
    }

    public function abandonedWebhook(Request $request): JsonResponse
    {
        Log::info('Razorpay Magic Checkout demo abandoned webhook received', [
            'event' => $request->input('event'),
            'has_payload' => ! empty($request->all()),
        ]);

        return response()->json(['ok' => true]);
    }
}
