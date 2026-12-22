@extends('Template::layouts.master')

@push('style')
    <style>
        .tsb-checkout-wrap {
            background: #F4F5F7;
            min-height: 75vh;
            padding: 40px 0 72px;
        }

        .tsb-checkout-header {
            border-bottom: 1px solid #E5E7EB;
            padding-bottom: 20px;
            margin-bottom: 28px;
        }

        .tsb-checkout-title {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(1.85rem, 3vw, 2.35rem);
            font-weight: 700;
            color: #0B0D14;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .tsb-checkout-subtitle {
            color: #6B7280;
            font-size: 0.92rem;
            margin: 4px 0 0;
        }

        .tsb-guest-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #0B0D14;
            border: 1px solid #0B0D14;
            color: #FFFFFF;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
        }

        .tsb-guest-pill i {
            color: #B8F227;
        }

        .tsb-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(11, 13, 20, 0.04);
            padding: 26px;
        }

        @media (max-width: 575px) {
            .tsb-card {
                padding: 18px 16px;
            }
        }

        .tsb-card + .tsb-card {
            margin-top: 20px;
        }

        .tsb-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: #0B0D14;
            margin-bottom: 18px;
        }

        .tsb-section-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0B0D14;
            color: #B8F227;
            font-family: 'Inter', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tsb-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #0B0D14;
            margin-bottom: 6px;
        }

        .tsb-input {
            border: 1px solid #D1D5DB;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 0.92rem;
            color: #0B0D14;
            background: #FFFFFF;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .tsb-input:focus {
            border-color: #0B0D14;
            box-shadow: 0 0 0 3px rgba(184, 242, 39, 0.35);
            background: #FFFFFF;
            outline: none;
        }

        .tsb-input.is-invalid {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
            background: #FEF2F2;
        }

        .tsb-field-error {
            display: none;
            color: #b91c1c;
            font-size: 0.78rem;
            font-weight: 500;
            margin-top: 5px;
        }

        .tsb-input.is-invalid + .tsb-field-error {
            display: block;
        }

        .tsb-option-card {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 18px;
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            cursor: pointer;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }

        .tsb-option-card:hover {
            border-color: #0B0D14;
            background: #F9FAFB;
        }

        .tsb-option-card.is-selected {
            border-color: #0B0D14;
            background: #F4F6F0;
            box-shadow: 0 4px 14px rgba(11, 13, 20, 0.06);
        }

        .tsb-option-card input[type="radio"] {
            accent-color: #0B0D14;
            margin-top: 4px;
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .tsb-badge-gold {
            display: inline-block;
            background: #B8F227;
            color: #0B0D14;
            border: 1px solid #a7df1c;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
        }

        @media (min-width: 992px) {
            .tsb-summary-sticky {
                position: sticky;
                top: 90px;
            }
        }

        .tsb-item-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #ECEEF2;
        }

        .tsb-item-row:last-child {
            border-bottom: none;
        }

        .tsb-item-thumb {
            width: 56px;
            height: 68px;
            border-radius: 10px;
            object-fit: cover;
            object-position: top center;
            border: 1px solid #E5E7EB;
            background: #F4F5F7;
            flex-shrink: 0;
        }

        .tsb-coupon-box {
            display: flex;
            gap: 8px;
            margin: 16px 0;
        }

        #couponCodeInput {
            min-width: 0;
        }

        #applyCouponBtn {
            min-height: 44px;
        }

        .tsb-btn-outline {
            border: 1.5px solid #0B0D14;
            color: #FFFFFF;
            background: #0B0D14;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0 18px;
            transition: all 0.2s;
        }

        .tsb-btn-outline:hover {
            background: #B8F227;
            border-color: #B8F227;
            color: #0B0D14;
        }

        .tsb-btn-primary {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 15px 22px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            color: #0B0D14;
            background: #B8F227;
            box-shadow: 0 8px 20px rgba(184, 242, 39, 0.35);
            transition: transform 0.15s ease, background-color 0.2s ease, opacity 0.2s;
        }

        .tsb-btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            background: #a7df1c;
            color: #0B0D14;
        }

        .tsb-btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .tsb-totals-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.92rem;
            color: #374151;
            margin-bottom: 9px;
        }

        .tsb-free-ship-perk {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border-radius: 10px;
            background: #F4F6F0;
            border: 1px solid rgba(184, 242, 39, 0.65);
            color: #0B0D14;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .tsb-totals-grand {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0B0D14;
            padding-top: 12px;
            margin-top: 10px;
            border-top: 1.5px solid #E5E7EB;
        }

        .tsb-trust-strip {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed #D1D5DB;
            font-size: 0.78rem;
            color: #4B5563;
        }

        .tsb-trust-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tsb-trust-item i {
            color: #4d7c0f;
            font-size: 1rem;
        }

        .tsb-saved-addresses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
        }

        .tsb-saved-addr-card {
            border: 1.5px solid #E5E7EB;
            border-radius: 12px;
            padding: 14px;
            background: #FFFFFF;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .tsb-saved-addr-card:hover {
            border-color: #0B0D14;
            background: #F9FAFB;
        }

        .tsb-saved-addr-card.is-selected {
            border-color: #0B0D14;
            background: #F4F6F0;
            box-shadow: 0 4px 14px rgba(11, 13, 20, 0.08);
        }

        .tsb-new-addr-card {
            border-style: dashed;
            align-items: center;
            justify-content: center;
            min-height: 110px;
        }

        .tsb-addr-label-badge {
            display: inline-block;
            background: #0B0D14;
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .tsb-save-address-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #F4F5F7;
            border: 1px solid #E5E7EB;
            color: #0B0D14;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 999px;
            cursor: pointer;
            user-select: none;
        }

        .tsb-save-address-pill input[type="checkbox"] {
            accent-color: #0B0D14;
            width: 16px;
            height: 16px;
        }
    </style>
@endpush

@section('content')
    @php
        $currencySymbol = gs()->cur_sym;
        $defaultPayment = $razorpayEnabled ? 'razorpay' : ($codEnabled ? 'cod' : '');
    @endphp

    <section class="tsb-checkout-wrap">
        <div class="container">
            <div class="tsb-checkout-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h1 class="tsb-checkout-title">@lang('Express Checkout')</h1>
                    <p class="tsb-checkout-subtitle">@lang('Discreetly packed, securely delivered across India.')</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @guest
                        <span class="tsb-guest-pill">
                            <i class="las la-user-shield"></i> @lang('Guest Checkout Enabled')
                        </span>
                        <a href="{{ route('user.login') }}" class="text-decoration-underline small fw-semibold" style="color: #0B0D14;">
                            @lang('Have an account? Sign in')
                        </a>
                    @else
                        <span class="tsb-guest-pill">
                            <i class="las la-check-circle"></i> @lang('Signed in as') {{ auth()->user()->name ?? auth()->user()->email }}
                        </span>
                    @endguest
                </div>
            </div>

            <div id="checkoutErrorAlert" class="alert alert-danger d-none rounded-3 mb-4" role="alert"></div>

            <form id="singlePageCheckoutForm" novalidate>
                @csrf
                <input type="hidden" name="idempotency_key" id="idempotencyKeyInput" value="{{ $idempotencyKey }}">

                <div class="row g-4">
                    {{-- Left Column: Shipping + Payment --}}
                    <div class="col-lg-7">
                        <div class="tsb-card">
                            <h2 class="tsb-section-heading">
                                <span class="tsb-section-num">1</span>
                                <span>@lang('Contact & Delivery Details')</span>
                            </h2>

                            @auth
                                @if (isset($savedAddresses) && $savedAddresses->isNotEmpty())
                                    @php
                                        $activeAddressId = ($savedAddresses->firstWhere('is_default', true) ?? $savedAddresses->first())->id;
                                    @endphp
                                    <div class="mb-4">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="tsb-label mb-0">@lang('Saved Addresses')</span>
                                            <span class="small text-muted">@lang('Click to auto-fill delivery details')</span>
                                        </div>
                                        <div class="tsb-saved-addresses-grid" id="savedAddressesGrid">
                                            @foreach ($savedAddresses as $savedAddress)
                                                <button type="button"
                                                        class="tsb-saved-addr-card text-start {{ $savedAddress->id === $activeAddressId ? 'is-selected' : '' }}"
                                                        data-address-id="{{ $savedAddress->id }}"
                                                        data-name="{{ $savedAddress->name }}"
                                                        data-mobile="{{ $savedAddress->phone }}"
                                                        data-email="{{ $savedAddress->email ?? auth()->user()->email ?? '' }}"
                                                        data-address="{{ $savedAddress->address }}"
                                                        data-city="{{ $savedAddress->city }}"
                                                        data-state="{{ $savedAddress->state }}"
                                                        data-zip="{{ $savedAddress->zip }}">
                                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                        <span class="tsb-addr-label-badge">{{ $savedAddress->label ?: __('Address') }}</span>
                                                        @if ($savedAddress->is_default)
                                                            <span class="tsb-badge-gold">@lang('Default')</span>
                                                        @endif
                                                    </div>
                                                    <div class="fw-semibold" style="color: #0B0D14; font-size: 0.92rem;">{{ $savedAddress->name }}</div>
                                                    <div class="small text-muted mt-1" style="line-height: 1.35;">
                                                        {{ $savedAddress->address }}, {{ $savedAddress->city }}, {{ $savedAddress->state }} - {{ $savedAddress->zip }}
                                                    </div>
                                                    <div class="small mt-1" style="color: #374151;">
                                                        <i class="las la-phone"></i> {{ $savedAddress->phone }}
                                                    </div>
                                                </button>
                                            @endforeach

                                            <button type="button" class="tsb-saved-addr-card tsb-new-addr-card text-center" id="useNewAddressBtn">
                                                <div class="fw-semibold" style="color: #0B0D14;">
                                                    <i class="las la-plus-circle fs-5 d-block mb-1"></i>
                                                    @lang('+ Use New Address')
                                                </div>
                                                <div class="small text-muted mt-1">@lang('Enter a different delivery address')</div>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endauth

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="checkoutName" class="tsb-label">@lang('Full Name') <span class="text-danger">*</span></label>
                                    <input type="text" id="checkoutName" name="name" class="form-control tsb-input"
                                           value="{{ old('name', $prefill['name']) }}" placeholder="@lang('e.g. Ananya Sharma')" required>
                                    <div class="tsb-field-error"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="checkoutMobile" class="tsb-label">@lang('Mobile Number') <span class="text-danger">*</span></label>
                                    <input type="tel" id="checkoutMobile" name="mobile" class="form-control tsb-input"
                                           value="{{ old('mobile', $prefill['mobile']) }}" placeholder="@lang('10-digit mobile number')" required>
                                    <div class="tsb-field-error"></div>
                                </div>

                                <div class="col-12">
                                    <label for="checkoutEmail" class="tsb-label">@lang('Email Address') <span class="text-muted fw-normal">(@lang('Optional — for order updates'))</span></label>
                                    <input type="email" id="checkoutEmail" name="email" class="form-control tsb-input"
                                           value="{{ old('email', $prefill['email']) }}" placeholder="@lang('you@example.com')">
                                </div>

                                <div class="col-12">
                                    <label for="checkoutAddress" class="tsb-label">@lang('Full Address (House / Street / Landmark)') <span class="text-danger">*</span></label>
                                    <textarea id="checkoutAddress" name="address" rows="2" class="form-control tsb-input"
                                              placeholder="@lang('Flat / House No., Building, Street, Area')" required>{{ old('address', $prefill['address']) }}</textarea>
                                    <div class="tsb-field-error"></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="checkoutCity" class="tsb-label">@lang('City') <span class="text-danger">*</span></label>
                                    <input type="text" id="checkoutCity" name="city" class="form-control tsb-input"
                                           value="{{ old('city', $prefill['city']) }}" placeholder="@lang('City')" required>
                                    <div class="tsb-field-error"></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="checkoutState" class="tsb-label">@lang('State') <span class="text-danger">*</span></label>
                                    <input type="text" id="checkoutState" name="state" class="form-control tsb-input"
                                           value="{{ old('state', $prefill['state']) }}" placeholder="@lang('State')" required>
                                    <div class="tsb-field-error"></div>
                                </div>

                                <div class="col-md-4">
                                    <label for="checkoutZip" class="tsb-label">@lang('Pincode') <span class="text-danger">*</span></label>
                                    <input type="text" id="checkoutZip" name="zip" class="form-control tsb-input"
                                           value="{{ old('zip', $prefill['zip']) }}" placeholder="@lang('6-digit Pincode')" required>
                                    <div class="tsb-field-error"></div>
                                </div>
                            </div>

                            @auth
                                <div class="mt-3 pt-2">
                                    <label class="tsb-save-address-pill" for="saveAddressCheckbox">
                                        <input type="checkbox" id="saveAddressCheckbox" name="save_address" value="1"
                                               {{ (!isset($savedAddresses) || $savedAddresses->isEmpty()) ? 'checked' : '' }}>
                                        <span>@lang('Save this address to my account')</span>
                                    </label>
                                </div>
                            @endauth
                        </div>

                        @if ($selectedShippingMethod)
                            <input type="hidden" name="shipping_method_id" value="{{ $selectedShippingMethod->id }}">
                        @endif

                        <div class="tsb-card">
                            <h2 class="tsb-section-heading">
                                <span class="tsb-section-num">2</span>
                                <span>@lang('Payment Method')</span>
                            </h2>

                            @if (! $razorpayEnabled && ! $codEnabled)
                                <div class="alert alert-warning mb-0">
                                    @lang('No payment methods are currently enabled. Please contact support.')
                                </div>
                            @else
                                <div class="d-flex flex-column gap-3">
                                    @if ($razorpayEnabled)
                                        <label class="tsb-option-card payment-method-card {{ $defaultPayment === 'razorpay' ? 'is-selected' : '' }}">
                                            <input type="radio" name="payment_method" value="razorpay" {{ $defaultPayment === 'razorpay' ? 'checked' : '' }}>
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                                    <span class="fw-semibold" style="color: #0B0D14;">@lang('Pay Online via Razorpay')</span>
                                                    <span class="tsb-badge-gold">@lang('UPI • Cards • NetBanking • Wallets')</span>
                                                </div>
                                                <p class="small text-muted mb-0 mt-1">
                                                    @lang('Instant confirmation with 256-bit encrypted checkout.')
                                                </p>
                                            </div>
                                        </label>
                                    @endif

                                    @if ($codEnabled)
                                        <label class="tsb-option-card payment-method-card {{ $defaultPayment === 'cod' ? 'is-selected' : '' }}">
                                            <input type="radio" name="payment_method" value="cod" {{ $defaultPayment === 'cod' ? 'checked' : '' }}>
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                                    <span class="fw-semibold" style="color: #0B0D14;">@lang('Cash on Delivery (COD)')</span>
                                                    <span class="tsb-badge-gold">@lang('Pay at Doorstep')</span>
                                                </div>
                                                <p class="small text-muted mb-0 mt-1">
                                                    @lang('Pay in cash or UPI when your discreet parcel arrives.')
                                                </p>
                                            </div>
                                        </label>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Right Column: Sticky Order Summary --}}
                    <div class="col-lg-5">
                        <div class="tsb-card tsb-summary-sticky">
                            <h2 class="tsb-section-heading mb-3">
                                <span>@lang('Order Summary')</span>
                                <span class="ms-auto small fw-normal text-muted">({{ $cartItems->sum('quantity') }} @lang('items'))</span>
                            </h2>

                            <div class="mb-3" style="max-height: 280px; overflow-y: auto;">
                                @foreach ($cartItems as $item)
                                    @php
                                        $checkoutThumb = ($item->productVariant && !empty($item->productVariant->image))
                                            ? asset($item->productVariant->image)
                                            : ($item->product?->mainImage(true) ?? getImage($item->product->main_image));
                                    @endphp
                                    <div class="tsb-item-row">
                                        <img src="{{ $checkoutThumb }}" alt="{{ $item->product->name }}" class="tsb-item-thumb">
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <div class="fw-semibold text-truncate" style="color: #0B0D14; font-size: 0.92rem;">
                                                {{ $item->product->name }}
                                            </div>
                                            <div class="small text-muted">
                                                @if ($item->productVariant)
                                                    {{ $item->productVariant->name }} ·
                                                @endif
                                                @lang('Qty'): {{ $item->quantity }}
                                            </div>
                                        </div>
                                        <div class="fw-semibold flex-shrink-0 text-nowrap" style="color: #0B0D14; font-size: 0.92rem;">
                                            {{ $currencySymbol }}{{ number_format($item->lineTotal(), 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Coupon Code Box --}}
                            <div class="border-top border-bottom py-3 my-3" style="border-color: #ECEEF2 !important;">
                                <div id="couponAppliedBadge" class="d-flex align-items-center justify-content-between {{ $couponCode ? '' : 'd-none' }}">
                                    <span class="small fw-semibold" style="color: #0B0D14;">
                                        <i class="las la-tag" style="color: #4d7c0f;"></i>
                                        @lang('Coupon'): <strong id="appliedCouponCode">{{ $couponCode }}</strong>
                                    </span>
                                    <button type="button" id="removeCouponBtn" class="btn btn-link btn-sm text-danger p-0 text-decoration-none">
                                        @lang('Remove')
                                    </button>
                                </div>

                                <div id="couponInputGroup" class="tsb-coupon-box my-0 {{ $couponCode ? 'd-none' : '' }}">
                                    <input type="text" id="couponCodeInput" class="form-control tsb-input" placeholder="@lang('Have a coupon code?')">
                                    <button type="button" id="applyCouponBtn" class="tsb-btn-outline">@lang('Apply')</button>
                                </div>
                                <div id="couponMessage" class="small mt-2 d-none"></div>
                            </div>

                            {{-- Free Delivery Value Perk --}}
                            @if ($shippingCharge <= 0)
                                <div class="tsb-free-ship-perk">
                                    <i class="las la-shipping-fast fs-5" style="color: #4d7c0f;"></i>
                                    <span>@lang('Yay! You unlocked FREE Discreet Express Delivery')</span>
                                </div>
                            @endif

                            {{-- Price Breakdown --}}
                            <div>
                                <div class="tsb-totals-row">
                                    <span>@lang('Subtotal')</span>
                                    <span id="summarySubtotal">{{ $currencySymbol }}{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="tsb-totals-row {{ $discount > 0 ? '' : 'd-none' }}" id="summaryDiscountRow" style="color: #15803d;">
                                    <span>@lang('Discount')</span>
                                    <span id="summaryDiscount">-{{ $currencySymbol }}{{ number_format($discount, 2) }}</span>
                                </div>
                                <div class="tsb-totals-row">
                                    <span>@lang('Shipping')</span>
                                    <span id="summaryShipping">
                                        @if ($shippingCharge > 0)
                                            {{ $currencySymbol }}{{ number_format($shippingCharge, 2) }}
                                        @else
                                            <del class="text-muted me-1">{{ $currencySymbol }}99.00</del>
                                            <span class="fw-bold" style="color: #15803d;">@lang('FREE')</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="tsb-totals-grand">
                                    <span>@lang('Total')</span>
                                    <span id="summaryGrandTotal">{{ $currencySymbol }}{{ number_format($grandTotal, 2) }}</span>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" id="placeOrderBtn" class="tsb-btn-primary" @disabled(!$razorpayEnabled && !$codEnabled)>
                                    <span id="placeOrderBtnText">
                                        @if ($defaultPayment === 'razorpay')
                                            @lang('Pay Securely') {{ $currencySymbol }}{{ number_format($grandTotal, 2) }}
                                        @else
                                            @lang('Place COD Order') {{ $currencySymbol }}{{ number_format($grandTotal, 2) }}
                                        @endif
                                    </span>
                                </button>
                            </div>

                            <div class="tsb-trust-strip">
                                <div class="tsb-trust-item">
                                    <i class="las la-box"></i>
                                    <span>@lang('100% Discreet Packaging')</span>
                                </div>
                                <div class="tsb-trust-item">
                                    <i class="las la-lock"></i>
                                    <span>@lang('SSL Encrypted Checkout')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('script')
    @if ($razorpayEnabled)
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
    <script>
        (function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const currencySym = @json($currencySymbol);
            let currentSubtotal = {{ (float) $subtotal }};
            let currentDiscount = {{ (float) $discount }};
            const baseBogoDiscount = {{ (float) ($bogoDiscount ?? 0) }};
            let currentShipping = {{ (float) $shippingCharge }};

            const form = document.getElementById('singlePageCheckoutForm');
            const errorAlert = document.getElementById('checkoutErrorAlert');
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            const placeOrderBtnText = document.getElementById('placeOrderBtnText');

            function formatMoney(val) {
                return currencySym + Number(val || 0).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function getGrandTotal() {
                return Math.max(0, currentSubtotal - currentDiscount) + currentShipping;
            }

            function refreshTotalsUI() {
                const grandTotal = getGrandTotal();
                const discountRow = document.getElementById('summaryDiscountRow');
                const discountEl = document.getElementById('summaryDiscount');
                const shippingEl = document.getElementById('summaryShipping');
                const grandTotalEl = document.getElementById('summaryGrandTotal');

                if (currentDiscount > 0) {
                    discountRow.classList.remove('d-none');
                    discountEl.textContent = '-' + formatMoney(currentDiscount);
                } else {
                    discountRow.classList.add('d-none');
                }

                if (currentShipping > 0) {
                    shippingEl.textContent = formatMoney(currentShipping);
                } else {
                    shippingEl.innerHTML = '<del class="text-muted me-1">' + formatMoney(99) + '</del><span class="fw-bold" style="color: #15803d;">FREE</span>';
                }
                grandTotalEl.textContent = formatMoney(grandTotal);

                const selectedPayment = document.querySelector('input[name="payment_method"]:checked')?.value;
                if (selectedPayment === 'razorpay') {
                    placeOrderBtnText.textContent = 'Pay Securely ' + formatMoney(grandTotal);
                } else {
                    placeOrderBtnText.textContent = 'Place COD Order ' + formatMoney(grandTotal);
                }
            }

            function showError(msg) {
                errorAlert.textContent = msg;
                errorAlert.classList.remove('d-none');
                errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            function clearError() {
                errorAlert.classList.add('d-none');
                errorAlert.textContent = '';
            }

            function setButtonLoading(loading, label) {
                placeOrderBtn.disabled = loading;
                if (label) {
                    placeOrderBtnText.textContent = label;
                } else {
                    refreshTotalsUI();
                }
            }

            // Saved Address Selection
            const savedAddrCards = document.querySelectorAll('.tsb-saved-addr-card[data-address-id]');
            const useNewAddressBtn = document.getElementById('useNewAddressBtn');
            const shippingInputs = {
                name: document.getElementById('checkoutName'),
                mobile: document.getElementById('checkoutMobile'),
                email: document.getElementById('checkoutEmail'),
                address: document.getElementById('checkoutAddress'),
                city: document.getElementById('checkoutCity'),
                state: document.getElementById('checkoutState'),
                zip: document.getElementById('checkoutZip'),
            };

            function setFieldError(el, message) {
                if (!el) return;
                el.classList.add('is-invalid');
                const errEl = el.nextElementSibling;
                if (errEl && errEl.classList.contains('tsb-field-error')) {
                    errEl.textContent = message;
                }
            }

            function clearFieldError(el) {
                if (!el) return;
                el.classList.remove('is-invalid');
                const errEl = el.nextElementSibling;
                if (errEl && errEl.classList.contains('tsb-field-error')) {
                    errEl.textContent = '';
                }
                if (!form.querySelector('.tsb-input.is-invalid')) {
                    clearError();
                }
            }

            function clearAllFieldErrors() {
                Object.values(shippingInputs).forEach((el) => {
                    if (!el) return;
                    el.classList.remove('is-invalid');
                    const errEl = el.nextElementSibling;
                    if (errEl && errEl.classList.contains('tsb-field-error')) {
                        errEl.textContent = '';
                    }
                });
            }

            Object.values(shippingInputs).forEach((el) => {
                el?.addEventListener('input', () => clearFieldError(el));
                el?.addEventListener('change', () => clearFieldError(el));
            });

            savedAddrCards.forEach((card) => {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.tsb-saved-addr-card').forEach(c => c.classList.remove('is-selected'));
                    card.classList.add('is-selected');

                    if (shippingInputs.name) shippingInputs.name.value = card.dataset.name || '';
                    if (shippingInputs.mobile) shippingInputs.mobile.value = card.dataset.mobile || '';
                    if (shippingInputs.email) shippingInputs.email.value = card.dataset.email || '';
                    if (shippingInputs.address) shippingInputs.address.value = card.dataset.address || '';
                    if (shippingInputs.city) shippingInputs.city.value = card.dataset.city || '';
                    if (shippingInputs.state) shippingInputs.state.value = card.dataset.state || '';
                    if (shippingInputs.zip) shippingInputs.zip.value = card.dataset.zip || '';
                    clearAllFieldErrors();
                });
            });

            useNewAddressBtn?.addEventListener('click', () => {
                document.querySelectorAll('.tsb-saved-addr-card').forEach(c => c.classList.remove('is-selected'));
                useNewAddressBtn.classList.add('is-selected');

                Object.values(shippingInputs).forEach((el) => {
                    if (el) el.value = '';
                });
                clearAllFieldErrors();
                shippingInputs.name?.focus();
            });

            // Radio card active styling
            document.querySelectorAll('input[name="payment_method"]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('is-selected'));
                    radio.closest('.payment-method-card')?.classList.add('is-selected');
                    refreshTotalsUI();
                });
            });

            document.querySelectorAll('input[name="shipping_method_id"]').forEach((radio) => {
                radio.addEventListener('change', () => {
                    document.querySelectorAll('.shipping-method-card').forEach(c => c.classList.remove('is-selected'));
                    radio.closest('.shipping-method-card')?.classList.add('is-selected');
                    currentShipping = parseFloat(radio.dataset.charge || '0');
                    refreshTotalsUI();
                });
            });

            // Coupon Apply / Remove
            const applyCouponBtn = document.getElementById('applyCouponBtn');
            const removeCouponBtn = document.getElementById('removeCouponBtn');
            const couponInput = document.getElementById('couponCodeInput');
            const couponMessage = document.getElementById('couponMessage');
            const couponAppliedBadge = document.getElementById('couponAppliedBadge');
            const couponInputGroup = document.getElementById('couponInputGroup');
            const appliedCouponCodeEl = document.getElementById('appliedCouponCode');

            function showCouponMsg(text, isSuccess) {
                couponMessage.textContent = text;
                couponMessage.className = 'small mt-2 ' + (isSuccess ? 'text-success' : 'text-danger');
                couponMessage.classList.remove('d-none');
            }

            applyCouponBtn?.addEventListener('click', async () => {
                const code = (couponInput.value || '').trim();
                if (!code) {
                    showCouponMsg('Please enter a coupon code.', false);
                    return;
                }

                const originalBtnText = applyCouponBtn.textContent;
                applyCouponBtn.disabled = true;
                applyCouponBtn.textContent = 'Applying...';
                try {
                    const res = await fetch(@json(route('cart.coupon.apply')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ coupon_code: code })
                    });
                    const data = await res.json();
                    const isOk = data.status === true || data.status === 'success';
                if (!res.ok || !isOk) {
                        const errMsg = data.message || Object.values(data.errors || {})[0]?.[0] || 'Invalid coupon code.';
                        showCouponMsg(errMsg, false);
                    } else {
                        currentDiscount = parseFloat(data.discount || 0);
                        appliedCouponCodeEl.textContent = code.toUpperCase();
                        couponAppliedBadge.classList.remove('d-none');
                        couponInputGroup.classList.add('d-none');
                        showCouponMsg(data.message || 'Coupon applied!', true);
                        refreshTotalsUI();
                    }
                } catch (err) {
                    showCouponMsg('Unable to apply coupon right now.', false);
                } finally {
                    applyCouponBtn.disabled = false;
                    applyCouponBtn.textContent = originalBtnText;
                }
            });

            removeCouponBtn?.addEventListener('click', async () => {
                removeCouponBtn.disabled = true;
                try {
                    const res = await fetch(@json(route('cart.coupon.remove')), {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const data = await res.json();
                    const isOk = data.status === true || data.status === 'success';
                if (res.ok && isOk) {
                        currentDiscount = baseBogoDiscount;
                        couponInput.value = '';
                        couponAppliedBadge.classList.add('d-none');
                        couponInputGroup.classList.remove('d-none');
                        showCouponMsg(data.message || 'Coupon removed.', true);
                        refreshTotalsUI();
                    }
                } catch (err) {
                    showCouponMsg('Unable to remove coupon.', false);
                } finally {
                    removeCouponBtn.disabled = false;
                }
            });

            // Place Order + Razorpay Modal Flow
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                clearError();
                clearAllFieldErrors();

                const formData = new FormData(form);
                const payload = Object.fromEntries(formData.entries());

                let firstInvalidEl = null;
                const markInvalid = (el, msg) => {
                    setFieldError(el, msg);
                    if (!firstInvalidEl) firstInvalidEl = el;
                };

                if (!(payload.name || '').trim()) {
                    markInvalid(shippingInputs.name, 'Full name is required.');
                }

                const rawMobile = (payload.mobile || '').trim();
                const cleanMobile = rawMobile.replace(/^(\+91[\s-]?|0)/, '').replace(/[\s-]/g, '');
                if (!rawMobile) {
                    markInvalid(shippingInputs.mobile, 'Mobile number is required.');
                } else if (!/^\d{10}$/.test(cleanMobile)) {
                    markInvalid(shippingInputs.mobile, 'Please enter a valid 10-digit mobile number.');
                }

                if (!(payload.address || '').trim()) {
                    markInvalid(shippingInputs.address, 'Full address is required.');
                }

                if (!(payload.city || '').trim()) {
                    markInvalid(shippingInputs.city, 'City is required.');
                }

                if (!(payload.state || '').trim()) {
                    markInvalid(shippingInputs.state, 'State is required.');
                }

                const cleanZip = (payload.zip || '').trim();
                if (!cleanZip) {
                    markInvalid(shippingInputs.zip, 'Pincode is required.');
                } else if (!/^[1-9]\d{5}$/.test(cleanZip)) {
                    markInvalid(shippingInputs.zip, 'Please enter a valid 6-digit Indian pincode.');
                }

                if (firstInvalidEl) {
                    showError('Please correct the highlighted contact and delivery fields.');
                    firstInvalidEl.focus();
                    firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                setButtonLoading(true, 'Processing Order...');

                try {
                    const response = await fetch(@json(route('checkout.place')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await response.json();

                    const isOk = data.status === true || data.status === 'success';
                if (!response.ok || !isOk) {
                        if (data.errors && typeof data.errors === 'object') {
                            Object.entries(data.errors).forEach(([field, messages]) => {
                                const msg = Array.isArray(messages) ? messages[0] : String(messages);
                                if (shippingInputs[field]) {
                                    setFieldError(shippingInputs[field], msg);
                                }
                            });
                        }
                        const validationMsg = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                        showError(validationMsg || data.message || 'Could not place your order. Please check your details.');
                        setButtonLoading(false);
                        return;
                    }

                    // COD or already completed order
                    if (data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }

                    // Razorpay Modal
                    if (data.razorpay && typeof Razorpay !== 'undefined') {
                        const rzpOptions = {
                            key: data.razorpay.key_id,
                            amount: data.razorpay.amount,
                            currency: data.razorpay.currency || 'INR',
                            name: @json(gs()->site_name),
                            description: 'Order #' + data.order_number,
                            order_id: data.razorpay.razorpay_order_id,
                            prefill: {
                                name: payload.name || '',
                                email: payload.email || '',
                                contact: payload.mobile || ''
                            },
                            theme: {
                                color: '#0B0D14'
                            },
                            modal: {
                                ondismiss: function() {
                                    setButtonLoading(false);
                                }
                            },
                            handler: async function(rzpResponse) {
                                setButtonLoading(true, 'Verifying Payment...');
                                try {
                                    const verifyRes = await fetch(@json(route('checkout.razorpay.verify')), {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken
                                        },
                                        body: JSON.stringify({
                                            order_number: data.order_number,
                                            razorpay_order_id: rzpResponse.razorpay_order_id,
                                            razorpay_payment_id: rzpResponse.razorpay_payment_id,
                                            razorpay_signature: rzpResponse.razorpay_signature
                                        })
                                    });
                                    const verifyData = await verifyRes.json();
                                    const isVerifyOk = verifyData.status === true || verifyData.status === 'success';
                                if (verifyRes.ok && isVerifyOk && verifyData.redirect) {
                                        window.location.href = verifyData.redirect;
                                    } else {
                                        showError(verifyData.message || 'Payment verification failed. Please contact support.');
                                        setButtonLoading(false);
                                    }
                                } catch (verifyErr) {
                                    showError('Network error while verifying payment. Please contact support.');
                                    setButtonLoading(false);
                                }
                            }
                        };

                        const rzp = new Razorpay(rzpOptions);
                        rzp.on('payment.failed', function(failResp) {
                            showError(failResp?.error?.description || 'Payment failed. You can try again.');
                            setButtonLoading(false);
                        });
                        rzp.open();
                        return;
                    }

                    showError('Razorpay SDK failed to load. Please refresh and try again.');
                    setButtonLoading(false);
                } catch (err) {
                    showError('Something went wrong while placing your order. Please try again.');
                    setButtonLoading(false);
                }
            });
        })();
    </script>
@endpush
