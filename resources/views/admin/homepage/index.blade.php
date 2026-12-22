@extends('layouts.admin')

@section('header-actions')
    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="hp-preview-btn">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
        <span>View Live Home</span>
    </a>
@endsection

@push('styles')
<style>
    /* =====================================================================
       HOME PAGE SETUP STUDIO — EXPLICIT SELF-CONTAINED CSS
       Immune to missing Tailwind arbitrary classes in compiled bundles.
       ===================================================================== */
    .hp-studio {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 32px;
        align-items: start;
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
    }

    @media (max-width: 1199px) {
        .hp-studio {
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 20px;
        }
    }

    /* Top Preview Button */
    .hp-preview-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1px solid #e2d8d5;
        background: #ffffff;
        color: #1f1b1d;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: border-color 140ms ease, background 140ms ease, color 140ms ease, transform 100ms ease;
    }
    .hp-preview-btn:hover {
        border-color: #78051f;
        color: #78051f;
        background: #fcf4f6;
    }
    .hp-preview-btn:active {
        transform: scale(0.97);
    }

    /* Intro Strip */
    .hp-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 28px;
        padding: 20px 24px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #e9e2df;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .hp-intro-title {
        font-size: 18px;
        font-weight: 700;
        color: #181316;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .hp-intro-sub {
        font-size: 13.5px;
        color: #6b6266;
        margin: 4px 0 0;
        max-width: 600px;
    }
    .hp-intro-stats {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 500;
        color: #5b5357;
        background: #f7f4f3;
        padding: 6px 12px;
        border-radius: 999px;
    }
    .hp-intro-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #059669;
    }

    /* Left Sticky Rail */
    .hp-rail {
        background: #ffffff;
        border: 1px solid #e9e2df;
        border-radius: 20px;
        padding: 18px;
        position: sticky;
        top: 100px;
        box-shadow: 0 4px 20px rgba(24, 19, 22, 0.03);
    }
    @media (max-width: 1023px) {
        .hp-rail {
            position: static;
        }
    }

    .hp-rail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 2px 8px 8px;
    }
    .hp-rail-kicker {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #7c7276;
        margin: 0;
    }
    .hp-rail-hint {
        font-size: 11px;
        color: #8f8589;
    }

    .hp-rail-divider {
        height: 1px;
        background: #efe9e7;
        margin: 12px 0;
    }

    /* Header Nav Pinned Button */
    .hp-pinned-btn {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 14px;
        border: 1.5px solid #f3efee;
        background: #ffffff;
        color: #1c1719;
        text-align: left;
        cursor: pointer;
        transition: all 200ms cubic-bezier(0.4, 0, 0.2, 1);
        margin-bottom: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }
    .hp-pinned-btn:hover {
        border-color: #e2d8d5;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .hp-pinned-btn.is-active {
        background: #faf0f2;
        border-color: #78051f;
        color: #78051f;
        box-shadow: 0 4px 15px rgba(120, 5, 31, 0.1);
    }
    .hp-pinned-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #f3efee;
        color: #4f4649;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .hp-pinned-btn.is-active .hp-pinned-icon {
        background: #78051f;
        color: #ffffff;
    }
    .hp-pinned-text {
        min-width: 0;
        flex: 1;
    }
    .hp-pinned-title {
        display: block;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .hp-pinned-sub {
        display: block;
        font-size: 11.5px;
        color: #7a7074;
        margin-top: 2px;
    }

    /* Draggable Section List */
    .hp-section-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .hp-draggable-row {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 48px;
        padding: 8px 10px;
        border-radius: 12px;
        border: 1px solid transparent;
        background: #ffffff;
        margin-bottom: 2px;
        transition: all 180ms ease;
    }
    .hp-draggable-row:hover {
        background: #fdfaf9;
        border-color: #e9e2df;
    }
    .hp-draggable-row.is-active {
        background: #fdf6f7;
        border-color: rgba(120, 5, 31, 0.15);
        box-shadow: inset 0 0 0 1px rgba(120, 5, 31, 0.05);
    }
    .hp-draggable-row.is-dragging {
        opacity: 0.45;
        box-shadow: 0 8px 20px rgba(24, 19, 22, 0.12);
    }
    .hp-draggable-row.is-drag-over {
        border-color: #78051f;
        background: #fdf6f7;
    }

    .hp-drag-handle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 28px;
        color: #b4a9ad;
        cursor: grab;
        flex-shrink: 0;
        border-radius: 6px;
    }
    .hp-drag-handle:hover {
        color: #5c5256;
        background: rgba(0, 0, 0, 0.04);
    }
    .hp-drag-handle:active {
        cursor: grabbing;
    }

    .hp-order-badge {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        background: #f1ecea;
        color: #6b6266;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-variant-numeric: tabular-nums;
    }
    .hp-draggable-row.is-active .hp-order-badge {
        background: #78051f;
        color: #ffffff;
    }

    .hp-rail-btn {
        flex: 1;
        min-width: 0;
        background: transparent;
        border: 0;
        padding: 4px 2px;
        text-align: left;
        cursor: pointer;
    }
    .hp-rail-label {
        display: block;
        font-size: 12.75px;
        font-weight: 500;
        color: #241e21;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .hp-draggable-row.is-active .hp-rail-label {
        color: #78051f;
        font-weight: 600;
    }
    .hp-rail-label.is-off {
        color: #9e9498;
        text-decoration: line-through;
    }

    /* Crisp Apple-style Sliding Toggle Switch (Guaranteed pixel position) */
    .hp-switch {
        position: relative;
        width: 36px;
        height: 20px;
        border-radius: 999px;
        border: 0;
        padding: 0;
        background: #d5ced1;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 180ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .hp-switch[aria-checked="true"] {
        background: #78051f;
    }
    .hp-switch:focus-visible {
        outline: 2px solid rgba(120, 5, 31, 0.35);
        outline-offset: 2px;
    }
    .hp-switch-thumb {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.22);
        transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .hp-switch[aria-checked="true"] .hp-switch-thumb {
        transform: translateX(16px);
    }

    /* Right Editor Column */
    .hp-editor {
        min-width: 0;
    }
    .hp-editor .bg-surface.border {
        border-radius: 16px !important;
        border-color: #e9e2df !important;
        box-shadow: 0 1px 3px rgba(24, 19, 22, 0.04) !important;
    }

    /* Sticky Save Bar */
    .hp-save-bar {
        position: sticky;
        bottom: 16px;
        z-index: 15;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 18px;
        padding: 12px 18px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid #e4dcda;
        box-shadow: 0 8px 24px rgba(24, 19, 22, 0.08);
    }
    .hp-save-note {
        font-size: 12.5px;
        color: #6b6266;
        margin: 0;
    }
    .hp-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 22px;
        border-radius: 10px;
        border: 0;
        background: #78051f;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        margin-left: auto;
        transition: background 140ms ease, transform 100ms ease;
    }
    .hp-save-btn:hover {
        background: #5f0418;
    }
    .hp-save-btn:active {
        transform: scale(0.97);
    }

    /* Toast Notification */
    .hp-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 60;
        display: none;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border-radius: 12px;
        background: #181316;
        color: #ffffff;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
    }
    .hp-toast.is-visible {
        display: inline-flex;
    }
    .hp-toast-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
    }
    .hp-toast-dot.is-error {
        background: #fb7185;
    }

    @media (max-width: 639px) {
        .hp-save-note {
            display: none;
        }
        .hp-save-btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    @php
        $initialActive = session('active_section') ?: old('active_section') ?: 'navigation';
        $validPanels = array_merge(['navigation'], array_keys($sectionMeta));
        if (! in_array($initialActive, $validPanels, true)) {
            $initialActive = 'navigation';
        }
        $enabledCount = collect($sectionVisibility)->filter(fn ($v) => (bool) $v)->count();
        $totalCount = count($sectionMeta);
    @endphp

    {{-- Friendly Top Summary Strip --}}
    <div class="hp-intro">
        <div>
            <p class="hp-intro-title">Customize your entire storefront home page</p>
            <p class="hp-intro-sub">Click any section on the left to edit it, switch it off to hide it, or drag rows to change the order.</p>
        </div>
        <div class="hp-intro-stats" id="hpStatsPill">
            <span class="hp-intro-dot"></span>
            <span><strong id="hpEnabledCount">{{ $enabledCount }}</strong> of {{ $totalCount }} sections visible</span>
        </div>
    </div>

    {{-- Split Studio Layout --}}
    <div class="hp-studio">
        {{-- LEFT RAIL --}}
        <aside class="hp-rail" aria-label="Home Page Sections">
            <div class="hp-rail-head">
                <p class="hp-rail-kicker">Header</p>
            </div>
            <button type="button"
                    data-hp-tab="navigation"
                    onclick="switchHpTab('navigation')"
                    class="hp-pinned-btn {{ $initialActive === 'navigation' ? 'is-active' : '' }}">
                <span class="hp-pinned-icon">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </span>
                <span class="hp-pinned-text">
                    <span class="hp-pinned-title">Navigation &amp; Mega Menu</span>
                    <span class="hp-pinned-sub">Top menu bar, columns &amp; promo</span>
                </span>
            </button>

            <div class="hp-rail-divider"></div>

            <div class="hp-rail-head">
                <p class="hp-rail-kicker">Page Sections</p>
                <span class="hp-rail-hint">Drag to reorder</span>
            </div>

            <ul id="hpSectionList" class="hp-section-list">
                @foreach($sectionOrder as $loopIdx => $sKey)
                    @php
                        $meta = $sectionMeta[$sKey];
                        $isEnabled = (bool) ($sectionVisibility[$sKey] ?? true);
                        $isActive = $initialActive === $sKey;
                    @endphp
                    <li class="hp-draggable-row {{ $isActive ? 'is-active' : '' }}"
                        draggable="true"
                        data-section-key="{{ $sKey }}">
                        <span class="hp-drag-handle" title="Drag to move up or down" aria-label="Reorder {{ $meta['label'] }}">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor">
                                <circle cx="5" cy="3.5" r="1.2"/>
                                <circle cx="11" cy="3.5" r="1.2"/>
                                <circle cx="5" cy="8" r="1.2"/>
                                <circle cx="11" cy="8" r="1.2"/>
                                <circle cx="5" cy="12.5" r="1.2"/>
                                <circle cx="11" cy="12.5" r="1.2"/>
                            </svg>
                        </span>

                        <span class="hp-order-badge">{{ $loopIdx + 1 }}</span>

                        <button type="button"
                                data-hp-tab="{{ $sKey }}"
                                onclick="switchHpTab('{{ $sKey }}')"
                                class="hp-rail-btn">
                            <span class="hp-rail-label {{ $isEnabled ? '' : 'is-off' }}">{{ $meta['label'] }}</span>
                        </button>

                        <button type="button"
                                role="switch"
                                aria-checked="{{ $isEnabled ? 'true' : 'false' }}"
                                aria-label="Show or hide {{ $meta['label'] }}"
                                data-toggle-section="{{ $sKey }}"
                                onclick="event.stopPropagation(); toggleHpSection('{{ $sKey }}', this)"
                                class="hp-switch">
                            <span class="hp-switch-thumb"></span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- RIGHT EDITOR PANEL --}}
        <div class="hp-editor">
            {{-- Inline Banner CRUD Panels --}}
            <div id="hp-panel-hero" class="hp-panel {{ $initialActive === 'hero' ? '' : 'hidden' }}">
                @include('admin.homepage.partials.hero')
            </div>

            <div id="hp-panel-promo_banner" class="hp-panel {{ $initialActive === 'promo_banner' ? '' : 'hidden' }}">
                @include('admin.homepage.partials.promo_banner')
            </div>

            {{-- Main Unified Form --}}
            <form id="hpMainForm"
                  action="{{ route('admin.homepage.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="{{ in_array($initialActive, ['hero', 'promo_banner'], true) ? 'hidden' : '' }}">
                @csrf
                <input type="hidden" name="active_section" id="hpActiveSectionInput" value="{{ $initialActive }}">

                <div id="hp-panel-navigation" class="hp-panel {{ $initialActive === 'navigation' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.navigation')
                </div>

                <div id="hp-panel-categories_marquee" class="hp-panel {{ $initialActive === 'categories_marquee' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.categories_marquee')
                </div>

                <div id="hp-panel-latest_arrivals" class="hp-panel {{ $initialActive === 'latest_arrivals' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.latest_arrivals')
                </div>

                <div id="hp-panel-trust_marquee" class="hp-panel {{ $initialActive === 'trust_marquee' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.trust_marquee')
                </div>

                <div id="hp-panel-fresh_arrivals" class="hp-panel {{ $initialActive === 'fresh_arrivals' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.fresh_arrivals')
                </div>

                <div id="hp-panel-week_fav" class="hp-panel {{ $initialActive === 'week_fav' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.week_fav')
                </div>

                <div id="hp-panel-customer_reviews" class="hp-panel {{ $initialActive === 'customer_reviews' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.customer_reviews')
                </div>

                <div id="hp-panel-instagram_gallery" class="hp-panel {{ $initialActive === 'instagram_gallery' ? '' : 'hidden' }}">
                    @include('admin.homepage.partials.instagram_gallery')
                </div>

                <div class="hp-save-bar">
                    <p class="hp-save-note">Changes go live immediately after you save.</p>
                    <button type="submit" class="hp-save-btn">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Floating Toast --}}
    <div id="hpToast" class="hp-toast" role="status" aria-live="polite">
        <span id="hpToastDot" class="hp-toast-dot"></span>
        <span id="hpToastMsg">Saved</span>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const bannerPanels = new Set(['hero', 'promo_banner']);
    let toastTimer = null;

    window.showHpToast = function (msg, isError = false) {
        const el = document.getElementById('hpToast');
        const dot = document.getElementById('hpToastDot');
        const text = document.getElementById('hpToastMsg');
        if (!el || !text) return;
        text.textContent = msg;
        if (dot) dot.classList.toggle('is-error', isError);
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2600);
    };

    function refreshOrderBadges() {
        document.querySelectorAll('#hpSectionList .hp-draggable-row').forEach((row, i) => {
            const badge = row.querySelector('.hp-order-badge');
            if (badge) badge.textContent = String(i + 1);
        });
    }

    function refreshEnabledCount() {
        const onCount = document.querySelectorAll('#hpSectionList .hp-switch[aria-checked="true"]').length;
        const el = document.getElementById('hpEnabledCount');
        if (el) el.textContent = String(onCount);
    }

    window.switchHpTab = function (key) {
        document.querySelectorAll('.hp-panel').forEach(p => p.classList.add('hidden'));
        const target = document.getElementById('hp-panel-' + key);
        if (target) target.classList.remove('hidden');

        const mainForm = document.getElementById('hpMainForm');
        const activeInput = document.getElementById('hpActiveSectionInput');
        if (activeInput) activeInput.value = key;
        if (mainForm) mainForm.classList.toggle('hidden', bannerPanels.has(key));

        const navBtn = document.querySelector('.hp-pinned-btn');
        if (navBtn) navBtn.classList.toggle('is-active', key === 'navigation');

        document.querySelectorAll('#hpSectionList .hp-draggable-row').forEach(row => {
            row.classList.toggle('is-active', row.dataset.sectionKey === key);
        });

        try {
            const url = new URL(window.location.href);
            url.searchParams.set('section', key);
            window.history.replaceState({}, '', url);
        } catch (e) {}
    };

    window.toggleHpSection = function (sectionKey, btn) {
        const nextOn = btn.getAttribute('aria-checked') !== 'true';
        btn.disabled = true;

        fetch('{{ route('admin.homepage.toggle') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ section: sectionKey, enabled: nextOn }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.status) {
                showHpToast(data.message || 'Could not update section visibility.', true);
                return;
            }
            const on = !!data.enabled;
            btn.setAttribute('aria-checked', on ? 'true' : 'false');
            const lbl = btn.closest('.hp-draggable-row')?.querySelector('.hp-rail-label');
            if (lbl) lbl.classList.toggle('is-off', !on);
            refreshEnabledCount();
            showHpToast(data.message || (on ? 'Section is now visible.' : 'Section is now hidden.'));
        })
        .catch(() => showHpToast('Network error. Please try again.', true))
        .finally(() => { btn.disabled = false; });
    };

    // Drag-and-Drop Reordering
    const list = document.getElementById('hpSectionList');
    let dragged = null;

    if (list) {
        list.addEventListener('dragstart', e => {
            const row = e.target.closest('.hp-draggable-row');
            if (!row) return;
            dragged = row;
            row.classList.add('is-dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', row.dataset.sectionKey || '');
        });

        list.addEventListener('dragend', () => {
            if (dragged) dragged.classList.remove('is-dragging');
            dragged = null;
            list.querySelectorAll('.hp-draggable-row').forEach(r => r.classList.remove('is-drag-over'));
        });

        list.addEventListener('dragover', e => {
            e.preventDefault();
            if (!dragged) return;
            const target = e.target.closest('.hp-draggable-row');
            if (!target || target === dragged) return;
            list.querySelectorAll('.hp-draggable-row').forEach(r => r.classList.remove('is-drag-over'));
            target.classList.add('is-drag-over');
            const rect = target.getBoundingClientRect();
            const after = (e.clientY - rect.top) > (rect.height / 2);
            list.insertBefore(dragged, after ? target.nextSibling : target);
        });

        list.addEventListener('drop', e => {
            e.preventDefault();
            list.querySelectorAll('.hp-draggable-row').forEach(r => r.classList.remove('is-drag-over'));
            refreshOrderBadges();
            const order = Array.from(list.querySelectorAll('.hp-draggable-row')).map(r => r.dataset.sectionKey);
            fetch('{{ route('admin.homepage.reorder') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ order }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.status) {
                    showHpToast('Section order saved.');
                } else {
                    showHpToast(data.message || 'Could not save section order.', true);
                }
            })
            .catch(() => showHpToast('Failed to save order.', true));
        });
    }

    const params = new URLSearchParams(window.location.search);
    const qSection = params.get('section');
    if (qSection && document.getElementById('hp-panel-' + qSection)) {
        switchHpTab(qSection);
    }

    // Close search results on click outside
    document.addEventListener('click', e => {
        if (!e.target.closest('#hpFreshProductsBox') && !e.target.closest('#hpWeekFavProductsBox')) {
            document.querySelectorAll('[id$="ProductResults"]').forEach(el => el.classList.add('hidden'));
        }
    });
})();
</script>
@endpush
