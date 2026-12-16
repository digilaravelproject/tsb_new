@extends($activeTemplate . 'layouts.' . ($layout ?? 'user'))

@php
    $layout = $layout ?? 'user';
    $sectionName = $layout == 'user' ? 'panel' : 'content';

    $ordStatus = strtolower((string) ($order->order_status ?? 'pending'));
    $isCancelled = in_array($ordStatus, ['cancelled', 'canceled'], true);

    $steps = [
        'pending' => ['label' => __('Order Placed'), 'icon' => 'la-receipt'],
        'processing' => ['label' => __('Processing'), 'icon' => 'la-gem'],
        'dispatched' => ['label' => __('Dispatched'), 'icon' => 'la-shipping-fast'],
        'delivered' => ['label' => __('Delivered'), 'icon' => 'la-check-circle'],
    ];
    $stepOrder = ['pending' => 1, 'processing' => 2, 'dispatched' => 3, 'shipped' => 3, 'delivered' => 4, 'completed' => 4];
    $currentStepIndex = $stepOrder[$ordStatus] ?? 1;

    $payStatus = strtolower((string) ($order->payment_status ?? 'pending'));
    $payBadgeClass = match ($payStatus) {
        'paid', 'success', 'completed' => 'tsb-badge--success',
        'failed', 'refunded' => 'tsb-badge--danger',
        default => 'tsb-badge--warning',
    };
    $ordBadgeClass = match ($ordStatus) {
        'delivered', 'completed' => 'tsb-badge--success',
        'dispatched', 'shipped' => 'tsb-badge--info',
        'processing' => 'tsb-badge--gold',
        'cancelled', 'canceled' => 'tsb-badge--danger',
        default => 'tsb-badge--neutral',
    };

    $courierName = $order->courier_name ?? ($order->courier_service ?? null);
    $trackingNumber = $order->tracking_number ?? null;

    $orderItems = $order->items ?? ($order->orderDetail ?? collect());
    $subtotal = $order->subtotal ?? $orderItems->sum(fn ($item) => ($item->unit_price ?? $item->price ?? 0) * ($item->quantity ?? 1));
    $discountAmount = (float) ($order->discount_amount ?? 0);
    $shippingCharge = (float) ($order->shipping_charge ?? 0);

    $rawAddr = $order->shipping_address ?? [];
    $addr = is_array($rawAddr) ? $rawAddr : (is_object($rawAddr) ? (array) $rawAddr : []);
    $addrName = $addr['name'] ?? trim(($addr['firstname'] ?? '') . ' ' . ($addr['lastname'] ?? ''));
@endphp

@section($sectionName)
    @if ($layout != 'user')
        <div class="container py-5">
    @endif

    {{-- Order Header --}}
    <div class="tsb-card mb-4">
        <div class="tsb-card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                    <h2 class="tsb-serif mb-0" style="font-size: 1.85rem; font-weight: 600; color: var(--tsb-maroon);">
                        @lang('Order') #{{ $order->order_number }}
                    </h2>
                    <span class="tsb-badge {{ $payBadgeClass }}">{{ __('Payment: ') . ucfirst($payStatus) }}</span>
                    <span class="tsb-badge {{ $ordBadgeClass }}">{{ ucfirst($ordStatus) }}</span>
                </div>
                <p class="mb-0 text-muted small">
                    @lang('Placed on') {{ $order->created_at ? $order->created_at->format('d F, Y \a\t h:i A') : '—' }}
                </p>
            </div>
            <div>
                <a href="{{ route('user.orders.all') }}" class="tsb-btn-outline">
                    <i class="las la-arrow-left"></i> @lang('Back to Orders')
                </a>
            </div>
        </div>
    </div>

    {{-- Order Timeline --}}
    <div class="tsb-card mb-4">
        <div class="tsb-card-header">
            <h3 class="tsb-card-title">@lang('Order Timeline')</h3>
        </div>
        <div class="tsb-card-body">
            @if ($isCancelled)
                <div class="tsb-alert tsb-alert--danger mb-0">
                    <i class="las la-times-circle"></i>
                    <div>
                        <strong>@lang('Order Cancelled')</strong>
                        <div class="small">@lang('This order has been cancelled. If you made a payment, any eligible refund will be processed to your original payment method.')</div>
                    </div>
                </div>
            @else
                <div class="tsb-timeline">
                    @php $idx = 0; @endphp
                    @foreach ($steps as $stepKey => $step)
                        @php
                            $idx++;
                            $isDone = $currentStepIndex >= $idx;
                            $isCurrent = $currentStepIndex === $idx;
                        @endphp
                        <div class="tsb-timeline-step {{ $isDone ? 'is-done' : '' }} {{ $isCurrent ? 'is-current' : '' }}">
                            <div class="tsb-timeline-dot">
                                <i class="las {{ $step['icon'] }}"></i>
                            </div>
                            <div class="tsb-timeline-label">{{ $step['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Itemized Products --}}
    <div class="tsb-card mb-4">
        <div class="tsb-card-header">
            <h3 class="tsb-card-title">@lang('Order Items')</h3>
            <span class="text-muted small">{{ $orderItems->sum('quantity') }} {{ Str::plural(__('item'), $orderItems->sum('quantity')) }}</span>
        </div>
        <div class="table-responsive">
            <table class="tsb-table tsb-order-items-table">
                <thead>
                    <tr>
                        <th>@lang('Product')</th>
                        <th>@lang('Price')</th>
                        <th>@lang('Qty')</th>
                        <th class="text-end">@lang('Total')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orderItems as $item)
                        @php
                            $unitPrice = $item->unit_price ?? ($item->price ?? 0);
                            $lineTotal = $item->total_price ?? ($unitPrice * ($item->quantity ?? 1));
                            $productName = $item->product_name ?? (@$item->product->name ?? __('Product'));
                            $mainImage = ($item->productVariant && @$item->productVariant->main_image_id)
                                ? $item->productVariant->mainImage(true)
                                : (@$item->product ? $item->product->mainImage(true) : getImage(null));
                            $variantDetails = is_array($item->variant_details ?? null) ? $item->variant_details : [];
                        @endphp
                        <tr>
                            <td class="tsb-order-item-product">
                                <div class="d-flex align-items-start align-items-sm-center gap-3">
                                    <img src="{{ $mainImage }}" alt="{{ $productName }}" class="tsb-order-thumb">
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="fw-semibold text-break" style="color: var(--tsb-ink);">{{ $productName }}</div>
                                        @if (!empty($variantDetails))
                                            <div class="small text-muted text-break">
                                                @foreach ($variantDetails as $vKey => $vVal)
                                                    <span class="me-2">{{ ucfirst((string) $vKey) }}: {{ is_array($vVal) ? implode(', ', $vVal) : $vVal }}</span>
                                                @endforeach
                                            </div>
                                        @elseif (@$item->productVariant?->name)
                                            <div class="small text-muted text-break">{{ $item->productVariant->name }}</div>
                                        @endif
                                        @if (!empty($item->sku))
                                            <div class="small text-muted">@lang('SKU'): {{ $item->sku }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="@lang('Price')">{{ showAmount($unitPrice) }}</td>
                            <td data-label="@lang('Qty')">{{ $item->quantity }}</td>
                            <td class="text-end fw-semibold" data-label="@lang('Total')">{{ showAmount($lineTotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column: Delivery & Shiprocket Tracking + Shipping Address --}}
        <div class="col-lg-6">
            @if ($courierName || $trackingNumber || !empty($order->courier_shipment_id))
                <div class="tsb-card mb-4">
                    <div class="tsb-card-header">
                        <h3 class="tsb-card-title">@lang('Delivery & Tracking')</h3>
                        <span class="tsb-badge tsb-badge--gold"><i class="las la-shipping-fast"></i> @lang('Shipment')</span>
                    </div>
                    <div class="tsb-card-body">
                        <div class="d-flex flex-column gap-2">
                            @if ($courierName)
                                <div class="d-flex justify-content-between gap-2 border-bottom pb-2" style="border-color: var(--tsb-border) !important;">
                                    <span class="text-muted small text-uppercase">@lang('Courier Partner')</span>
                                    <span class="fw-semibold">{{ $courierName }}</span>
                                </div>
                            @endif
                            @if ($trackingNumber)
                                <div class="d-flex justify-content-between gap-2 border-bottom pb-2" style="border-color: var(--tsb-border) !important;">
                                    <span class="text-muted small text-uppercase">@lang('Tracking Number')</span>
                                    <span class="fw-semibold" style="color: var(--tsb-burgundy);">{{ $trackingNumber }}</span>
                                </div>
                            @endif
                            @if (!empty($order->courier_shipment_id))
                                <div class="d-flex justify-content-between gap-2">
                                    <span class="text-muted small text-uppercase">@lang('Shipment ID')</span>
                                    <span class="fw-medium">{{ $order->courier_shipment_id }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="tsb-card">
                <div class="tsb-card-header">
                    <h3 class="tsb-card-title">@lang('Shipping Address')</h3>
                </div>
                <div class="tsb-card-body">
                    @if (!empty($addr))
                        <div class="fw-semibold mb-1" style="font-size: 1rem;">{{ $addrName ?: ($order->customer_name ?? '—') }}</div>
                        <p class="mb-2 text-muted small">
                            {{ $addr['address'] ?? '' }}<br>
                            {{ $addr['city'] ?? '' }}@if(!empty($addr['city']) && !empty($addr['state'])), @endif{{ $addr['state'] ?? '' }} {{ $addr['zip'] ?? '' }}<br>
                            {{ $addr['country'] ?? 'India' }}
                        </p>
                        @if (!empty($addr['phone']) || !empty($order->customer_phone))
                            <div class="small"><i class="las la-phone text-muted me-1"></i> {{ $addr['phone'] ?? $order->customer_phone }}</div>
                        @endif
                        @if (!empty($addr['email']) || !empty($order->customer_email))
                            <div class="small"><i class="las la-envelope text-muted me-1"></i> {{ $addr['email'] ?? $order->customer_email }}</div>
                        @endif
                    @else
                        <p class="mb-0 text-muted small">@lang('No shipping address recorded for this order.')</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Payment & Price Breakdown --}}
        <div class="col-lg-6">
            <div class="tsb-card mb-4">
                <div class="tsb-card-header">
                    <h3 class="tsb-card-title">@lang('Payment Information')</h3>
                </div>
                <div class="tsb-card-body">
                    <div class="d-flex justify-content-between gap-2 border-bottom pb-2 mb-2" style="border-color: var(--tsb-border) !important;">
                        <span class="text-muted small text-uppercase">@lang('Payment Method')</span>
                        <span class="fw-semibold text-uppercase">
                            @if ($order->is_cod)
                                @lang('Cash On Delivery')
                            @else
                                {{ $order->payment_method ? str_replace('_', ' ', $order->payment_method) : __('Online Payment') }}
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span class="text-muted small text-uppercase">@lang('Payment Status')</span>
                        <span class="tsb-badge {{ $payBadgeClass }}">{{ ucfirst($payStatus) }}</span>
                    </div>
                </div>
            </div>

            <div class="tsb-card">
                <div class="tsb-card-header">
                    <h3 class="tsb-card-title">@lang('Price Breakdown')</h3>
                </div>
                <div class="tsb-card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">@lang('Subtotal')</span>
                        <span class="fw-medium">{{ showAmount($subtotal) }}</span>
                    </div>

                    @if ($discountAmount > 0)
                        <div class="d-flex justify-content-between mb-2" style="color: #146C43;">
                            <span>
                                @lang('Discount')
                                @if (!empty($order->coupon_code))
                                    <span class="tsb-badge tsb-badge--gold ms-1">{{ $order->coupon_code }}</span>
                                @endif
                            </span>
                            <span>- {{ showAmount($discountAmount) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom" style="border-color: var(--tsb-border) !important;">
                        <span class="text-muted">@lang('Shipping')</span>
                        <span class="fw-medium">{{ $shippingCharge > 0 ? showAmount($shippingCharge) : __('Free') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="tsb-serif fw-semibold" style="font-size: 1.25rem; color: var(--tsb-maroon);">@lang('Grand Total')</span>
                        <span class="tsb-serif fw-bold" style="font-size: 1.5rem; color: var(--tsb-burgundy);">{{ showAmount($order->total_amount ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($layout != 'user')
        </div>
    @endif
@endsection

@push('style')
    <style>
        .tsb-order-thumb {
            width: 58px;
            height: 72px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--tsb-border);
            background: var(--tsb-blush);
            flex-shrink: 0;
        }

        .tsb-timeline {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            position: relative;
        }

        .tsb-timeline-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .tsb-timeline-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 22px;
            left: calc(50% + 26px);
            right: calc(-50% + 26px);
            height: 2px;
            background: rgba(120, 5, 31, 0.14);
        }

        .tsb-timeline-step.is-done:not(:last-child)::after {
            background: var(--tsb-gold);
        }

        .tsb-timeline-dot {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--tsb-ivory);
            border: 1.5px solid rgba(120, 5, 31, 0.2);
            color: var(--tsb-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.6rem;
            position: relative;
            z-index: 1;
        }

        .tsb-timeline-step.is-done .tsb-timeline-dot {
            background: var(--tsb-burgundy);
            border-color: var(--tsb-gold);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(120, 5, 31, 0.22);
        }

        .tsb-timeline-label {
            font-size: 0.84rem;
            font-weight: 500;
            color: var(--tsb-muted);
        }

        .tsb-timeline-step.is-done .tsb-timeline-label {
            color: var(--tsb-maroon);
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .tsb-order-items-table thead {
                display: none;
            }

            .tsb-order-items-table tbody tr {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0.75rem 0.5rem;
                padding: 1rem 1.15rem;
                border-bottom: 1px solid rgba(120, 5, 31, 0.08);
            }

            .tsb-order-items-table tbody tr:last-child {
                border-bottom: none;
            }

            .tsb-order-items-table td {
                padding: 0;
                border-bottom: none;
            }

            .tsb-order-items-table td.tsb-order-item-product {
                grid-column: 1 / -1;
            }

            .tsb-order-items-table td[data-label]::before {
                content: attr(data-label);
                display: block;
                font-size: 0.7rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: var(--tsb-muted);
                margin-bottom: 0.15rem;
            }

            .tsb-order-items-table td.text-end {
                text-align: right !important;
            }
        }

        @media (max-width: 575.98px) {
            .tsb-timeline {
                grid-template-columns: 1fr;
                gap: 0.9rem;
            }

            .tsb-timeline-step {
                flex-direction: row;
                text-align: left;
                gap: 0.85rem;
            }

            .tsb-timeline-step:not(:last-child)::after {
                display: none;
            }

            .tsb-timeline-dot {
                margin-bottom: 0;
            }
        }
    </style>
@endpush
