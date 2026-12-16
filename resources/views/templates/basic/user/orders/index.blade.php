@extends('Template::layouts.user')

@section('panel')
    {{-- Status Filter Pills --}}
    <div class="tsb-filter-pills mb-4">
        <a href="{{ route('user.orders.all') }}" class="tsb-pill {{ request()->routeIs('user.orders.all') ? 'active' : '' }}">
            @lang('All')
        </a>
        <a href="{{ route('user.orders.pending') }}" class="tsb-pill {{ request()->routeIs('user.orders.pending') ? 'active' : '' }}">
            @lang('Pending')
        </a>
        <a href="{{ route('user.orders.processing') }}" class="tsb-pill {{ request()->routeIs('user.orders.processing') ? 'active' : '' }}">
            @lang('Processing')
        </a>
        <a href="{{ route('user.orders.dispatched') }}" class="tsb-pill {{ request()->routeIs('user.orders.dispatched') ? 'active' : '' }}">
            @lang('Dispatched')
        </a>
        <a href="{{ route('user.orders.completed') }}" class="tsb-pill {{ request()->routeIs('user.orders.completed') ? 'active' : '' }}">
            @lang('Delivered')
        </a>
        <a href="{{ route('user.orders.canceled') }}" class="tsb-pill {{ request()->routeIs('user.orders.canceled') ? 'active' : '' }}">
            @lang('Canceled')
        </a>
    </div>

    {{-- Orders List Card --}}
    <div class="tsb-card">
        <div class="table-responsive d-none d-md-block">
            <table class="tsb-table">
                <thead>
                    <tr>
                        <th>@lang('Order #')</th>
                        <th>@lang('Date')</th>
                        <th>@lang('Items')</th>
                        <th>@lang('Total')</th>
                        <th>@lang('Payment')</th>
                        <th>@lang('Status')</th>
                        <th class="text-end">@lang('Action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $o)
                        @php
                            $itemCount = $o->items?->sum('quantity') ?? ($o->orderDetail?->sum('quantity') ?? 0);
                            $payStatus = strtolower((string) ($o->payment_status ?? 'pending'));
                            $payBadgeClass = match ($payStatus) {
                                'paid', 'success', 'completed' => 'tsb-badge--success',
                                'failed', 'refunded' => 'tsb-badge--danger',
                                default => 'tsb-badge--warning',
                            };
                            $ordStatus = strtolower((string) ($o->order_status ?? 'pending'));
                            $ordBadgeClass = match ($ordStatus) {
                                'delivered', 'completed' => 'tsb-badge--success',
                                'dispatched', 'shipped' => 'tsb-badge--info',
                                'processing' => 'tsb-badge--gold',
                                'cancelled', 'canceled' => 'tsb-badge--danger',
                                default => 'tsb-badge--neutral',
                            };
                            $detailsUrl = Route::has('orders.details') ? route('orders.details', $o->order_number) : '#';
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold" style="color: var(--tsb-maroon);">#{{ $o->order_number }}</div>
                                @if (!empty($o->tracking_number))
                                    <div class="small text-muted">
                                        <i class="las la-truck"></i> {{ $o->courier_name ?? __('Tracking') }}: {{ $o->tracking_number }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-muted">{{ $o->created_at ? $o->created_at->format('d M, Y') : '—' }}</td>
                            <td>{{ $itemCount }} {{ Str::plural(__('item'), $itemCount) }}</td>
                            <td class="fw-semibold">{{ showAmount($o->total_amount ?? 0) }}</td>
                            <td><span class="tsb-badge {{ $payBadgeClass }}">{{ ucfirst($payStatus) }}</span></td>
                            <td><span class="tsb-badge {{ $ordBadgeClass }}">{{ ucfirst($ordStatus) }}</span></td>
                            <td class="text-end">
                                <a href="{{ $detailsUrl }}" class="tsb-btn-outline py-1 px-3">
                                    @lang('View Details')
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="las la-box-open d-block mb-2" style="font-size: 2.2rem; color: var(--tsb-gold);"></i>
                                <div class="mb-2">@lang('No orders found in this category.')</div>
                                <a href="{{ route('home') }}" class="tsb-btn-primary mt-2">@lang('Explore Boutique')</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none tsb-mobile-orders">
            @forelse ($orders as $o)
                @php
                    $itemCount = $o->items?->sum('quantity') ?? ($o->orderDetail?->sum('quantity') ?? 0);
                    $payStatus = strtolower((string) ($o->payment_status ?? 'pending'));
                    $payBadgeClass = match ($payStatus) {
                        'paid', 'success', 'completed' => 'tsb-badge--success',
                        'failed', 'refunded' => 'tsb-badge--danger',
                        default => 'tsb-badge--warning',
                    };
                    $ordStatus = strtolower((string) ($o->order_status ?? 'pending'));
                    $ordBadgeClass = match ($ordStatus) {
                        'delivered', 'completed' => 'tsb-badge--success',
                        'dispatched', 'shipped' => 'tsb-badge--info',
                        'processing' => 'tsb-badge--gold',
                        'cancelled', 'canceled' => 'tsb-badge--danger',
                        default => 'tsb-badge--neutral',
                    };
                    $detailsUrl = Route::has('orders.details') ? route('orders.details', $o->order_number) : '#';
                @endphp
                <div class="tsb-mobile-order-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="fw-semibold" style="color: var(--tsb-maroon);">#{{ $o->order_number }}</div>
                            <div class="small text-muted">
                                {{ $o->created_at ? $o->created_at->format('d M, Y') : '—' }} &middot; {{ $itemCount }} {{ Str::plural(__('item'), $itemCount) }}
                            </div>
                        </div>
                        <div class="fw-semibold text-end" style="color: var(--tsb-ink);">{{ showAmount($o->total_amount ?? 0) }}</div>
                    </div>
                    @if (!empty($o->tracking_number))
                        <div class="small text-muted mb-2">
                            <i class="las la-truck"></i> {{ $o->courier_name ?? __('Tracking') }}: {{ $o->tracking_number }}
                        </div>
                    @endif
                    <div class="d-flex flex-wrap gap-2 mb-3 mt-2">
                        <span class="tsb-badge {{ $payBadgeClass }}">{{ ucfirst($payStatus) }}</span>
                        <span class="tsb-badge {{ $ordBadgeClass }}">{{ ucfirst($ordStatus) }}</span>
                    </div>
                    <a href="{{ $detailsUrl }}" class="tsb-btn-outline w-100">
                        @lang('View Details')
                    </a>
                </div>
            @empty
                <div class="text-center py-5 px-3 text-muted">
                    <i class="las la-box-open d-block mb-2" style="font-size: 2.2rem; color: var(--tsb-gold);"></i>
                    <div class="mb-2">@lang('No orders found in this category.')</div>
                    <a href="{{ route('home') }}" class="tsb-btn-primary mt-2">@lang('Explore Boutique')</a>
                </div>
            @endforelse
        </div>
    </div>

    @if (method_exists($orders, 'hasPages') && $orders->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ function_exists('paginateLinks') ? paginateLinks($orders) : $orders->links() }}
        </div>
    @endif
@endsection

@push('style')
    <style>
        .tsb-filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .tsb-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.5rem 1.15rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--tsb-muted);
            background: #FFFAF8;
            border: 1px solid var(--tsb-border);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .tsb-pill:hover {
            border-color: var(--tsb-burgundy);
            color: var(--tsb-burgundy);
            background: var(--tsb-blush);
        }

        .tsb-pill.active {
            background: linear-gradient(135deg, var(--tsb-burgundy) 0%, var(--tsb-maroon) 100%);
            border-color: var(--tsb-maroon);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(89, 0, 24, 0.18);
        }

        .tsb-mobile-order-card {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid rgba(120, 5, 31, 0.08);
        }

        .tsb-mobile-order-card:last-child {
            border-bottom: none;
        }
    </style>
@endpush
