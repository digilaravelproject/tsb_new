<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
            try {
                $response = Http::timeout(15)->post("{$this->baseUrl}/auth/login", [
                    'email' => $this->email,
                    'password' => $this->password,
                ]);
            } catch (ConnectionException $e) {
                Log::error('Shiprocket authentication connection failed', [
                    'error' => $e->getMessage(),
                ]);

                throw new \RuntimeException('Shiprocket authentication timed out or could not connect.', 0, $e);
            } catch (\Throwable $e) {
                Log::error('Shiprocket authentication unexpected error', [
                    'error' => $e->getMessage(),
                ]);

                throw new \RuntimeException('Shiprocket authentication failed.', 0, $e);
            }

            $token = (string) ($response->json('token') ?? '');
            if (! $response->successful() || $token === '') {
                Log::error('Shiprocket authentication rejected', [
                    'status' => $response->status(),
                    'message' => $response->json('message') ?? 'Invalid credentials or empty token',
                ]);

                throw new \RuntimeException('Shiprocket authentication failed (HTTP '.$response->status().').');
            }

            return $token;
        });
    }

    public function clearTokenCache(): void
    {
        Cache::forget('shiprocket_auth_token');
    }

    protected function request(string $method, string $endpoint, array $data = [], int $timeout = 15): Response
    {
        $url = "{$this->baseUrl}/".ltrim($endpoint, '/');
        $method = strtolower($method);
        $token = $this->authenticate();

        $send = function (string $bearer) use ($method, $url, $data, $timeout): Response {
            return Http::withToken($bearer)
                ->acceptJson()
                ->timeout($timeout)
                ->retry(2, 200, throw: false)
                ->{$method}($url, $data);
        };

        try {
            $response = $send($token);

            if ($response->status() === 401) {
                $this->clearTokenCache();
                $token = $this->authenticate();
                $response = $send($token);
            }
        } catch (ConnectionException $e) {
            Log::error('Shiprocket API connection error', [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw new \RuntimeException("Shiprocket API connection error on {$endpoint}: ".$e->getMessage(), 0, $e);
        } catch (\Throwable $e) {
            Log::error('Shiprocket API request failed', [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }

        if (! $response->successful()) {
            Log::warning('Shiprocket API non-2xx response', [
                'method' => $method,
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);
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

        if (! empty($order->courier_order_id)) {
            return [
                'order_id' => $order->courier_order_id,
                'shipment_id' => $order->courier_shipment_id,
                'awb_code' => $order->tracking_number,
                'already_synced' => true,
            ];
        }

        $order->loadMissing('items');
        $addr = $order->shipping_address ?? [];

        $items = $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'sku' => $item->sku ?: 'TSB-'.$item->id,
            'units' => max(1, (int) $item->quantity),
            'selling_price' => round((float) $item->unit_price, 2),
        ])->values()->all();

        $itemsTotal = round((float) $order->items->sum(fn ($item) => (float) $item->unit_price * (int) $item->quantity), 2);
        $discountAmount = round((float) ($order->discount_amount ?? 0), 2);
        $shippingCharges = round((float) ($order->shipping_charge ?? 0), 2);

        $rawPhone = preg_replace('/\D+/', '', (string) ($order->customer_phone ?: ($addr['mobile'] ?? '')));
        $cleanPhone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;
        $cleanPincode = preg_replace('/\D+/', '', (string) ($addr['zip'] ?? ''));

        $payload = [
            'order_id' => $order->order_number,
            'order_date' => ($order->created_at ?? now())->format('Y-m-d H:i'),
            'pickup_location' => $this->pickupLocation,
            'billing_customer_name' => $addr['firstname'] ?? $order->customer_name,
            'billing_last_name' => $addr['lastname'] ?? '',
            'billing_address' => $addr['address'] ?? '',
            'billing_city' => $addr['city'] ?? '',
            'billing_pincode' => $cleanPincode,
            'billing_state' => $addr['state'] ?? '',
            'billing_country' => $addr['country'] ?? 'India',
            'billing_email' => $order->customer_email ?: ($addr['email'] ?? 'care@thesecretboutique.in'),
            'billing_phone' => $cleanPhone,
            'shipping_is_billing' => true,
            'order_items' => $items,
            'payment_method' => $order->is_cod ? 'COD' : 'Prepaid',
            'sub_total' => $itemsTotal,
            'shipping_charges' => $shippingCharges,
            'total_discount' => $discountAmount,
            'length' => $length,
            'breadth' => $width,
            'height' => $height,
            'weight' => $weight,
        ];

        try {
            $response = $this->request('post', 'orders/create/adhoc', $payload, 20);

            if (! $response->successful()) {
                throw new \RuntimeException('Shiprocket order creation failed: '.$response->body());
            }

            $data = $response->json() ?? [];
            if (empty($data['order_id']) && empty($data['shipment_id'])) {
                throw new \RuntimeException('Shiprocket returned an invalid order creation response.');
            }

            $order->update([
                'courier_name' => 'shiprocket',
                'courier_order_id' => (string) ($data['order_id'] ?? ''),
                'courier_shipment_id' => (string) ($data['shipment_id'] ?? ''),
                'tracking_number' => $data['awb_code'] ?? $order->tracking_number,
                'order_status' => 'processing',
            ]);

            return $data;
        } catch (\Throwable $e) {
            Log::error('Shiprocket createOrder failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function cancelShipment(int|string $courierOrderId): array
    {
        try {
            $response = $this->request('post', 'orders/cancel', [
                'ids' => [(int) $courierOrderId],
            ], 15);

            if (! $response->successful()) {
                throw new \RuntimeException('Shiprocket cancel failed: '.$response->body());
            }

            return $response->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('Shiprocket cancelShipment failed', [
                'courier_order_id' => $courierOrderId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function getOrderDetails(int|string $shipmentId): ?array
    {
        try {
            $response = $this->request('get', "shipments/{$shipmentId}", [], 15);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json('data') ?? $response->json();
            if (! is_array($data)) {
                return null;
            }

            $awb = $data['awb'] ?? ($data['awb_code'] ?? null);
            $updates = [];
            if (! empty($awb)) {
                $updates['tracking_number'] = (string) $awb;
            }
            if (! empty($data['courier_name'])) {
                $updates['courier_name'] = (string) $data['courier_name'];
            }

            if ($updates !== []) {
                Order::where('courier_shipment_id', (string) $shipmentId)->update($updates);
            }

            return $data;
        } catch (\Throwable $e) {
            Log::error('Shiprocket getOrderDetails failed', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function checkServiceability(
        string $pickupPincode,
        string $deliveryPincode,
        float $weight = 0.5,
        bool $cod = false
    ): array {
        try {
            $response = $this->request('get', 'courier/serviceability/', [
                'pickup_postcode' => preg_replace('/\D+/', '', $pickupPincode),
                'delivery_postcode' => preg_replace('/\D+/', '', $deliveryPincode),
                'weight' => max(0.1, $weight),
                'cod' => $cod ? 1 : 0,
            ], 15);

            if (! $response->successful()) {
                return ['serviceable' => false, 'couriers' => [], 'error' => 'Serviceability check failed.'];
            }

            $couriers = $response->json('data.available_courier_companies') ?? [];

            return [
                'serviceable' => ! empty($couriers),
                'couriers' => is_array($couriers) ? $couriers : [],
            ];
        } catch (\Throwable $e) {
            Log::warning('Shiprocket serviceability check failed', [
                'delivery_pincode' => $deliveryPincode,
                'error' => $e->getMessage(),
            ]);

            return ['serviceable' => false, 'couriers' => [], 'error' => $e->getMessage()];
        }
    }

    public function generateAwb(int|string $shipmentId, ?int $courierId = null): array
    {
        $payload = ['shipment_id' => (string) $shipmentId];
        if ($courierId !== null) {
            $payload['courier_id'] = $courierId;
        }

        try {
            $response = $this->request('post', 'courier/assign/awb', $payload, 15);
            if (! $response->successful()) {
                throw new \RuntimeException('Shiprocket AWB assignment failed: '.$response->body());
            }

            $data = $response->json() ?? [];
            $awb = $data['response']['data']['awb_code'] ?? ($data['awb_code'] ?? null);
            $courier = $data['response']['data']['courier_name'] ?? null;

            if ($awb || $courier) {
                Order::where('courier_shipment_id', (string) $shipmentId)->update(array_filter([
                    'tracking_number' => $awb ? (string) $awb : null,
                    'courier_name' => $courier ? (string) $courier : null,
                ]));
            }

            return $data;
        } catch (\Throwable $e) {
            Log::error('Shiprocket generateAwb failed', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function requestPickup(int|string $shipmentId): array
    {
        try {
            $response = $this->request('post', 'courier/generate/pickup', [
                'shipment_id' => [(int) $shipmentId],
            ], 15);

            if (! $response->successful()) {
                throw new \RuntimeException('Shiprocket pickup request failed: '.$response->body());
            }

            return $response->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('Shiprocket requestPickup failed', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function generateLabel(int|string $shipmentId): ?string
    {
        try {
            $response = $this->request('post', 'courier/generate/label', [
                'shipment_id' => [(int) $shipmentId],
            ], 15);

            if (! $response->successful()) {
                return null;
            }

            return $response->json('label_url') ?: null;
        } catch (\Throwable $e) {
            Log::error('Shiprocket generateLabel failed', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function handleWebhook(array $payload): void
    {
        $statusMap = [
            '1' => 'processing',
            '2' => 'processing',
            '3' => 'processing',
            '4' => 'processing',
            '5' => 'processing',
            '6' => 'dispatched',
            '7' => 'delivered',
            '8' => 'cancelled',
            '9' => 'returned',
            '10' => 'returned',
            '14' => 'returned',
            '15' => 'returned',
            '17' => 'dispatched',
            '18' => 'dispatched',
            '19' => 'processing',
            '20' => 'processing',
            '21' => 'dispatched',
            '22' => 'dispatched',
            '38' => 'dispatched',
            '42' => 'dispatched',
        ];

        $statusId = (string) ($payload['shipment_status_id'] ?? '');
        $mappedStatus = $statusMap[$statusId] ?? null;

        if (! $mappedStatus && ! empty($payload['current_status'])) {
            $normalized = strtolower(trim((string) $payload['current_status']));
            $mappedStatus = match (true) {
                str_contains($normalized, 'delivered') && ! str_contains($normalized, 'rto') => 'delivered',
                str_contains($normalized, 'cancel') => 'cancelled',
                str_contains($normalized, 'rto') || str_contains($normalized, 'return') => 'returned',
                str_contains($normalized, 'transit') || str_contains($normalized, 'out for delivery') || str_contains($normalized, 'shipped') || str_contains($normalized, 'picked up') => 'dispatched',
                default => null,
            };
        }

        if (! $mappedStatus) {
            return;
        }

        try {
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
                $terminalStatuses = ['delivered', 'cancelled', 'returned'];
                $nextStatus = in_array($previousStatus, $terminalStatuses, true) && ! in_array($mappedStatus, $terminalStatuses, true)
                    ? $previousStatus
                    : $mappedStatus;

                $order->update([
                    'order_status' => $nextStatus,
                    'tracking_number' => ! empty($payload['awb']) ? (string) $payload['awb'] : $order->tracking_number,
                    'courier_name' => ! empty($payload['courier_name']) ? (string) $payload['courier_name'] : $order->courier_name,
                ]);

                if (
                    in_array($nextStatus, ['cancelled', 'returned'], true)
                    && ! in_array($previousStatus, ['cancelled', 'returned'], true)
                ) {
                    $this->restoreOrderStock($order);
                }
            });
        } catch (\Throwable $e) {
            Log::error('Shiprocket webhook transaction failed', [
                'sr_order_id' => $payload['sr_order_id'] ?? null,
                'order_id' => $payload['order_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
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
