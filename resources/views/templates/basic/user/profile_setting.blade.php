@extends('Template::layouts.user')

@section('panel')
    @php
        $currentUser = $user ?? auth()->user();
        $displayName = old('name', $currentUser?->name ?? trim(($currentUser?->firstname ?? '') . ' ' . ($currentUser?->lastname ?? '')));
        $displayPhone = old('phone', $currentUser?->phone ?? ($currentUser?->mobile ?? ''));
        $displayEmail = old('email', $currentUser?->email ?? '');
    @endphp

    <div class="tsb-card">
        <div class="tsb-card-header">
            <div>
                <h2 class="tsb-card-title">@lang('Personal Information')</h2>
                <p class="mb-0 text-muted small">@lang('Keep your contact details up to date for order notifications and concierge support.')</p>
            </div>
        </div>

        <div class="tsb-card-body">
            <form action="{{ route('user.data.submit') }}" method="POST" class="row g-4">
                @csrf

                <div class="col-md-6">
                    <label class="tsb-label" for="profile_name">@lang('Full Name')</label>
                    <input
                        type="text"
                        id="profile_name"
                        name="name"
                        class="tsb-input"
                        value="{{ $displayName }}"
                        placeholder="@lang('Enter your full name')"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="tsb-label" for="profile_phone">@lang('Mobile Number')</label>
                    <input
                        type="text"
                        id="profile_phone"
                        name="phone"
                        class="tsb-input"
                        value="{{ $displayPhone }}"
                        placeholder="@lang('Enter your mobile number')"
                    >
                </div>

                <div class="col-12">
                    <label class="tsb-label" for="profile_email">@lang('Email Address')</label>
                    <input
                        type="email"
                        id="profile_email"
                        name="email"
                        class="tsb-input"
                        value="{{ $displayEmail }}"
                        placeholder="@lang('Enter your email address')"
                    >
                </div>

                <div class="col-12 d-flex justify-content-end pt-2">
                    <button type="submit" class="tsb-btn-primary">
                        <i class="las la-save"></i> @lang('Save Changes')
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
