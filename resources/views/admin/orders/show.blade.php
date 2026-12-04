@extends('layouts.admin')

@section('header-actions')
    @if (Route::has('admin.orders.index'))
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink">&larr; Back to Orders</a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Order #{{ $order->order_number ?? $order->id }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-plum-soft text-plum">
                    {{ ucfirst((string) ($order->status_label ?? $order->status ?? 'pending')) }}
                </span>
            </div>
            <div class="divide-y divide-border-subtle">
                @foreach ($order->orderDetail ?? $order->items ?? [] as $item)
                    <div class="px-5 py-4 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium text-ink">{{ $item->product->name ?? 'Product' }}</p>
                            <p class="text-xs text-ink-muted">Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-medium tabular-nums">&#8377;{{ number_format((float) ($item->price * $item->quantity), 2) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-surface border border-border-subtle rounded-2xl p-5 space-y-3 text-sm">
                <h2 class="text-sm font-semibold text-ink">Order Summary</h2>
                <div class="flex justify-between text-xs text-ink-muted">
                    <span>Subtotal</span>
                    <span class="tabular-nums">&#8377;{{ number_format((float) ($order->subtotal ?? 0), 2) }}</span>
                </div>
                <div class="flex justify-between text-xs text-ink-muted">
                    <span>Shipping</span>
                    <span class="tabular-nums">&#8377;{{ number_format((float) ($order->shipping_charge ?? 0), 2) }}</span>
                </div>
                <div class="flex justify-between font-semibold text-ink pt-2 border-t border-border-subtle">
                    <span>Total</span>
                    <span class="tabular-nums">&#8377;{{ number_format((float) ($order->total_amount ?? 0), 2) }}</span>
                </div>
            </div>

            @if (Route::has('admin.orders.status'))
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="bg-surface border border-border-subtle rounded-2xl p-5 space-y-3">
                    @csrf
                    <h2 class="text-sm font-semibold text-ink">Update Fulfillment</h2>
                    <select name="status" class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3 py-2 text-sm text-ink">
                        <option value="0">Pending</option>
                        <option value="1">Processing</option>
                        <option value="2">Dispatched</option>
                        <option value="3">Delivered</option>
                        <option value="9">Cancelled</option>
                    </select>
                    <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-medium py-2.5 transition-colors cursor-pointer">
                        Update Status
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
