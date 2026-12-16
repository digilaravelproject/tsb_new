<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ShiprocketService
{
    protected string $baseUrl;
    protected string $email;
    protected string $password;
    protected string $pickupLocation;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.shiprocket.base_url', 'https://apiv2.shiprocket.in/v1/external'), '/');
        $this->email = (string) Setting::getValue('shiprocket_email', config('services.shiprocket.email', ''));
        $this->password = (string) Setting::getValue('shiprocket_password', config('services.shiprocket.password', ''));
        $this->pickupLocation = (string) Setting::getValue('shiprocket_pickup_location', config('services.shiprocket.pickup_location', 'Primary'));
    }

    public function authenticate(): string
    {
        if ($this->email === '' || $this->password === '') {
            throw new \RuntimeException('Shiprocket credentials are not configured.');
        }

        return Cache::remember('shiprocket_auth_token', now()->addHours(240), function () {
            $response = Http::timeout(15)->post("{$this->baseUrl}/auth/login", [
                'email' => $this->email,
                'password' => $this->password,
            ]);

            if (! $response->successful() || empty($response->json('token'))) {
                throw new \RuntimeException('Shiprocket authentication failed: ' . $response->body());
            }

            return (string) $response->json('token');
        });
    }

    public function clearTokenCache(): void
    {
        Cache::forget('shiprocket_auth_token');
    }

    protected function request(string $method, string $endpoint, array $data = [], int $timeout = 15): Response
    {
        $url = "{$this->baseUrl}/" . ltrim($endpoint, '/');
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->timeout($timeout)
            ->{$method}($url, $data);

        if ($response->status() === 401) {
            $this->clearTokenCache();
            $token = $this->authenticate();

            $response = Http::withToken($token)
                ->timeout($timeout)
                ->{$method}($url, $data);
        }

        return $response;
    }

    public function createOrder(
        Order $order,
        float $length = 20,
        float $width = 15,
        float $height = 10,
        float $weight = 0.5
    ): array {
        if (! filter_var(Setting::getValue('shiprocket_enabled', false), FILTER_VALIDATE_BOOLEAN)) {
            throw new \RuntimeException('Shiprocket integration is currently disabled.');
        }

        $addr = $order->shipping_address ?? [];

        $items = $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'sku' => $item->sku ?: 'TSB-' . $item->id,
            'units' => $item->quantity,
            'selling_price' => (float) $item->unit_price,
        ])->values()->all();

        $itemsTotal = (float) $order->items->sum(fn ($item) => (float) $item->unit_price * (int) $item->quantity);
        $discountAmount = round((float) ($order->discount_amount ?? 0), 2);
        $shippingCharges = round((float) ($order->shipping_charge ?? 0), 2);
        $postDiscountSubTotal = round(max(0, $itemsTotal - $discountAmount), 2);

        $payload = [
            'order_id' => $order->order_number,
            'order_date' => $order->created_at->format('Y-m-d H:i'),
            'pickup_location' => $this->pickupLocation,
            'billing_customer_name' => $addr['firstname'] ?? $order->customer_name,
            'billing_last_name' => $addr['lastname'] ?? '',
            'billing_address' => $addr['address'] ?? '',
            'billing_city' => $addr['city'] ?? '',
            'billing_pincode' => $addr['zip'] ?? '',
            'billing_state' => $addr['state'] ?? '',
            'billing_country' => $addr['country'] ?? 'India',
            'billing_email' => $order->customer_email ?: ($addr['email'] ?? 'care@thesecretboutique.in'),
            'billing_phone' => $order->customer_phone,
            'shipping_is_billing' => true,
            'order_items' => $items,
            'payment_method' => $order->is_cod ? 'COD' : 'Prepaid',
            'sub_total' => $postDiscountSubTotal,
            'shipping_charges' => $shippingCharges,
            'total_discount' => $discountAmount,
            'length' => $length,
            'breadth' => $width,
            'height' => $height,
            'weight' => $weight,
        ];

        $response = $this->request('post', 'orders/create/adhoc', $payload, 20);

        if (! $response->successful()) {
            throw new \RuntimeException('Shiprocket order creation failed: ' . $response->body());
        }

        $data = $response->json();

        $order->update([
            'courier_name' => 'shiprocket',
            'courier_order_id' => (string) ($data['order_id'] ?? ''),
            'courier_shipment_id' => (string) ($data['shipment_id'] ?? ''),
            'tracking_number' => $data['awb_code'] ?? $order->tracking_number,
            'order_status' => 'processing',
        ]);

        return $data;
    }

    public function cancelShipment(int|string $courierOrderId): array
    {
        $response = $this->request('post', 'orders/cancel', [
            'ids' => [(int) $courierOrderId],
        ], 15);

        if (! $response->successful()) {
            throw new \RuntimeException('Shiprocket cancel failed: ' . $response->body());
        }

        return $response->json() ?? [];
    }

    public function getOrderDetails(int|string $shipmentId): ?array
    {
        $response = $this->request('get', "shipments/{$shipmentId}", [], 15);

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json('data') ?? $response->json();

        if (! empty($data['awb'])) {
            Order::where('courier_shipment_id', (string) $shipmentId)
                ->update(['tracking_number' => $data['awb']]);
        }

        return $data;
    }

    public function handleWebhook(array $payload): void
    {
        $statusMap = [
            '6' => 'processing',
            '7' => 'delivered',
            '8' => 'cancelled',
            '9' => 'returned',
            '10' => 'returned',
            '17' => 'dispatched',
        ];

        $statusId = (string) ($payload['shipment_status_id'] ?? '');
        $mappedStatus = $statusMap[$statusId] ?? null;

        if (! $mappedStatus) {
            return;
        }

        DB::transaction(function () use ($payload, $mappedStatus) {
            $order = null;
            if (! empty($payload['sr_order_id'])) {
                $order = Order::with('items')
                    ->where('courier_order_id', (string) $payload['sr_order_id'])
                    ->lockForUpdate()
                    ->first();
            }
            if (! $order && ! empty($payload['order_id'])) {
                $order = Order::with('items')
                    ->where('order_number', (string) $payload['order_id'])
                    ->lockForUpdate()
                    ->first();
            }

            if (! $order) {
                return;
            }

            $previousStatus = $order->order_status;

            $order->update([
                'order_status' => $mappedStatus,
                'tracking_number' => $payload['awb'] ?? $order->tracking_number,
            ]);

            if (
                in_array($mappedStatus, ['cancelled', 'returned'], true)
                && ! in_array($previousStatus, ['cancelled', 'returned'], true)
            ) {
                $this->restoreOrderStock($order);
            }
        });
    }

    protected function restoreOrderStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product_variant_id) {
                $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->first();
                if ($variant && $variant->track_inventory) {
                    $variant->increment('in_stock', $item->quantity);
                }
            } elseif ($item->product_id) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if ($product && $product->track_inventory) {
                    $product->increment('in_stock', $item->quantity);
                }
            }
        }
    }
}
