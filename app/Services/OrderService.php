<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(protected ShiprocketService $shiprocketService) {}

    public function placeCheckoutOrder(
        array $summary,
        array $addr,
        string $paymentMethod,
        ?ShippingMethod $shippingMethod,
        float $shippingCharge,
        float $totalAmount,
        string $idempotencyKey = ''
    ): Order {
        return DB::transaction(function () use (
            $summary,
            $addr,
            $paymentMethod,
            $shippingMethod,
            $shippingCharge,
            $totalAmount,
            $idempotencyKey
        ): Order {
            $lockedItems = [];

            foreach ($summary['items'] as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)->lockForUpdate()->first();
                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'One or more products in your cart are no longer available.',
                    ]);
                }

                $variant = $cartItem->product_variant_id
                    ? ProductVariant::whereKey($cartItem->product_variant_id)->lockForUpdate()->first()
                    : null;

                if ($cartItem->product_variant_id && ! $variant) {
                    throw ValidationException::withMessages([
                        'cart' => "Selected variant for {$product->name} is no longer available.",
                    ]);
                }

                $tracksInventory = $variant ? (bool) $variant->track_inventory : (bool) $product->track_inventory;
                $availableStock = $variant ? (int) $variant->in_stock : (int) $product->in_stock;

                if ($tracksInventory && $availableStock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for {$product->name}. Only {$availableStock} unit(s) left.",
                    ]);
                }

                $lockedItems[] = [
                    'cartItem' => $cartItem,
                    'product' => $product,
                    'variant' => $variant,
                ];
            }

            if (! empty($summary['coupon_code'])) {
                $coupon = Coupon::where('code', $summary['coupon_code'])->lockForUpdate()->first();
                if ($coupon && $coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
                    throw ValidationException::withMessages([
                        'coupon' => 'This coupon has reached its maximum usage limit.',
                    ]);
                }
            }

            $isCod = $paymentMethod === 'cod';
            $fullName = trim((string) ($addr['name'] ?? (($addr['firstname'] ?? 'Guest').' '.($addr['lastname'] ?? ''))));

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'idempotency_key' => $idempotencyKey !== '' ? $idempotencyKey : null,
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'customer_name' => $fullName !== '' ? $fullName : 'Guest',
                'customer_email' => $addr['email'] ?? auth()->user()?->email,
                'customer_phone' => AddressService::normalizePhone($addr['mobile'] ?? ''),
                'shipping_address' => $addr,
                'shipping_method_id' => $shippingMethod?->id,
                'subtotal' => $summary['subtotal'],
                'discount_amount' => $summary['discount'],
                'shipping_charge' => $shippingCharge,
                'total_amount' => $totalAmount,
                'coupon_code' => $summary['coupon_code'],
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'is_cod' => $isCod,
                'order_status' => $isCod ? 'processing' : 'pending',
            ]);

            foreach ($lockedItems as $entry) {
                $cartItem = $entry['cartItem'];
                $product = $entry['product'];
                $variant = $entry['variant'];
                $unitPrice = $cartItem->unitPrice();

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_variant_id' => $cartItem->product_variant_id,
                    'product_name' => $product->name,
                    'sku' => $variant?->sku ?? $product->sku,
                    'variant_details' => $variant ? ['name' => $variant->name] : null,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => round($unitPrice * $cartItem->quantity, 2),
                ]);

                if ($variant && $variant->track_inventory) {
                    $variant->decrement('in_stock', $cartItem->quantity);
                } elseif (! $variant && $product->track_inventory) {
                    $product->decrement('in_stock', $cartItem->quantity);
                }
            }

            if (! empty($summary['coupon_code'])) {
                Coupon::where('code', $summary['coupon_code'])->increment('used_count');
            }

            if ($isCod) {
                PaymentLog::create([
                    'order_id' => $order->id,
                    'gateway' => 'cod',
                    'gateway_order_id' => $order->order_number,
                    'amount' => $order->total_amount,
                    'currency' => 'INR',
                    'status' => 'pending',
                ]);
            }

            return $order;
        });
    }

    public function updateStatus(Order $order, array $validated): Order
    {
        return DB::transaction(function () use ($order, $validated): Order {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->order_status;
            $newStatus = $validated['order_status'] ?? $previousStatus;

            $payload = array_filter($validated, fn ($v) => $v !== null && $v !== '');
            $lockedOrder->update($payload);

            if (
                in_array($newStatus, ['cancelled', 'returned'], true)
                && ! in_array($previousStatus, ['cancelled', 'returned'], true)
            ) {
                $this->restoreOrderStock($lockedOrder);

                if ($newStatus === 'cancelled' && ! empty($lockedOrder->courier_order_id)) {
                    try {
                        $this->shiprocketService->cancelShipment($lockedOrder->courier_order_id);
                    } catch (\Throwable $e) {
                        Log::warning('Automatic Shiprocket cancellation failed on order status update', [
                            'order_id' => $lockedOrder->id,
                            'courier_order_id' => $lockedOrder->courier_order_id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }

            return $lockedOrder;
        });
    }

    public function cancelWithShiprocket(Order $order): Order
    {
        $this->shiprocketService->cancelShipment($order->courier_order_id);

        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->order_status;

            $lockedOrder->update(['order_status' => 'cancelled']);

            if (! in_array($previousStatus, ['cancelled', 'returned'], true)) {
                $this->restoreOrderStock($lockedOrder);
            }

            return $lockedOrder;
        });
    }

    public function restoreOrderStock(Order $order): void
    {
        $order->loadMissing('items');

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

        Log::info('Order stock restored', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);
    }
}
