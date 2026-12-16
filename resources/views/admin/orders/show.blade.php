@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-2 print:hidden">
        <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-plum/30 bg-plum-soft text-plum text-xs font-semibold hover:bg-plum hover:text-white transition-colors shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>View Invoice</span>
        </a>
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-ink text-white text-xs font-semibold hover:opacity-90 cursor-pointer shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Print</span>
        </button>
        <a href="{{ route('admin.orders.index') }}"
           class="px-3.5 py-2 rounded-xl border border-border-subtle bg-surface text-xs font-semibold text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">
            &larr; Back to Orders
        </a>
    </div>
@endsection

@section('content')
    @php
        $st = strtolower((string) ($order->order_status ?? 'pending'));
        $paySt = strtolower((string) ($order->payment_status ?? 'pending'));
        $via = $order->is_cod ? 'COD' : ucfirst((string) ($order->payment_method ?: 'RazorPay'));
        $addr = is_array($order->shipping_address) ? $order->shipping_address : [];

        $statusClass = match ($st) {
            'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'processing' => 'bg-sky-50 text-sky-700 border-sky-200',
            'dispatched' => 'bg-plum-soft text-plum border-plum/20',
            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            'returned' => 'bg-stone-100 text-ink-muted border-border-subtle',
            default => 'bg-amber-50 text-amber-800 border-amber-200',
        };

        $nextAction = match ($st) {
            'pending' => ['status' => 'processing', 'label' => 'Mark Processing'],
            'processing' => ['status' => 'dispatched', 'label' => 'Mark Dispatched'],
            'dispatched' => ['status' => 'delivered', 'label' => 'Mark Delivered'],
            default => null,
        };
    @endphp

    <div class="space-y-6">
        {{-- Top Order Card + Quick Shortcuts --}}
        <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
            <div class="px-6 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-serif text-xl font-semibold text-ink">Order ID: {{ $order->order_number ?? ('#' . $order->id) }}</h2>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold border {{ $paySt === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                            {{ ucfirst($paySt) }}
                        </span>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold border {{ $statusClass }}">
                            {{ ucfirst($st) }}
                        </span>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-canvas border border-border-subtle text-ink">
                            {{ $via }}
                        </span>
                    </div>
                    <p class="text-sm text-ink-muted mt-1">
                        {{ $order->created_at?->format('F d, Y \a\t h:i A') }}
                    </p>
                </div>

                {{-- Quick Manage Shortcuts --}}
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    @if ($nextAction)
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_status" value="{{ $nextAction['status'] }}">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold cursor-pointer">
                                &check; {{ $nextAction['label'] }}
                            </button>
                        </form>
                    @endif

                    @if (! $order->courier_order_id && ! in_array($st, ['cancelled', 'delivered', 'returned'], true))
                        <form action="{{ route('admin.orders.shiprocket.create', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-plum/25 bg-plum-soft text-plum hover:bg-plum hover:text-white transition-colors text-sm font-semibold cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/>
                                    <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>
                                </svg>
                                <span>Push to Shiprocket</span>
                            </button>
                        </form>
                    @endif

                    @if (! in_array($st, ['cancelled', 'delivered', 'returned'], true))
                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <input type="hidden" name="order_status" value="cancelled">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-sm font-semibold cursor-pointer">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Order Items Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-canvas/70 text-xs uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Product</th>
                            <th class="px-6 py-3 font-semibold text-right">Price</th>
                            <th class="px-6 py-3 font-semibold text-center">Quantity</th>
                            <th class="px-6 py-3 font-semibold text-right">Total Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @forelse ($order->items as $item)
                            @php
                                $unitPrice = (float) ($item->unit_price ?? 0);
                                $lineTotal = (float) ($item->total_price ?? ($unitPrice * $item->quantity));
                            @endphp
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-12 h-14 rounded-lg border border-border-subtle bg-canvas overflow-hidden shrink-0">
                                            @if ($item->product?->mainImage())
                                                <img src="{{ $item->product->mainImage() }}" alt="" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            @if ($item->product)
                                                <a href="{{ route('admin.products.edit', $item->product->id) }}" class="text-sm font-bold text-ink hover:text-plum">
                                                    {{ $item->product_name ?: $item->product->name }}
                                                </a>
                                            @else
                                                <p class="text-sm font-bold text-ink">{{ $item->product_name ?: 'Product' }}</p>
                                            @endif
                                            @if ($item->sku)
                                                <p class="text-xs font-mono text-ink-muted mt-0.5">SKU: {{ $item->sku }}</p>
                                            @endif
                                            @if (is_array($item->variant_details) && ! empty($item->variant_details))
                                                <p class="text-xs text-plum font-medium mt-0.5">
                                                    {{ collect($item->variant_details)->map(fn ($v, $k) => is_string($k) ? "{$k}: {$v}" : $v)->implode(' · ') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium text-ink tabular-nums">
                                    &#8377;{{ number_format($unitPrice, 2) }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-semibold text-ink tabular-nums">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-ink tabular-nums">
                                    &#8377;{{ number_format($lineTotal, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-ink-muted">No order items recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bottom Grid: Shipping + Fulfillment on Left | Tracking + Summary on Right --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 space-y-6">
                {{-- Shipping Details --}}
                <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                    <h3 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Shipping Details</h3>

                    <dl class="grid grid-cols-3 gap-y-3 text-sm">
                        <dt class="font-semibold text-ink-muted">Name</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $order->customer_name ?: ($addr['name'] ?? $order->user?->name ?? '—') }}</dd>

                        <dt class="font-semibold text-ink-muted">Phone</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $order->customer_phone ?: ($addr['phone'] ?? $addr['mobile'] ?? '—') }}</dd>

                        <dt class="font-semibold text-ink-muted">Email</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $order->customer_email ?: ($addr['email'] ?? $order->user?->email ?? '—') }}</dd>

                        <dt class="font-semibold text-ink-muted">Address</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $addr['address'] ?? $addr['address_line_1'] ?? '—' }}</dd>

                        <dt class="font-semibold text-ink-muted">City</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $addr['city'] ?? '—' }}</dd>

                        <dt class="font-semibold text-ink-muted">State</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $addr['state'] ?? '—' }}</dd>

                        <dt class="font-semibold text-ink-muted">Zip / PIN</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $addr['zip'] ?? $addr['pincode'] ?? $addr['postal_code'] ?? '—' }}</dd>

                        <dt class="font-semibold text-ink-muted">Country</dt>
                        <dd class="col-span-2 font-medium text-ink">{{ $addr['country'] ?? 'India' }}</dd>

                        @if ($order->notes)
                            <dt class="font-semibold text-ink-muted">Notes</dt>
                            <dd class="col-span-2 font-medium text-ink">{{ $order->notes }}</dd>
                        @endif
                    </dl>
                </div>

                {{-- Manage Status & Payment Shortcut --}}
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST"
                      class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4 print:hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                    @csrf
                    <h3 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Manage Order &amp; Payment Status</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php
                            $orderStatusOpts = ['pending' => 'Pending', 'processing' => 'Processing', 'dispatched' => 'Dispatched', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled', 'returned' => 'Returned'];
                            $payStatusOpts = ['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'];
                        @endphp
                        <div>
                            <label class="block text-sm font-semibold text-ink-muted mb-1.5">Fulfillment Status</label>
                            <div id="order-status-picker" class="custom-dd relative">
                                <input type="hidden" name="order_status" value="{{ $st }}">
                                <button type="button" onclick="toggleCustomDd('order-status-picker')"
                                        class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                    <span class="dd-label">{{ $orderStatusOpts[$st] ?? ucfirst($st) }}</span>
                                    <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="dd-menu hidden absolute left-0 right-0 z-30 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-lg overflow-hidden divide-y divide-border-subtle/50">
                                    @foreach ($orderStatusOpts as $val => $label)
                                        <button type="button" onclick="pickCustomDd('order-status-picker', '{{ $val }}', '{{ $label }}')"
                                                class="dd-opt w-full px-3.5 py-2.5 text-left text-sm font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $st === $val ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="{{ $val }}">
                                            <span>{{ $label }}</span>
                                            <span class="dd-check {{ $st === $val ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-ink-muted mb-1.5">Payment Status</label>
                            <div id="pay-status-picker" class="custom-dd relative">
                                <input type="hidden" name="payment_status" value="{{ $paySt }}">
                                <button type="button" onclick="toggleCustomDd('pay-status-picker')"
                                        class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-left text-ink flex items-center justify-between hover:border-plum focus:border-plum focus:outline-none cursor-pointer">
                                    <span class="dd-label">{{ $payStatusOpts[$paySt] ?? ucfirst($paySt) }}</span>
                                    <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="dd-menu hidden absolute left-0 right-0 z-30 mt-1.5 rounded-xl border border-border-subtle bg-white shadow-lg overflow-hidden divide-y divide-border-subtle/50">
                                    @foreach ($payStatusOpts as $val => $label)
                                        <button type="button" onclick="pickCustomDd('pay-status-picker', '{{ $val }}', '{{ $label }}')"
                                                class="dd-opt w-full px-3.5 py-2.5 text-left text-sm font-medium flex items-center justify-between hover:bg-canvas cursor-pointer {{ $paySt === $val ? 'bg-plum-soft text-plum font-semibold' : 'text-ink' }}" data-val="{{ $val }}">
                                            <span>{{ $label }}</span>
                                            <span class="dd-check {{ $paySt === $val ? '' : 'hidden' }} text-plum font-bold">&check;</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-semibold py-2.5 transition-colors cursor-pointer">
                        Update Order Status
                    </button>
                </form>
            </div>

            <div class="lg:col-span-6 space-y-6">
                {{-- Tracking & Shiprocket Details --}}
                <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-4 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                    <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                        <h3 class="font-serif text-lg font-semibold text-ink">Tracking Details</h3>
                        @if ($order->courier_order_id)
                            <span class="text-xs font-mono font-semibold text-plum bg-plum-soft border border-plum/20 px-2.5 py-0.5 rounded">
                                Shiprocket #{{ $order->courier_order_id }}
                            </span>
                        @endif
                    </div>

                    <dl class="grid grid-cols-3 gap-y-3 text-sm">
                        <dt class="font-semibold text-ink-muted">Courier</dt>
                        <dd class="col-span-2 font-semibold text-gold-ink">{{ $order->courier_name ?: 'Not Assigned' }}</dd>

                        <dt class="font-semibold text-ink-muted">Tracking Number</dt>
                        <dd class="col-span-2 font-mono font-semibold text-gold-ink">{{ $order->tracking_number ?: '—' }}</dd>
                    </dl>

                    <form action="{{ route('admin.orders.tracking', $order->id) }}" method="POST"
                          class="pt-3 border-t border-border-subtle grid grid-cols-1 sm:grid-cols-2 gap-3 print:hidden">
                        @csrf
                        <input type="text" name="courier_name" value="{{ $order->courier_name }}" placeholder="Courier (e.g. Blue Dart)"
                               class="rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                        <div class="flex gap-2">
                            <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="Tracking / AWB #"
                                   class="flex-1 rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-ink text-white text-sm font-semibold cursor-pointer shrink-0">Save</button>
                        </div>
                    </form>

                    <div class="pt-2 flex flex-wrap items-center gap-4 print:hidden">
                        @if ($order->courier_shipment_id)
                            <form action="{{ route('admin.orders.shiprocket.sync', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-plum hover:underline cursor-pointer">
                                    Sync Shiprocket Tracking
                                </button>
                            </form>
                        @endif
                        @if ($order->courier_order_id && ! in_array($st, ['cancelled', 'delivered'], true))
                            <form action="{{ route('admin.orders.shiprocket.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Cancel Shiprocket shipment?')">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-rose-700 hover:underline cursor-pointer">
                                    Cancel Shiprocket Shipment
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-3.5 text-sm shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
                    <h3 class="font-serif text-lg font-semibold text-ink border-b border-border-subtle pb-3">Order Summary</h3>

                    <div class="flex justify-between text-sm text-ink-muted">
                        <span>Subtotal</span>
                        <span class="font-semibold text-ink tabular-nums">&#8377;{{ number_format((float) ($order->subtotal ?? 0), 2) }}</span>
                    </div>

                    @if ((float) ($order->discount_amount ?? 0) > 0)
                        <div class="flex justify-between text-sm text-emerald-700">
                            <span>(-) Discount @if($order->coupon_code) <code class="font-mono bg-emerald-50 px-1.5 py-0.5 rounded">{{ $order->coupon_code }}</code> @endif</span>
                            <span class="font-semibold tabular-nums">-&#8377;{{ number_format((float) $order->discount_amount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-sm text-ink-muted">
                        <span>(+) Shipping</span>
                        <span class="font-semibold text-ink tabular-nums">&#8377;{{ number_format((float) ($order->shipping_charge ?? 0), 2) }}</span>
                    </div>

                    <div class="flex justify-between text-base font-bold text-ink pt-3 border-t border-border-subtle">
                        <span>Total</span>
                        <span class="tabular-nums">&#8377;{{ number_format((float) ($order->total_amount ?? 0), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleCustomDd(id) {
            document.querySelectorAll('.custom-dd .dd-menu').forEach(m => {
                if (m.closest('.custom-dd').id !== id) m.classList.add('hidden');
            });
            document.querySelector('#' + id + ' .dd-menu')?.classList.toggle('hidden');
        }

        function pickCustomDd(id, val, label) {
            const root = document.getElementById(id);
            root.querySelector('input[type="hidden"]').value = val;
            root.querySelector('.dd-label').textContent = label;
            root.querySelectorAll('.dd-opt').forEach(btn => {
                const active = btn.getAttribute('data-val') === val;
                btn.classList.toggle('bg-plum-soft', active);
                btn.classList.toggle('text-plum', active);
                btn.classList.toggle('font-semibold', active);
                btn.classList.toggle('text-ink', !active);
                btn.querySelector('.dd-check')?.classList.toggle('hidden', !active);
            });
            root.querySelector('.dd-menu')?.classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.custom-dd')) {
                document.querySelectorAll('.custom-dd .dd-menu').forEach(m => m.classList.add('hidden'));
            }
        });
    </script>
@endsection
