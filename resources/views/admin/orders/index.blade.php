@extends('layouts.admin')

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums self-start sm:self-auto">
                Showing {{ $orders->total() }} {{ strtolower($pageTitle ?? 'orders') }}
            </span>
            <form method="GET" class="flex items-center gap-2 w-full sm:w-80">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if (request('cod'))
                    <input type="hidden" name="cod" value="1">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Order ID, customer, phone..."
                       class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted focus:border-plum focus:outline-none">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer shrink-0">
                    Search
                </button>
                @if (request('search'))
                    <a href="{{ url()->current() }}" class="text-xs text-ink-muted hover:text-ink shrink-0">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Order Date</th>
                        <th class="px-4 py-3 font-semibold">Customer</th>
                        <th class="px-4 py-3 font-semibold">Order ID</th>
                        <th class="px-4 py-3 font-semibold">Payment Via</th>
                        <th class="px-4 py-3 font-semibold">Amount</th>
                        <th class="px-4 py-3 font-semibold">Payment Status</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($orders as $order)
                        @php
                            $st = strtolower((string) ($order->order_status ?? 'pending'));
                            $paySt = strtolower((string) ($order->payment_status ?? 'pending'));
                            $via = $order->is_cod ? 'COD' : ucfirst((string) ($order->payment_method ?: 'RazorPay'));

                            $statusClass = match ($st) {
                                'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'processing' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'dispatched' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'returned' => 'bg-stone-100 text-ink-muted border-border-subtle',
                                default => 'bg-amber-50 text-amber-800 border-amber-200',
                            };

                            $nextAction = match ($st) {
                                'pending' => ['status' => 'processing', 'label' => 'Processing'],
                                'processing' => ['status' => 'dispatched', 'label' => 'Dispatch'],
                                'dispatched' => ['status' => 'delivered', 'label' => 'Deliver'],
                                default => null,
                            };
                        @endphp
                        <tr class="hover:bg-canvas/40 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-ink-muted whitespace-nowrap">
                                {{ $order->created_at?->format('d M, Y') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-plum whitespace-nowrap">
                                {{ $order->customer_name ?: ($order->user?->name ?? 'Guest') }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-ink whitespace-nowrap">
                                {{ $order->order_number ?? ('#' . $order->id) }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold {{ $order->is_cod ? 'text-amber-700' : 'text-sky-700' }} whitespace-nowrap">
                                {{ $via }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold text-ink tabular-nums whitespace-nowrap">
                                &#8377;{{ number_format((float) ($order->total_amount ?? 0), 2) }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($paySt === 'paid')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-emerald-50 text-emerald-700 border-emerald-200">Paid</span>
                                @elseif ($paySt === 'refunded')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-stone-100 text-ink-muted border-border-subtle">Refunded</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border bg-amber-50 text-amber-800 border-amber-200">{{ ucfirst($paySt) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusClass }}">
                                    {{ ucfirst($st) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="px-2.5 py-1 rounded-lg border border-border-subtle bg-white text-[11px] font-semibold text-ink hover:border-plum hover:text-plum">
                                        Details
                                    </a>

                                    <button type="button"
                                            onclick="openTrackingModal({{ $order->id }}, @js($order->order_number ?? $order->id), @js($order->courier_name), @js($order->tracking_number))"
                                            class="px-2.5 py-1 rounded-lg border border-sky-200 bg-sky-50/60 text-[11px] font-semibold text-sky-700 hover:bg-sky-100 cursor-pointer">
                                        Tracking
                                    </button>

                                    @if (! $order->courier_order_id && ! in_array($st, ['cancelled', 'delivered', 'returned'], true))
                                        <form action="{{ route('admin.orders.shiprocket.create', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" title="Create Shiprocket Shipment"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-purple-200 bg-purple-50/70 text-[11px] font-semibold text-purple-700 hover:bg-purple-100 cursor-pointer">
                                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/>
                                                    <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>
                                                    <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/>
                                                    <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>
                                                </svg>
                                                <span>Shiprocket</span>
                                            </button>
                                        </form>
                                    @elseif ($order->courier_order_id)
                                        <span title="Shiprocket Order ID: {{ $order->courier_order_id }}"
                                              class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-purple-200 bg-purple-50/40 text-[11px] font-semibold text-purple-700">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>Shiprocket</span>
                                        </span>
                                    @endif

                                    @if ($nextAction)
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="order_status" value="{{ $nextAction['status'] }}">
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg border border-emerald-200 bg-emerald-50/60 text-[11px] font-semibold text-emerald-700 hover:bg-emerald-100 cursor-pointer">
                                                &check; {{ $nextAction['label'] }}
                                            </button>
                                        </form>
                                    @endif

                                    @if (! in_array($st, ['cancelled', 'delivered', 'returned'], true))
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this order?')">
                                            @csrf
                                            <input type="hidden" name="order_status" value="cancelled">
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg border border-rose-200 bg-rose-50/60 text-[11px] font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                Cancel
                                            </button>
                                        </form>
                                    @elseif ($st === 'delivered')
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Mark this order as returned?')">
                                            @csrf
                                            <input type="hidden" name="order_status" value="returned">
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg border border-border-subtle bg-canvas text-[11px] font-semibold text-ink-muted hover:text-ink cursor-pointer">
                                                Return
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center">
                                <div class="max-w-xs mx-auto space-y-1.5">
                                    <p class="font-serif text-base font-semibold text-ink">No Orders Found</p>
                                    <p class="text-xs text-ink-muted">No orders match this view or search query.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    {{-- Order Tracking Modal --}}
    <div id="order-tracking-modal" class="hidden fixed inset-0 z-50 bg-ink/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-surface border border-border-subtle rounded-2xl w-full max-w-md p-6 space-y-4 shadow-[0_12px_40px_-10px_rgba(35,24,28,0.25)]">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h3 class="font-serif text-lg font-semibold text-ink">Order Tracking &mdash; <span id="trk-order-num"></span></h3>
                <button type="button" onclick="document.getElementById('order-tracking-modal').classList.add('hidden')" class="text-xl text-ink-muted hover:text-ink cursor-pointer">&times;</button>
            </div>

            <form id="order-tracking-form" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-muted mb-1">Courier Name</label>
                    <input id="trk-courier" type="text" name="courier_name" placeholder="e.g. Delhivery, Bluedart, Shiprocket"
                           class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-muted mb-1">Tracking Number / AWB</label>
                    <input id="trk-number" type="text" name="tracking_number" placeholder="Enter AWB or tracking code"
                           class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm font-mono text-ink focus:border-plum focus:outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="document.getElementById('order-tracking-modal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold text-ink-muted cursor-pointer">Close</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-plum text-white text-xs font-semibold cursor-pointer">Save Tracking</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openTrackingModal(id, orderNum, courier, trackingNo) {
            document.getElementById('order-tracking-form').action = '/admin/orders/' + id + '/tracking';
            document.getElementById('trk-order-num').textContent = orderNum;
            document.getElementById('trk-courier').value = courier || '';
            document.getElementById('trk-number').value = trackingNo || '';
            document.getElementById('order-tracking-modal').classList.remove('hidden');
        }
    </script>
@endsection
