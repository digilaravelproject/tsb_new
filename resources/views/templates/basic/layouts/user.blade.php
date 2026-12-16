@extends('Template::layouts.master')

@section('content')
    <div class="tsb-account-shell py-4 py-lg-5">
        <div class="container">
            <div class="tsb-account-grid">
                {{-- Editorial Luxury Sidebar --}}
                <aside class="tsb-account-sidebar">
                    @include($activeTemplate . 'user.partials.sidebar')
                </aside>

                {{-- Main Account Content --}}
                <div class="tsb-account-main">
                    @if (session('success'))
                        <div class="tsb-alert tsb-alert--success mb-4" role="alert">
                            <i class="las la-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="tsb-alert tsb-alert--danger mb-4" role="alert">
                            <i class="las la-exclamation-circle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="tsb-alert tsb-alert--danger mb-4" role="alert">
                            <i class="las la-exclamation-triangle"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (!empty($pageTitle) && !Route::is('user.home') && !Route::is('user.dashboard'))
                        <div class="tsb-page-header mb-4">
                            <div>
                                <span class="tsb-eyebrow">@lang('My Account')</span>
                                <h1 class="tsb-page-title mb-0">{{ __($pageTitle) }}</h1>
                            </div>
                        </div>
                    @endif

                    @yield('panel')
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        :root {
            --tsb-burgundy: #78051F;
            --tsb-maroon: #590018;
            --tsb-blush: #FFF5F3;
            --tsb-ivory: #FDFBFA;
            --tsb-gold: #D4A13E;
            --tsb-gold-soft: rgba(212, 161, 62, 0.16);
            --tsb-ink: #1F1518;
            --tsb-muted: #6E5A5E;
            --tsb-border: rgba(120, 5, 31, 0.12);
            --tsb-shadow: 0 12px 32px rgba(89, 0, 24, 0.06);
        }

        .tsb-account-shell {
            background: #FFF5F3;
            min-height: 75vh;
            font-family: 'Jost', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--tsb-ink);
        }

        .tsb-serif,
        .tsb-page-title,
        .tsb-card-title {
            font-family: 'Cormorant', Georgia, serif;
        }

        .tsb-account-grid {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 2rem;
            align-items: start;
        }

        @media (max-width: 991.98px) {
            .tsb-account-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        .tsb-account-sidebar {
            background: #FFFAF8;
            border: 1px solid var(--tsb-border);
            border-radius: 16px;
            box-shadow: var(--tsb-shadow);
            overflow: hidden;
            position: sticky;
            top: 24px;
        }

        @media (max-width: 991.98px) {
            .tsb-account-sidebar {
                position: static;
            }
        }

        .tsb-sidebar-profile {
            background: linear-gradient(145deg, var(--tsb-maroon) 0%, var(--tsb-burgundy) 100%);
            color: #FFFFFF;
            padding: 1.75rem 1.5rem;
            position: relative;
        }

        .tsb-sidebar-profile::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1.5rem;
            right: 1.5rem;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212, 161, 62, 0.65), transparent);
        }

        .tsb-avatar-medallion {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(255, 245, 243, 0.14);
            border: 1.5px solid var(--tsb-gold);
            color: var(--tsb-gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            flex-shrink: 0;
        }

        .tsb-sidebar-name {
            font-family: 'Cormorant', Georgia, serif;
            font-size: 1.35rem;
            font-weight: 600;
            color: #FFFFFF;
            line-height: 1.2;
        }

        .tsb-sidebar-meta {
            font-size: 0.82rem;
            color: rgba(255, 245, 243, 0.8);
            word-break: break-word;
        }

        .tsb-sidebar-nav {
            list-style: none;
            margin: 0;
            padding: 0.75rem;
        }

        .tsb-sidebar-nav li + li {
            margin-top: 0.25rem;
        }

        .tsb-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            color: var(--tsb-ink);
            font-size: 0.93rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            width: 100%;
            background: transparent;
            text-align: left;
        }

        .tsb-sidebar-link i {
            font-size: 1.15rem;
            color: var(--tsb-burgundy);
            width: 22px;
            text-align: center;
            transition: color 0.2s ease;
        }

        .tsb-sidebar-link:hover {
            background: var(--tsb-blush);
            color: var(--tsb-burgundy);
        }

        .tsb-sidebar-link.active {
            background: var(--tsb-blush);
            color: var(--tsb-burgundy);
            border-color: rgba(212, 161, 62, 0.45);
            font-weight: 600;
        }

        .tsb-sidebar-link.active i {
            color: var(--tsb-gold);
        }

        .tsb-sidebar-divider {
            height: 1px;
            background: var(--tsb-border);
            margin: 0.65rem 0.5rem;
        }

        .tsb-sidebar-link--logout {
            color: #9E1C32;
        }

        .tsb-sidebar-link--logout:hover {
            background: rgba(158, 28, 50, 0.08);
            color: var(--tsb-maroon);
        }

        .tsb-eyebrow {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #8E6210;
            margin-bottom: 0.2rem;
        }

        .tsb-page-header {
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--tsb-border);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .tsb-page-title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--tsb-maroon);
            line-height: 1.15;
        }

        .tsb-card {
            background: #FFFAF8;
            border: 1px solid var(--tsb-border);
            border-radius: 16px;
            box-shadow: var(--tsb-shadow);
            overflow: hidden;
        }

        .tsb-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--tsb-border);
            background: linear-gradient(180deg, #FFFAF8 0%, var(--tsb-ivory) 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .tsb-card-title {
            font-size: 1.45rem;
            font-weight: 600;
            color: var(--tsb-maroon);
            margin: 0;
        }

        .tsb-card-body {
            padding: 1.5rem;
        }

        .tsb-btn-primary {
            background: linear-gradient(135deg, var(--tsb-burgundy) 0%, var(--tsb-maroon) 100%);
            color: #FFFFFF;
            border: 1px solid var(--tsb-maroon);
            border-radius: 10px;
            min-height: 44px;
            padding: 0.65rem 1.35rem;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            text-decoration: none;
            cursor: pointer;
        }

        .tsb-btn-primary:hover {
            background: var(--tsb-maroon);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(89, 0, 24, 0.22);
        }

        .tsb-btn-outline {
            background: #FFFAF8;
            color: var(--tsb-burgundy);
            border: 1px solid rgba(120, 5, 31, 0.28);
            border-radius: 10px;
            min-height: 44px;
            padding: 0.55rem 1.15rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            text-decoration: none;
            cursor: pointer;
        }

        .tsb-btn-outline:hover {
            background: var(--tsb-blush);
            border-color: var(--tsb-burgundy);
            color: var(--tsb-maroon);
        }

        .tsb-btn-gold {
            background: var(--tsb-gold-soft);
            color: var(--tsb-maroon);
            border: 1px solid rgba(212, 161, 62, 0.55);
            border-radius: 10px;
            min-height: 44px;
            padding: 0.5rem 1rem;
            font-size: 0.84rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            text-decoration: none;
            cursor: pointer;
        }

        .tsb-btn-gold:hover {
            background: var(--tsb-gold);
            color: #FFFFFF;
        }

        .tsb-input {
            width: 100%;
            background: #FFFAF8;
            border: 1px solid rgba(120, 5, 31, 0.2);
            border-radius: 10px;
            padding: 0.7rem 0.95rem;
            font-size: 0.94rem;
            color: var(--tsb-ink);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .tsb-input:focus {
            outline: none;
            border-color: var(--tsb-burgundy);
            box-shadow: 0 0 0 3px rgba(120, 5, 31, 0.08);
        }

        .tsb-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--tsb-muted);
            margin-bottom: 0.45rem;
        }

        .tsb-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: capitalize;
        }

        .tsb-badge--gold { background: rgba(212, 161, 62, 0.18); color: #8A6112; border: 1px solid rgba(212, 161, 62, 0.45); }
        .tsb-badge--success { background: rgba(25, 135, 84, 0.12); color: #146C43; border: 1px solid rgba(25, 135, 84, 0.25); }
        .tsb-badge--warning { background: rgba(212, 161, 62, 0.16); color: #8C5E0A; border: 1px solid rgba(212, 161, 62, 0.35); }
        .tsb-badge--info { background: rgba(120, 5, 31, 0.08); color: var(--tsb-burgundy); border: 1px solid rgba(120, 5, 31, 0.2); }
        .tsb-badge--danger { background: rgba(185, 28, 28, 0.1); color: #991B1B; border: 1px solid rgba(185, 28, 28, 0.25); }
        .tsb-badge--neutral { background: #F4F1F2; color: #524347; border: 1px solid #E2D9DC; }

        .tsb-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.95rem 1.2rem;
            border-radius: 12px;
            font-size: 0.92rem;
        }

        .tsb-alert i { font-size: 1.2rem; margin-top: 0.1rem; }
        .tsb-alert--success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #166534; }
        .tsb-alert--danger { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }

        .tsb-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tsb-table th {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--tsb-muted);
            padding: 0.9rem 1.15rem;
            background: var(--tsb-ivory);
            border-bottom: 1px solid var(--tsb-border);
            white-space: nowrap;
        }

        .tsb-table td {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid rgba(120, 5, 31, 0.07);
            vertical-align: middle;
            font-size: 0.92rem;
        }

        .tsb-table tbody tr:last-child td {
            border-bottom: none;
        }

        .tsb-table tbody tr:hover {
            background: rgba(255, 245, 243, 0.55);
        }
    </style>
@endpush
