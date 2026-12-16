<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ShiprocketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['items', 'user'])->latest();

        $status = $request->query('status');
        if ($status) {
            $query->where('order_status', $status);
        }

        if ($request->boolean('cod')) {
            $query->where('is_cod', true);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $titleMap = [
            'pending' => 'Pending Orders',
            'processing' => 'Processing Orders',
            'dispatched' => 'Dispatched Orders',
            'delivered' => 'Delivered Orders',
            'cancelled' => 'Canceled Orders',
            'returned' => 'Returned Orders',
        ];

        $pageTitle = $request->boolean('cod')
            ? 'COD Orders'
            : ($titleMap[$status] ?? 'All Orders');

        return view('admin.orders.index', [
            'pageTitle' => $pageTitle,
            'orders' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'shippingMethod', 'paymentLogs']);

        return view('admin.orders.show', [
            'pageTitle' => 'Order #'.$order->order_number,
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'in:pending,processing,dispatched,delivered,cancelled,returned'],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->order_status;
            $newStatus = $validated['order_status'];

            $lockedOrder->update(array_filter($validated));

            if (
                in_array($newStatus, ['cancelled', 'returned'], true)
                && ! in_array($previousStatus, ['cancelled', 'returned'], true)
            ) {
                $this->restoreOrderStock($lockedOrder);
            }
        });

        return back()->with('success', 'Order status updated.');
    }

    public function updateTracking(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:150'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Order tracking updated.');
    }

    public function createShiprocket(Request $request, Order $order, ShiprocketService $shiprocket): RedirectResponse
    {
        if (! empty($order->courier_order_id)) {
            return back()->with('error', 'Shiprocket shipment has already been created for this order.');
        }

        $validated = $request->validate([
            'length' => ['nullable', 'numeric', 'min:0.1'],
            'width' => ['nullable', 'numeric', 'min:0.1'],
            'height' => ['nullable', 'numeric', 'min:0.1'],
            'weight' => ['nullable', 'numeric', 'min:0.1'],
        ]);

        try {
            $shiprocket->createOrder(
                $order,
                (float) ($validated['length'] ?? 20),
                (float) ($validated['width'] ?? 15),
                (float) ($validated['height'] ?? 10),
                (float) ($validated['weight'] ?? 0.5)
            );

            return back()->with('success', 'Shiprocket shipment created!');
        } catch (\Throwable $e) {
            Log::error('Admin Shiprocket create failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Shiprocket error: '.$e->getMessage());
        }
    }

    public function syncShiprocket(Order $order, ShiprocketService $shiprocket): RedirectResponse
    {
        if (! $order->courier_shipment_id) {
            return back()->with('error', 'No Shiprocket shipment ID attached to this order.');
        }

        try {
            $details = $shiprocket->getOrderDetails($order->courier_shipment_id);
            if (! $details) {
                return back()->with('error', 'Could not fetch Shiprocket shipment details. Please try again.');
            }

            return back()->with('success', 'Shiprocket tracking details synced.');
        } catch (\Throwable $e) {
            Log::error('Admin Shiprocket sync failed', [
                'order_id' => $order->id,
                'shipment_id' => $order->courier_shipment_id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Shiprocket sync error: '.$e->getMessage());
        }
    }

    public function cancelShiprocket(Order $order, ShiprocketService $shiprocket): RedirectResponse
    {
        if (! $order->courier_order_id) {
            return back()->with('error', 'No Shiprocket order ID attached.');
        }

        try {
            $shiprocket->cancelShipment($order->courier_order_id);

            DB::transaction(function () use ($order) {
                $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
                $previousStatus = $lockedOrder->order_status;

                $lockedOrder->update(['order_status' => 'cancelled']);

                if (! in_array($previousStatus, ['cancelled', 'returned'], true)) {
                    $this->restoreOrderStock($lockedOrder);
                }
            });

            return back()->with('success', 'Shiprocket shipment cancelled.');
        } catch (\Throwable $e) {
            Log::error('Admin Shiprocket cancel failed', [
                'order_id' => $order->id,
                'courier_order_id' => $order->courier_order_id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Shiprocket error: '.$e->getMessage());
        }
    }

    public function invoice(Order $order): View
    {
        $order->load(['items.product', 'shippingMethod', 'paymentLogs']);

        return view('invoices.order', [
            'order' => $order,
        ]);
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
