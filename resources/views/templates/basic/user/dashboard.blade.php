@extends('Template::layouts.user')

@section('panel')
    @php
        $currentUser = $user ?? auth()->user();
        $stats = is_array($order ?? null) ? $order : [];
        $recentOrders = $latestOrders ?? ($orders ?? collect());
        $addressesRoute = Route::has('user.addresses') ? route('user.addresses') : (Route::has('user.shipping.address') ? route('user.shipping.address') : '#');

        $defaultAddressModel = $defaultAddress ?? ($currentUser?->addresses()->where('is_default', true)->first() ?? $currentUser?->addresses()->first());
        $fallbackAddress = is_array($currentUser?->default_shipping_address) ? $currentUser->default_shipping_address : [];
    @endphp

    {{-- Welcome Banner --}}
    <div class="tsb-card mb-4" style="background: linear-gradient(125deg, #590018 0%, #78051F 65%, #8E122E 100%); color: #FFFFFF;">
        <div class="tsb-card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="tsb-eyebrow" style="color: #F3D58D;">@lang('Welcome Back')</span>
                <h1 class="tsb-serif mb-1" style="font-size: 2.15rem; font-weight: 600; color: #FFFFFF;">
                    {{ $currentUser?->name ?? ($currentUser?->fullname ?? __('Valued Member')) }}
                </h1>
                <p class="mb-0" style="color: rgba(255, 245, 243, 0.85); font-size: 0.94rem;">
                    @lang('Manage your orders, track deliveries, and curate your saved addresses.')
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('user.orders.all') }}" class="tsb-btn-gold" style="background: rgba(212, 161, 62, 0.22); color: #FFF5F3; border-color: #D4A13E;">
                    <i class="las la-shopping-bag"></i> @lang('View Orders')
                </a>
                <a href="{{ route('home') }}" class="tsb-btn-outline" style="background: rgba(255,255,255,0.1); color: #FFFFFF; border-color: rgba(255,255,255,0.35);">
                    <i class="las la-store"></i> @lang('Continue Shopping')
                </a>
            </div>
        </div>
    </div>

    {{-- Luxury Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.all') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-layer-group"></i></span>
                <div class="tsb-stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Total Orders')</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.pending') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-clock"></i></span>
                <div class="tsb-stat-value">{{ $stats['pending'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Pending')</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.processing') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-cog"></i></span>
                <div class="tsb-stat-value">{{ $stats['processing'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Processing')</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.dispatched') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-shipping-fast"></i></span>
                <div class="tsb-stat-value">{{ $stats['dispatched'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Dispatched')</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.completed') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-check-circle"></i></span>
                <div class="tsb-stat-value">{{ $stats['delivered'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Delivered')</div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('user.orders.canceled') }}" class="tsb-stat-card">
                <span class="tsb-stat-icon"><i class="las la-times-circle"></i></span>
                <div class="tsb-stat-value">{{ $stats['canceled'] ?? 0 }}</div>
                <div class="tsb-stat-label">@lang('Canceled')</div>
            </a>
        </div>
    </div>

    {{-- Profile Summary & Default Address --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="tsb-card h-100">
                <div class="tsb-card-header">
                    <h2 class="tsb-card-title">@lang('Profile Summary')</h2>
                    <a href="{{ route('user.profile.setting') }}" class="tsb-btn-outline py-1 px-3">
                        <i class="las la-pen"></i> @lang('Edit')
                    </a>
                </div>
                <div class="tsb-card-body">
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between gap-2 border-bottom pb-2" style="border-color: var(--tsb-border) !important;">
                            <span class="text-muted small text-uppercase">@lang('Name')</span>
                            <span class="fw-semibold text-end">{{ $currentUser?->name ?? ($currentUser?->fullname ?? '—') }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2 border-bottom pb-2" style="border-color: var(--tsb-border) !important;">
                            <span class="text-muted small text-uppercase">@lang('Email')</span>
                            <span class="fw-medium text-end">{{ $currentUser?->email ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted small text-uppercase">@lang('Mobile')</span>
                            <span class="fw-medium text-end">{{ $currentUser?->phone ?? ($currentUser?->mobileNumber ?? '—') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="tsb-card h-100">
                <div class="tsb-card-header">
                    <h2 class="tsb-card-title">@lang('Default Address')</h2>
                    <a href="{{ $addressesRoute }}" class="tsb-btn-outline py-1 px-3">
                        <i class="las la-map-marker-alt"></i> @lang('Manage')
                    </a>
                </div>
                <div class="tsb-card-body">
                    @if ($defaultAddressModel)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="tsb-badge tsb-badge--gold">{{ $defaultAddressModel->label ?: __('Default') }}</span>
                            <span class="fw-semibold">{{ $defaultAddressModel->name }}</span>
                        </div>
                        <p class="mb-1 text-muted small">
                            {{ $defaultAddressModel->address }}, {{ $defaultAddressModel->city }}, {{ $defaultAddressModel->state }} {{ $defaultAddressModel->zip }}
                        </p>
                        <p class="mb-0 small">
                            @if ($defaultAddressModel->phone)
                                <span class="me-3"><i class="las la-phone text-muted"></i> {{ $defaultAddressModel->phone }}</span>
                            @endif
                            <span>{{ $defaultAddressModel->country ?: 'India' }}</span>
                        </p>
                    @elseif (!empty($fallbackAddress))
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="tsb-badge tsb-badge--gold">@lang('Default')</span>
                            <span class="fw-semibold">{{ $fallbackAddress['name'] ?? ($currentUser?->name ?? '') }}</span>
                        </div>
                        <p class="mb-1 text-muted small">
                            {{ $fallbackAddress['address'] ?? '' }}
                            @if (!empty($fallbackAddress['city'])), {{ $fallbackAddress['city'] }} @endif
                            @if (!empty($fallbackAddress['state'])), {{ $fallbackAddress['state'] }} @endif
                            {{ $fallbackAddress['zip'] ?? '' }}
                        </p>
                        @if (!empty($fallbackAddress['phone']))
                            <p class="mb-0 small"><i class="las la-phone text-muted"></i> {{ $fallbackAddress['phone'] }}</p>
                        @endif
                    @else
                        <div class="text-muted small py-2">
                            @lang('No default shipping address saved yet.')
                            <a href="{{ $addressesRoute }}" class="text-decoration-underline ms-1" style="color: var(--tsb-burgundy);">@lang('Add one now')</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="tsb-card">
        <div class="tsb-card-header">
            <h2 class="tsb-card-title">@lang('Recent Orders')</h2>
            <a href="{{ route('user.orders.all') }}" class="tsb-btn-outline py-1 px-3">
                @lang('View All') <i class="las la-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive d-none d-md-block">
            <table class="tsb-table">
                <thead>
                    <tr>
                        <th>@lang('Order')</th>
                        <th>@lang('Date')</th>
                        <th>@lang('Total')</th>
                        <th>@lang('Payment')</th>
                        <th>@lang('Delivery Status')</th>
                        <th class="text-end">@lang('Action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $o)
                        @php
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
                            <td class="fw-semibold" style="color: var(--tsb-maroon);">#{{ $o->order_number }}</td>
                            <td class="text-muted">{{ $o->created_at ? $o->created_at->format('d M, Y') : '—' }}</td>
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="las la-shopping-bag d-block mb-2" style="font-size: 2rem; color: var(--tsb-gold);"></i>
                                @lang('You have not placed any orders yet.')
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none tsb-mobile-orders">
            @forelse ($recentOrders as $o)
                @php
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
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="fw-semibold" style="color: var(--tsb-maroon);">#{{ $o->order_number }}</div>
                            <div class="small text-muted">{{ $o->created_at ? $o->created_at->format('d M, Y') : '—' }}</div>
                        </div>
                        <div class="fw-semibold text-end" style="color: var(--tsb-ink);">{{ showAmount($o->total_amount ?? 0) }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="tsb-badge {{ $payBadgeClass }}">{{ ucfirst($payStatus) }}</span>
                        <span class="tsb-badge {{ $ordBadgeClass }}">{{ ucfirst($ordStatus) }}</span>
                    </div>
                    <a href="{{ $detailsUrl }}" class="tsb-btn-outline w-100">
                        @lang('View Details')
                    </a>
                </div>
            @empty
                <div class="text-center py-5 px-3 text-muted">
                    <i class="las la-shopping-bag d-block mb-2" style="font-size: 2rem; color: var(--tsb-gold);"></i>
                    @lang('You have not placed any orders yet.')
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('style')
    <style>
        .tsb-stat-card {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background: #FFFAF8;
            border: 1px solid var(--tsb-border);
            border-radius: 14px;
            padding: 1.15rem 1rem;
            text-decoration: none;
            color: var(--tsb-ink);
            box-shadow: 0 6px 18px rgba(89, 0, 24, 0.04);
            transition: all 0.2s ease;
            height: 100%;
        }

        .tsb-stat-card:hover {
            transform: translateY(-2px);
            border-color: var(--tsb-gold);
            box-shadow: 0 10px 24px rgba(89, 0, 24, 0.09);
            color: var(--tsb-maroon);
        }

        .tsb-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--tsb-blush);
            color: var(--tsb-burgundy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.75rem;
            border: 1px solid rgba(212, 161, 62, 0.3);
        }

        .tsb-stat-value {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.85rem;
            font-weight: 700;
            line-height: 1;
            color: var(--tsb-maroon);
            margin-bottom: 0.25rem;
        }

        .tsb-stat-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--tsb-muted);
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
