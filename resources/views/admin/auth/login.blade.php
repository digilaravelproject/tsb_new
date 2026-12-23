<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Sign In — The Secret Boutique</title>
    <link rel="shortcut icon" href="{{ siteFavicon() }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --tsb-burgundy: #590018;
            --tsb-burgundy-mid: #78051F;
            --tsb-burgundy-deep: #3D0010;
            --tsb-gold: #D4A13E;
            --tsb-ivory: #FFFAF5;
            --tsb-ink: #23181C;
            --tsb-muted: #6E5B61;
            --tsb-border: #E8DDD8;
        }

        * { box-sizing: border-box; }

        body.tsb-admin-login {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--tsb-ivory);
            color: var(--tsb-ink);
        }

        .tsb-auth-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .tsb-auth-media {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            background: var(--tsb-burgundy-deep);
        }

        .tsb-auth-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .tsb-auth-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(61, 0, 16, 0.58) 0%, rgba(89, 0, 24, 0.32) 55%, rgba(24, 10, 14, 0.65) 100%);
        }

        .tsb-auth-media-caption {
            display: none;
        }

        .tsb-auth-panel {
            position: relative;
            z-index: 10;
            flex: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
        }

        .tsb-auth-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 250, 245, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 161, 62, 0.38);
            border-radius: 18px;
            padding: 36px 30px;
            box-shadow: 0 24px 60px rgba(35, 12, 22, 0.28);
        }

        .tsb-auth-logo {
            display: inline-flex;
            justify-content: center;
            width: 100%;
            margin-bottom: 14px;
        }

        .tsb-auth-logo img {
            height: 68px;
            width: auto;
            object-fit: contain;
        }

        .tsb-auth-kicker {
            margin: 0 0 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--tsb-gold);
            text-align: center;
        }

        .tsb-auth-title {
            margin: 0;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.08;
            color: var(--tsb-burgundy);
            text-align: center;
        }

        .tsb-auth-subtitle {
            margin: 8px 0 0;
            font-size: 13.5px;
            color: var(--tsb-muted);
            text-align: center;
        }

        .tsb-auth-divider {
            width: 52px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--tsb-gold), transparent);
            margin: 16px auto 22px;
        }

        .tsb-auth-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background: #F4EAE4;
            border: 1px solid var(--tsb-border);
            margin-bottom: 20px;
        }

        .tsb-auth-tab {
            border: 0;
            border-radius: 999px;
            padding: 9px 12px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            background: transparent;
            color: var(--tsb-muted);
            transition: all 0.22s ease;
        }

        .tsb-auth-tab.is-active {
            background: linear-gradient(135deg, var(--tsb-burgundy) 0%, var(--tsb-burgundy-mid) 100%);
            color: var(--tsb-ivory);
            box-shadow: 0 4px 12px rgba(89, 0, 24, 0.25);
        }

        .tsb-auth-alert {
            margin-bottom: 16px;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 12.5px;
            font-weight: 500;
        }

        .tsb-auth-alert--error {
            background: #FDF2F4;
            border: 1px solid #F2B6C2;
            color: #7A0E26;
        }

        .tsb-auth-alert--success {
            background: #F1FBF5;
            border: 1px solid #A7E0BE;
            color: #165B33;
        }

        .tsb-field {
            margin-bottom: 16px;
        }

        .tsb-label {
            display: block;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--tsb-muted);
        }

        .tsb-input-wrap {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid var(--tsb-border);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .tsb-input-wrap:focus-within {
            border-color: var(--tsb-burgundy);
            box-shadow: 0 0 0 3px rgba(89, 0, 24, 0.1);
        }

        .tsb-prefix {
            padding: 12px 12px 12px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--tsb-burgundy);
            border-right: 1px solid var(--tsb-border);
            background: #FBF6F2;
        }

        .tsb-input {
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
            padding: 12px 14px;
            font-size: 14px;
            color: var(--tsb-ink);
        }

        .tsb-input--box {
            width: 100%;
            background: #fff;
            border: 1px solid var(--tsb-border);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            color: var(--tsb-ink);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .tsb-input--box:focus {
            border-color: var(--tsb-burgundy);
            box-shadow: 0 0 0 3px rgba(89, 0, 24, 0.1);
        }

        .tsb-input--otp {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.42em;
        }

        .tsb-btn-primary {
            width: 100%;
            border: 1px solid rgba(212, 161, 62, 0.45);
            border-radius: 999px;
            padding: 13px 20px;
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: var(--tsb-ivory);
            background: linear-gradient(90deg, var(--tsb-burgundy) 0%, var(--tsb-burgundy-mid) 50%, var(--tsb-burgundy) 100%);
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(89, 0, 24, 0.22);
            transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        }

        .tsb-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(89, 0, 24, 0.3);
        }

        .tsb-remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--tsb-muted);
            margin-bottom: 16px;
            cursor: pointer;
        }

        .tsb-remember input {
            width: 15px;
            height: 15px;
            accent-color: var(--tsb-burgundy);
        }

        .tsb-auth-back {
            margin: 22px 0 0;
            text-align: center;
            font-size: 12.5px;
        }

        .tsb-auth-back a {
            color: var(--tsb-muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.18s ease;
        }

        .tsb-auth-back a:hover {
            color: var(--tsb-burgundy);
        }

        .hidden { display: none !important; }

        @media (min-width: 1024px) {
            .tsb-auth-shell {
                flex-direction: row;
            }
            .tsb-auth-media {
                position: relative;
                width: 58%;
                height: 100vh;
            }
            .tsb-auth-media-caption {
                display: block;
                position: absolute;
                left: 48px;
                right: 48px;
                bottom: 48px;
                z-index: 2;
                color: var(--tsb-ivory);
            }
            .tsb-auth-media-caption .kicker {
                font-size: 11px;
                letter-spacing: 0.28em;
                text-transform: uppercase;
                color: var(--tsb-gold);
                font-weight: 600;
                margin-bottom: 10px;
            }
            .tsb-auth-media-caption h2 {
                margin: 0;
                font-family: 'Cormorant Garamond', Georgia, serif;
                font-size: 46px;
                line-height: 1.08;
                font-weight: 700;
                color: #FFFAF5;
            }
            .tsb-auth-media-caption p {
                margin: 10px 0 0;
                max-width: 440px;
                font-size: 14px;
                line-height: 1.6;
                color: rgba(255, 250, 245, 0.85);
            }
            .tsb-auth-panel {
                width: 42%;
                background: linear-gradient(180deg, #FFFAF5 0%, #F8EFE9 100%);
                border-left: 1px solid rgba(212, 161, 62, 0.35);
                padding: 40px 44px;
            }
            .tsb-auth-card {
                background: #FFFFFF;
                box-shadow: 0 18px 44px rgba(89, 0, 24, 0.08);
            }
        }
    </style>
</head>
<body class="tsb-admin-login">
    @php
        $otpSent = session('otp_sent', false);
        $otpMobile = session('otp_mobile', old('mobile', ''));
        $activeTab = old('auth_mode') === 'password' ? 'password' : 'otp';
        $authBanner = \App\Models\Banner::placement('auth_page')->active()->ordered()->first();
        $bannerImg = $authBanner && $authBanner->desktop_image
            ? getImage($authBanner->desktop_image)
            : asset('assets/images/TSB-Banner1.jpg');
    @endphp

    <div class="tsb-auth-shell">
        {{-- Left Editorial Visual (Theme Burgundy Overlay + Gold Caption) --}}
        <div class="tsb-auth-media">
            <img src="{{ $bannerImg }}" alt="The Secret Boutique">
            <div class="tsb-auth-media-caption">
                <div class="kicker">The Secret Boutique</div>
                <h2>Atelier Operations</h2>
                <p>Manage collections, luxury inventory, orders, and storefront experiences from one refined console.</p>
            </div>
        </div>

        {{-- Right Auth Console --}}
        <div class="tsb-auth-panel">
            <div class="tsb-auth-card">
                <div style="text-align:center;">
                    <a href="{{ url('/') }}" class="tsb-auth-logo">
                        <img src="{{ siteLogo('dark') }}" alt="The Secret Boutique">
                    </a>
                    <p class="tsb-auth-kicker">Atelier Operations</p>
                    <h1 class="tsb-auth-title">Admin Sign In</h1>
                    <p class="tsb-auth-subtitle">Manage boutique catalog, orders &amp; integrations</p>
                    <div class="tsb-auth-divider"></div>
                </div>

                {{-- Dual Mode Switcher: Mobile + OTP AND Email / Password --}}
                <div class="tsb-auth-tabs">
                    <button type="button" data-auth-tab="otp"
                            class="tsb-auth-tab auth-tab {{ $activeTab === 'otp' ? 'is-active' : '' }}">
                        Mobile + OTP
                    </button>
                    <button type="button" data-auth-tab="password"
                            class="tsb-auth-tab auth-tab {{ $activeTab === 'password' ? 'is-active' : '' }}">
                        Email / Password
                    </button>
                </div>

                @if ($errors->any())
                    <div class="tsb-auth-alert tsb-auth-alert--error">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="tsb-auth-alert tsb-auth-alert--success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="tsb-auth-alert tsb-auth-alert--error">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Tab 1: Mobile + OTP --}}
                <div id="auth-panel-otp" class="{{ $activeTab === 'otp' ? '' : 'hidden' }}">
                    @if (! $otpSent)
                        <form action="{{ route('admin.login.send_otp') }}" method="POST">
                            @csrf
                            <input type="hidden" name="auth_mode" value="otp">

                            <div class="tsb-field">
                                <label for="mobile" class="tsb-label">Admin Mobile Number</label>
                                <div class="tsb-input-wrap">
                                    <span class="tsb-prefix">+91</span>
                                    <input id="mobile" type="tel" name="mobile" value="{{ $otpMobile }}"
                                           placeholder="9876543210" maxlength="15" required autofocus
                                           class="tsb-input">
                                </div>
                            </div>

                            <button type="submit" class="tsb-btn-primary">
                                Send OTP
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.login.verify_otp') }}" method="POST">
                            @csrf
                            <input type="hidden" name="auth_mode" value="otp">

                            <div class="tsb-field">
                                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                                    <label for="otp-mobile" class="tsb-label" style="margin:0;">Mobile Number</label>
                                    <a href="{{ route('admin.login') }}" style="font-size:12px;font-weight:600;color:#590018;text-decoration:none;">
                                        Change
                                    </a>
                                </div>
                                <input id="otp-mobile" type="tel" name="mobile" value="{{ $otpMobile }}" readonly
                                       class="tsb-input--box" style="background:#FBF6F2;color:#6E5B61;">
                            </div>

                            <div class="tsb-field">
                                <label for="otp" class="tsb-label">6-Digit OTP</label>
                                <input id="otp" type="text" name="otp" inputmode="numeric" maxlength="6"
                                       placeholder="123456" required autofocus
                                       class="tsb-input--box tsb-input--otp">
                            </div>

                            <label class="tsb-remember">
                                <input type="checkbox" name="remember">
                                <span>Keep me signed in</span>
                            </label>

                            <button type="submit" class="tsb-btn-primary">
                                Verify OTP &amp; Sign In
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Tab 2: Email / Username + Password --}}
                <div id="auth-panel-password" class="{{ $activeTab === 'password' ? '' : 'hidden' }}">
                    <form action="{{ route('admin.login.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="auth_mode" value="password">

                        <div class="tsb-field">
                            <label for="username" class="tsb-label">Email or Username</label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}"
                                   placeholder="admin@thesecretboutique.in" required
                                   class="tsb-input--box">
                        </div>

                        <div class="tsb-field">
                            <label for="password" class="tsb-label">Password</label>
                            <input id="password" type="password" name="password" placeholder="Enter password" required
                                   class="tsb-input--box">
                        </div>

                        <label class="tsb-remember">
                            <input type="checkbox" name="remember">
                            <span>Keep me signed in</span>
                        </label>

                        <button type="submit" class="tsb-btn-primary">
                            Sign In to Dashboard
                        </button>
                    </form>
                </div>

                <p class="tsb-auth-back">
                    <a href="{{ url('/') }}">&larr; Return to Storefront</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.auth-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-auth-tab');
                document.querySelectorAll('.auth-tab').forEach(function (b) {
                    b.classList.toggle('is-active', b.getAttribute('data-auth-tab') === target);
                });
                document.getElementById('auth-panel-otp').classList.toggle('hidden', target !== 'otp');
                document.getElementById('auth-panel-password').classList.toggle('hidden', target !== 'password');
            });
        });
    </script>
</body>
</html>
