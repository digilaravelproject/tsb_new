@extends('Template::layouts.user')

@section('panel')
    <div class="tsb-card mb-4" style="background: var(--tsb-ivory);">
        <div class="tsb-card-body d-flex align-items-start gap-3">
            <span style="color: var(--tsb-gold); font-size: 1.4rem; line-height: 1;"><i class="las la-shield-alt"></i></span>
            <p class="mb-0 small text-muted">
                @lang('For the security of your account, choose a strong password with at least 6 characters and update it periodically.')
            </p>
        </div>
    </div>

    <div class="tsb-card">
        <div class="tsb-card-header">
            <h2 class="tsb-card-title">@lang('Update Password')</h2>
        </div>

        <div class="tsb-card-body">
            <form action="{{ route('user.change.password.submit') }}" method="POST" class="row g-4">
                @csrf

                <div class="col-12">
                    <label class="tsb-label" for="current_password">@lang('Current Password')</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="tsb-input pe-5"
                            required
                            autocomplete="current-password"
                            placeholder="@lang('Enter current password')"
                        >
                        <button type="button" class="tsb-pw-toggle" data-target="current_password" aria-label="@lang('Toggle password visibility')">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="tsb-label" for="new_password">@lang('New Password')</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="new_password"
                            name="password"
                            class="tsb-input pe-5"
                            required
                            autocomplete="new-password"
                            placeholder="@lang('Enter new password')"
                        >
                        <button type="button" class="tsb-pw-toggle" data-target="new_password" aria-label="@lang('Toggle password visibility')">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="tsb-label" for="password_confirmation">@lang('Confirm New Password')</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="tsb-input pe-5"
                            required
                            autocomplete="new-password"
                            placeholder="@lang('Confirm new password')"
                        >
                        <button type="button" class="tsb-pw-toggle" data-target="password_confirmation" aria-label="@lang('Toggle password visibility')">
                            <i class="las la-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-end pt-2">
                    <button type="submit" class="tsb-btn-primary">
                        <i class="las la-key"></i> @lang('Update Password')
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .tsb-pw-toggle {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            min-width: 44px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: var(--tsb-muted);
            font-size: 1.15rem;
            cursor: pointer;
            padding: 0;
        }

        .tsb-pw-toggle:hover {
            color: var(--tsb-burgundy);
        }
    </style>
@endpush

@push('script')
    <script>
        (function () {
            'use strict';
            document.querySelectorAll('.tsb-pw-toggle').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(this.getAttribute('data-target'));
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('la-eye', !isPassword);
                        icon.classList.toggle('la-eye-slash', isPassword);
                    }
                });
            });
        })();
    </script>
@endpush
