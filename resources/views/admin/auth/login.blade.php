<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo_icon/favicon.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant:wght@500;600;700&family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body min-h-screen bg-surface text-ink">
    @php
        $otpSent = session('otp_sent', false);
        $otpMobile = session('otp_mobile', old('mobile', ''));
        $activeTab = old('auth_mode') === 'password' ? 'password' : 'otp';
        $authBanner = \App\Models\Banner::placement('auth_page')->active()->ordered()->first();
        $bannerImg = $authBanner && $authBanner->desktop_image
            ? getImage($authBanner->desktop_image)
            : asset('assets/images/TSB-Banner1.jpg');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row relative">
        {{-- Left 60% Editorial Photo (Mobile: Full Background) --}}
        <div class="fixed inset-0 lg:static lg:w-[60%] lg:h-screen overflow-hidden z-0">
            <img src="{{ $bannerImg }}" alt="The Secret Boutique" class="w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-black/40 lg:hidden"></div>
        </div>

        {{-- Right 40% Admin Auth Panel --}}
        <div class="relative z-10 flex-1 lg:w-[40%] min-h-screen flex items-center justify-center p-4 sm:p-8 lg:bg-surface">
            <div class="w-full max-w-md bg-surface lg:bg-transparent rounded-sm p-6 sm:p-8 lg:p-0 shadow-xl lg:shadow-none">
                <div class="text-center mb-6">
                    <a href="{{ url('/') }}" class="inline-flex justify-center w-full mb-4">
                        <img src="{{ siteLogo('dark') }}" alt="The Secret Boutique" class="h-20 w-auto object-contain">
                    </a>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-gold-ink font-semibold mb-1">Atelier Operations</p>
                    <h1 class="font-serif text-3xl font-bold tracking-tight text-ink">Admin Sign In</h1>
                    <p class="text-sm text-ink-muted mt-1">Manage boutique catalog, orders &amp; integrations</p>
                </div>

                {{-- Dual Mode Switcher: Mobile + OTP AND Email / Password --}}
                <div class="grid grid-cols-2 gap-1 rounded-xs bg-canvas p-1 mb-5 border border-border-subtle">
                    <button type="button" data-auth-tab="otp"
                            class="auth-tab rounded-xs py-2 text-xs font-semibold transition-colors cursor-pointer {{ $activeTab === 'otp' ? 'bg-plum text-white' : 'text-ink-muted hover:text-ink' }}">
                        Mobile + OTP
                    </button>
                    <button type="button" data-auth-tab="password"
                            class="auth-tab rounded-xs py-2 text-xs font-semibold transition-colors cursor-pointer {{ $activeTab === 'password' ? 'bg-plum text-white' : 'text-ink-muted hover:text-ink' }}">
                        Email / Password
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-xs border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-900">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 rounded-xs border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-xs border border-rose-300 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-900">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Tab 1: Mobile + OTP --}}
                <div id="auth-panel-otp" class="{{ $activeTab === 'otp' ? '' : 'hidden' }}">
                    @if (! $otpSent)
                        <form action="{{ route('admin.login.send_otp') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="auth_mode" value="otp">

                            <div>
                                <label for="mobile" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                    Admin Mobile Number
                                </label>
                                <div class="flex items-center rounded-xs border border-border-subtle bg-surface focus-within:border-plum">
                                    <span class="pl-3.5 pr-2.5 text-sm font-semibold text-ink-muted border-r border-border-subtle">+91</span>
                                    <input id="mobile" type="tel" name="mobile" value="{{ $otpMobile }}"
                                           placeholder="9876543210" maxlength="15" required autofocus
                                           class="w-full border-0! bg-transparent! py-2.5 px-3 text-sm text-ink focus:outline-none focus:ring-0">
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full rounded-xs bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer">
                                Send OTP
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.login.verify_otp') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="auth_mode" value="otp">

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="otp-mobile" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">
                                        Mobile Number
                                    </label>
                                    <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-plum hover:underline">
                                        Change
                                    </a>
                                </div>
                                <input id="otp-mobile" type="tel" name="mobile" value="{{ $otpMobile }}" readonly
                                       class="w-full rounded-xs border border-border-subtle bg-canvas! px-3.5 py-2.5 text-sm text-ink-muted focus:outline-none">
                            </div>

                            <div>
                                <label for="otp" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                    6-Digit OTP
                                </label>
                                <input id="otp" type="text" name="otp" inputmode="numeric" maxlength="6"
                                       placeholder="123456" required autofocus
                                       class="w-full rounded-xs border border-border-subtle px-3.5 py-2.5 text-center text-lg font-bold tracking-[0.4em] text-ink focus:border-plum focus:outline-none">
                            </div>

                            <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                                <input type="checkbox" name="remember" class="tsb-raw-checkbox w-4 h-4 rounded-xs border-border-subtle text-plum focus:ring-plum">
                                <span>Keep me signed in</span>
                            </label>

                            <button type="submit"
                                    class="w-full rounded-xs bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer">
                                Verify OTP &amp; Sign In
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Tab 2: Email / Username + Password --}}
                <div id="auth-panel-password" class="{{ $activeTab === 'password' ? '' : 'hidden' }}">
                    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="auth_mode" value="password">

                        <div>
                            <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                Email or Username
                            </label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}"
                                   placeholder="admin@thesecretboutique.in" required
                                   class="w-full rounded-xs border border-border-subtle px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                Password
                            </label>
                            <input id="password" type="password" name="password" placeholder="Enter password" required
                                   class="w-full rounded-xs border border-border-subtle px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-ink-muted cursor-pointer">
                            <input type="checkbox" name="remember" class="tsb-raw-checkbox w-4 h-4 rounded-xs border-border-subtle text-plum focus:ring-plum">
                            <span>Keep me signed in</span>
                        </label>

                        <button type="submit"
                                class="w-full rounded-xs bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer">
                            Sign In to Dashboard
                        </button>
                    </form>
                </div>

                <p class="text-center text-xs text-ink-muted mt-6">
                    <a href="{{ url('/') }}" class="hover:text-plum transition-colors">&larr; Return to Storefront</a>
                </p>
            </div>
        </div>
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
