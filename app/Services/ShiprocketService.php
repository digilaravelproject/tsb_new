<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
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

        $token = $this->authenticate();
        $addr = $order->shipping_address ?? [];

        $items = $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'sku' => $item->sku ?: 'TSB-' . $item->id,
            'units' => $item->quantity,
            'selling_price' => (float) $item->unit_price,
        ])->values()->all();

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
            'sub_total' => (float) $order->total_amount,
            'length' => $length,
            'breadth' => $width,
            'height' => $height,
            'weight' => $weight,
        ];

        $response = Http::withToken($token)
            ->timeout(20)
            ->post("{$this->baseUrl}/orders/create/adhoc", $payload);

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
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->timeout(15)
            ->post("{$this->baseUrl}/orders/cancel", [
                'ids' => [(int) $courierOrderId],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Shiprocket cancel failed: ' . $response->body());
        }

        return $response->json() ?? [];
    }

    public function getOrderDetails(int|string $shipmentId): ?array
    {
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->timeout(15)
            ->get("{$this->baseUrl}/shipments/{$shipmentId}");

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
            '7' => 'dispatched',
            '8' => 'delivered',
            '10' => 'returned',
        ];

        $statusId = (string) ($payload['shipment_status_id'] ?? '');
        $mappedStatus = $statusMap[$statusId] ?? null;

        if (! $mappedStatus) {
            return;
        }

        $order = null;
        if (! empty($payload['sr_order_id'])) {
            $order = Order::where('courier_order_id', (string) $payload['sr_order_id'])->first();
        }
        if (! $order && ! empty($payload['order_id'])) {
            $order = Order::where('order_number', (string) $payload['order_id'])->first();
        }

        if ($order) {
            $order->update([
                'order_status' => $mappedStatus,
                'tracking_number' => $payload['awb'] ?? $order->tracking_number,
            ]);
        }
    }
}
