<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body min-h-screen bg-canvas text-ink flex items-center justify-center p-4">
    @php
        $otpSent = session('otp_sent', false);
        $otpMobile = session('otp_mobile', old('mobile', ''));
        $activeTab = old('auth_mode') === 'password' ? 'password' : 'otp';
    @endphp

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <span class="inline-flex w-11 h-11 rounded-xl bg-plum text-white items-center justify-center text-sm font-semibold tracking-wider mb-3">
                TSB
            </span>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">The Secret Boutique</h1>
            <p class="text-sm text-ink-muted mt-1">Sign in to Atelier Operations</p>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 sm:p-8 shadow-xs">
            <div class="grid grid-cols-2 gap-1 rounded-xl bg-canvas p-1 mb-6 border border-border-subtle">
                <button type="button" data-auth-tab="otp"
                        class="auth-tab rounded-lg py-2 text-xs font-semibold transition-colors cursor-pointer {{ $activeTab === 'otp' ? 'bg-plum text-white' : 'text-ink-muted hover:text-ink' }}">
                    Mobile + OTP
                </button>
                <button type="button" data-auth-tab="password"
                        class="auth-tab rounded-lg py-2 text-xs font-semibold transition-colors cursor-pointer {{ $activeTab === 'password' ? 'bg-plum text-white' : 'text-ink-muted hover:text-ink' }}">
                    Email / Password
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-900">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-900">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Mobile + OTP Flow --}}
            <div id="auth-panel-otp" class="{{ $activeTab === 'otp' ? '' : 'hidden' }}">
                @if (! $otpSent)
                    <form action="{{ route('admin.login.send_otp') }}" method="POST" class="space-y-5">
                        @csrf
                        <input type="hidden" name="auth_mode" value="otp">

                        <div>
                            <label for="mobile" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                Admin Mobile Number
                            </label>
                            <div class="flex items-center rounded-xl border border-border-subtle bg-canvas/50 focus-within:border-plum focus-within:bg-surface">
                                <span class="pl-3.5 pr-2 text-sm font-medium text-ink-muted">+91</span>
                                <input id="mobile" type="tel" name="mobile" value="{{ $otpMobile }}"
                                       placeholder="9876543210" maxlength="15" required autofocus
                                       class="w-full bg-transparent py-2.5 pr-3.5 text-sm text-ink placeholder:text-ink-muted/60 focus:outline-none">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-medium text-sm py-2.5 px-4 transition-colors cursor-pointer">
                            Send OTP
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.login.verify_otp') }}" method="POST" class="space-y-5">
                        @csrf
                        <input type="hidden" name="auth_mode" value="otp">

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="otp-mobile" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">
                                    Mobile Number
                                </label>
                                <a href="{{ route('admin.login') }}" class="text-xs font-medium text-plum hover:underline">
                                    Change
                                </a>
                            </div>
                            <input id="otp-mobile" type="tel" name="mobile" value="{{ $otpMobile }}" readonly
                                   class="w-full rounded-xl border border-border-subtle bg-canvas px-3.5 py-2.5 text-sm text-ink-muted focus:outline-none">
                        </div>

                        <div>
                            <label for="otp" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                6-Digit OTP
                            </label>
                            <input id="otp" type="text" name="otp" inputmode="numeric" maxlength="6"
                                   placeholder="123456" required autofocus
                                   class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm tracking-widest text-ink placeholder:text-ink-muted/60 focus:border-plum focus:bg-surface focus:outline-none">
                            <p class="text-[11px] text-ink-muted mt-1.5">Temporary admin OTP: <span class="font-semibold text-ink">123456</span></p>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-border-subtle text-plum focus:ring-plum">
                            <span>Keep me signed in</span>
                        </label>

                        <button type="submit"
                                class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-medium text-sm py-2.5 px-4 transition-colors cursor-pointer">
                            Verify OTP &amp; Sign In
                        </button>
                    </form>
                @endif
            </div>

            {{-- Email / Username + Password Fallback --}}
            <div id="auth-panel-password" class="{{ $activeTab === 'password' ? '' : 'hidden' }}">
                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="auth_mode" value="password">

                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Email or Username
                        </label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-plum focus:bg-surface focus:outline-none">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Password
                        </label>
                        <input id="password" type="password" name="password" required
                               class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-plum focus:bg-surface focus:outline-none">
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-ink-muted cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-border-subtle text-plum focus:ring-plum">
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-medium text-sm py-2.5 px-4 transition-colors cursor-pointer">
                        Sign In to Dashboard
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-xs text-ink-muted mt-6">
            <a href="{{ url('/') }}" class="hover:text-plum transition-colors">&larr; Return to Storefront</a>
        </p>
    </div>

    <script>
        document.querySelectorAll('.auth-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-auth-tab');
                document.querySelectorAll('.auth-tab').forEach(function (b) {
                    const active = b.getAttribute('data-auth-tab') === target;
                    b.classList.toggle('bg-plum', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('text-ink-muted', !active);
                });
                document.getElementById('auth-panel-otp').classList.toggle('hidden', target !== 'otp');
                document.getElementById('auth-panel-password').classList.toggle('hidden', target !== 'password');
            });
        });
    </script>
</body>
</html>
