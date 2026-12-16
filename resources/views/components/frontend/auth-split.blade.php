@php
    $authBanner = \App\Models\Banner::placement('auth_page')->active()->ordered()->first();
    $desktopAuthImg = $authBanner && $authBanner->desktop_image
        ? getImage($authBanner->desktop_image)
        : asset($defaultBanner ?? 'assets/images/TSB-Banner1.jpg');
    $mobileAuthImg = $authBanner && ($authBanner->mobile_image ?: $authBanner->desktop_image)
        ? getImage($authBanner->mobile_image ?: $authBanner->desktop_image)
        : $desktopAuthImg;
@endphp

<div class="tsb-auth-split-shell">
    {{-- Desktop Left 60% / Mobile Full-Screen Background Banner --}}
    <div class="tsb-auth-media-pane">
        <picture>
            <source media="(max-width: 991.98px)" srcset="{{ $mobileAuthImg }}">
            <img src="{{ $desktopAuthImg }}" alt="{{ gs('site_name', 'The Secret Boutique') }}" class="tsb-auth-media-img">
        </picture>
        <div class="tsb-auth-mobile-scrim d-lg-none"></div>
    </div>

    {{-- Desktop Right 40% / Mobile Floating Overlay Card --}}
    <div class="tsb-auth-form-pane">
        <div class="tsb-split-card">
            {{ $slot }}
        </div>
    </div>
</div>

@push('style')
    <style>
        body { padding-bottom: 0 !important; background: #FFFAF8 !important; }
        .tsb-auth-split-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }
        .tsb-auth-media-pane {
            flex: 0 0 60%;
            max-width: 60%;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow: hidden;
        }
        .tsb-auth-media-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }
        .tsb-auth-form-pane {
            flex: 0 0 40%;
            max-width: 40%;
            min-height: 100vh;
            background: #FFFAF8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
        }
        .tsb-split-card {
            width: 100%;
            max-width: 390px;
        }
        .tsb-split-logo { height: 86px; max-height: 86px; max-width: 280px; width: auto; object-fit: contain; display: block; margin: 0 auto; }
        .tsb-split-title { font-family: var(--font-serif, 'Cormorant', Georgia, serif); font-size: 2.15rem; font-weight: 500; color: #1a1214; letter-spacing: 0.01em; }
        .tsb-split-subtitle { font-size: 0.85rem; color: #6e6366; }
        .tsb-split-label { display: block; font-size: 0.78rem; font-weight: 600; color: #3a2e32; margin-bottom: 0.35rem; }
        .tsb-split-input { border-radius: 2px !important; border: 1px solid #d5cdd0 !important; padding: 0.72rem 0.9rem !important; font-size: 0.92rem !important; background: #FFFAF8 !important; color: #1a1214 !important; box-shadow: none !important; }
        .tsb-split-input:focus { border-color: #690624 !important; box-shadow: 0 0 0 2px rgba(105, 6, 36, 0.08) !important; }
        .tsb-split-btn { background-color: #690624 !important; border-color: #690624 !important; color: #ffffff !important; border-radius: 2px !important; height: 46px; font-size: 0.875rem; font-weight: 600; letter-spacing: 0.04em; transition: background-color 0.2s ease; }
        .tsb-split-btn:hover { background-color: #4d041a !important; border-color: #4d041a !important; color: #ffffff !important; }
        .tsb-split-link { color: #1a1214; text-decoration: underline; text-underline-offset: 3px; }
        .tsb-split-link:hover { color: #690624; }
        .tsb-split-tabs { background: #f8f5f6; border: 1px solid #e6dfe1; border-radius: 2px; padding: 3px; }
        .tsb-split-tabs .nav-link { border-radius: 2px; font-size: 0.8rem; font-weight: 600; color: #6e6366; padding: 0.45rem 0.75rem; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; }
        .tsb-split-tabs .nav-link.active { background: #690624; color: #ffffff; }

        /* Mobile (< 992px): Full-screen banner behind floating auth card */
        @media (max-width: 991.98px) {
            .tsb-auth-media-pane {
                position: fixed;
                inset: 0;
                flex: none;
                max-width: 100%;
                width: 100%;
                height: 100vh;
                z-index: 0;
            }
            .tsb-auth-mobile-scrim {
                position: absolute;
                inset: 0;
                background: rgba(20, 8, 12, 0.38);
            }
            .tsb-auth-form-pane {
                position: relative;
                z-index: 2;
                flex: 1 1 100%;
                max-width: 100%;
                background: transparent;
                padding: 1.5rem 1rem;
            }
            .tsb-split-card {
                background: rgba(255, 250, 248, 0.97);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                padding: 2rem 1.5rem;
                border-radius: 4px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            }
        }
    </style>
@endpush
