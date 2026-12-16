@extends('Template::layouts.user')

@section('panel')
    @php
        $addressList = $addresses ?? ($shippingAddresses ?? (auth()->user()?->addresses ?? collect()));
        $storeBaseUrl = route('user.shipping.address.store');
    @endphp

    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <p class="mb-0 text-muted small">
            @lang('Manage your saved delivery addresses for faster luxury checkout.')
        </p>
        <button type="button" class="tsb-btn-primary" id="tsbAddAddressBtn" data-bs-toggle="modal" data-bs-target="#tsbAddressModal">
            <i class="las la-plus"></i> @lang('Add New Address')
        </button>
    </div>

    <div class="row g-4">
        @forelse ($addressList as $addr)
            @php
                $defaultAction = Route::has('user.shipping.address.default') ? route('user.shipping.address.default', $addr->id) : '#';
                $deleteAction = Route::has('user.shipping.address.delete') ? route('user.shipping.address.delete', $addr->id) : '#';
            @endphp
            <div class="col-md-6">
                <div class="tsb-card h-100 {{ $addr->is_default ? 'tsb-address-card--default' : '' }}">
                    <div class="tsb-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tsb-badge tsb-badge--info">
                                <i class="las la-map-pin"></i> {{ $addr->label ?: __('Address') }}
                            </span>
                            @if ($addr->is_default)
                                <span class="tsb-badge tsb-badge--gold">
                                    <i class="las la-star"></i> @lang('Default')
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button
                                type="button"
                                class="tsb-btn-outline py-1 px-2 tsb-edit-address-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#tsbAddressModal"
                                data-address='@json($addr)'
                                title="@lang('Edit Address')"
                            >
                                <i class="las la-pen"></i> @lang('Edit')
                            </button>

                            <form action="{{ $deleteAction }}" method="POST" class="m-0" onsubmit="return confirm('@lang('Are you sure you want to delete this address?')');">
                                @csrf
                                <input type="hidden" name="id" value="{{ $addr->id }}">
                                <button type="submit" class="tsb-btn-outline py-1 px-2" style="color: #991B1B; border-color: rgba(185, 28, 28, 0.25);" title="@lang('Delete Address')">
                                    <i class="las la-trash-alt"></i> @lang('Delete')
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="tsb-card-body d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="tsb-serif fw-semibold mb-2" style="font-size: 1.3rem; color: var(--tsb-maroon);">
                                {{ $addr->name }}
                            </h3>
                            <p class="mb-2 text-muted small" style="line-height: 1.6;">
                                {{ $addr->address }}<br>
                                {{ $addr->city }}@if ($addr->city && $addr->state), @endif{{ $addr->state }} {{ $addr->zip }}<br>
                                {{ $addr->country ?: 'India' }}
                            </p>
                            <div class="small text-muted mb-3">
                                @if ($addr->phone)
                                    <div><i class="las la-phone me-1"></i> {{ $addr->phone }}</div>
                                @endif
                                @if ($addr->email)
                                    <div><i class="las la-envelope me-1"></i> {{ $addr->email }}</div>
                                @endif
                            </div>
                        </div>

                        @if (!$addr->is_default && Route::has('user.shipping.address.default'))
                            <form action="{{ $defaultAction }}" method="POST" class="m-0 pt-2 border-top" style="border-color: var(--tsb-border) !important;">
                                @csrf
                                <button type="submit" class="tsb-btn-gold w-100">
                                    <i class="las la-check-circle"></i> @lang('Set as Default')
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="tsb-card">
                    <div class="tsb-card-body text-center py-5">
                        <i class="las la-map-marked-alt d-block mb-2" style="font-size: 2.4rem; color: var(--tsb-gold);"></i>
                        <h3 class="tsb-serif mb-1" style="color: var(--tsb-maroon);">@lang('No Saved Addresses')</h3>
                        <p class="text-muted small mb-3">@lang('Add your home or work address for seamless delivery.')</p>
                        <button type="button" class="tsb-btn-primary" data-bs-toggle="modal" data-bs-target="#tsbAddressModal" onclick="document.getElementById('tsbAddAddressBtn').click()">
                            <i class="las la-plus"></i> @lang('Add New Address')
                        </button>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if (method_exists($addressList, 'hasPages') && $addressList->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ function_exists('paginateLinks') ? paginateLinks($addressList) : $addressList->links() }}
        </div>
    @endif
@endsection

@push('modal')
    <div class="modal fade" id="tsbAddressModal" tabindex="-1" aria-labelledby="tsbAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0" style="border-radius: 16px; overflow: hidden; box-shadow: 0 20px 50px rgba(89, 0, 24, 0.2);">
                <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #590018 0%, #78051F 100%); color: #FFFFFF;">
                    <h5 class="modal-title tsb-serif mb-0" id="tsbAddressModalLabel" style="font-size: 1.5rem; color: #FFFFFF;">
                        @lang('Add New Address')
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="tsbAddressForm" action="{{ $storeBaseUrl }}" method="POST">
                    @csrf
                    <div class="modal-body p-4" style="background: #FDFBFA;">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_label">@lang('Address Label')</label>
                                <input type="text" class="tsb-input" id="addr_label" name="label" placeholder="@lang('e.g. Home, Work')" value="Home" required>
                            </div>

                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_name">@lang('Recipient Name')</label>
                                <input type="text" class="tsb-input" id="addr_name" name="name" placeholder="@lang('Full Name')" required>
                            </div>

                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_phone">@lang('Phone Number')</label>
                                <input type="text" class="tsb-input" id="addr_phone" name="phone" placeholder="@lang('+91 98765 43210')" required>
                            </div>

                            <div class="col-md-6">
                                <label class="tsb-label" for="addr_email">@lang('Email Address')</label>
                                <input type="email" class="tsb-input" id="addr_email" name="email" placeholder="@lang('Optional email for delivery updates')">
                            </div>

                            <div class="col-md-6">
                                <label class="tsb-label" for="addr_country">@lang('Country')</label>
                                <input type="text" class="tsb-input" id="addr_country" name="country" value="India" required>
                            </div>

                            <div class="col-12">
                                <label class="tsb-label" for="addr_line">@lang('Street Address')</label>
                                <textarea class="tsb-input" id="addr_line" name="address" rows="2" placeholder="@lang('House/Flat No., Building, Street, Landmark')" required></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_city">@lang('City')</label>
                                <input type="text" class="tsb-input" id="addr_city" name="city" placeholder="@lang('City')" required>
                            </div>

                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_state">@lang('State')</label>
                                <input type="text" class="tsb-input" id="addr_state" name="state" placeholder="@lang('State')" required>
                            </div>

                            <div class="col-md-4">
                                <label class="tsb-label" for="addr_zip">@lang('PIN / ZIP Code')</label>
                                <input type="text" class="tsb-input" id="addr_zip" name="zip" placeholder="@lang('PIN Code')" required>
                            </div>

                            <div class="col-12 pt-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="addr_is_default" name="is_default" value="1">
                                    <label class="form-check-label small fw-medium" for="addr_is_default">
                                        @lang('Set as my default shipping address')
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 py-3" style="background: #FFFFFF; border-top: 1px solid rgba(120, 5, 31, 0.1) !important;">
                        <button type="button" class="tsb-btn-outline" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="tsb-btn-primary" id="tsbAddressSubmitBtn">
                            <i class="las la-save"></i> @lang('Save Address')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('style')
    <style>
        .tsb-address-card--default {
            border-color: rgba(212, 161, 62, 0.7);
            box-shadow: 0 12px 30px rgba(212, 161, 62, 0.12);
        }
    </style>
@endpush

@push('script')
    <script>
        (function () {
            'use strict';
            const storeBaseUrl = @json($storeBaseUrl);
            const form = document.getElementById('tsbAddressForm');
            const modalTitle = document.getElementById('tsbAddressModalLabel');
            const addBtn = document.getElementById('tsbAddAddressBtn');

            if (!form) return;

            function resetForm() {
                form.action = storeBaseUrl;
                form.reset();
                document.getElementById('addr_label').value = 'Home';
                document.getElementById('addr_country').value = 'India';
                document.getElementById('addr_is_default').checked = false;
                if (modalTitle) {
                    modalTitle.textContent = @json(__('Add New Address'));
                }
            }

            if (addBtn) {
                addBtn.addEventListener('click', resetForm);
            }

            document.querySelectorAll('.tsb-edit-address-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const data = JSON.parse(this.getAttribute('data-address') || '{}');
                    form.action = storeBaseUrl.replace(/\/$/, '') + '/' + data.id;
                    document.getElementById('addr_label').value = data.label || 'Home';
                    document.getElementById('addr_name').value = data.name || '';
                    document.getElementById('addr_phone').value = data.phone || '';
                    document.getElementById('addr_email').value = data.email || '';
                    document.getElementById('addr_country').value = data.country || 'India';
                    document.getElementById('addr_line').value = data.address || '';
                    document.getElementById('addr_city').value = data.city || '';
                    document.getElementById('addr_state').value = data.state || '';
                    document.getElementById('addr_zip').value = data.zip || '';
                    document.getElementById('addr_is_default').checked = Boolean(data.is_default);
                    if (modalTitle) {
                        modalTitle.textContent = @json(__('Edit Address'));
                    }
                });
            });
        })();
    </script>
@endpush
