@extends('layouts.admin')

@section('header-actions')
    <a href="{{ url('/') }}" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 h-9 px-3.5 rounded-lg border border-border-subtle bg-surface text-xs font-medium text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
        <span>View Live Home</span>
    </a>
@endsection

@section('content')
    @php
        $initialActive = session('active_section') ?: old('active_section') ?: 'navigation';
        $validPanels = array_merge(['navigation'], array_keys($sectionMeta));
        if (! in_array($initialActive, $validPanels, true)) {
            $initialActive = 'navigation';
        }
    @endphp

    {{-- Toast Notification --}}
    <div id="hpToast"
         class="fixed bottom-6 right-6 z-50 hidden items-center gap-2.5 rounded-xl bg-ink px-4 py-3 text-xs font-medium text-white shadow-lg"
         role="status" aria-live="polite">
        <span id="hpToastDot" class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span id="hpToastMsg">Saved</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[296px_minmax(0,1fr)] gap-6 items-start">
        {{-- LEFT RAIL: Navigation + Draggable Home Sections --}}
        <aside class="bg-surface border border-border-subtle rounded-xl p-3 lg:sticky lg:top-20 space-y-3" aria-label="Home Page Sections">
            {{-- Pinned Header Section --}}
            <div>
                <p class="px-2.5 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Header</p>
                <button type="button"
                        data-hp-tab="navigation"
                        onclick="switchHpTab('navigation')"
                        class="hp-rail-item w-full min-h-[44px] flex items-center gap-2.5 px-2.5 py-2.5 rounded-lg text-left transition-colors cursor-pointer {{ $initialActive === 'navigation' ? 'bg-plum-soft text-plum font-semibold' : 'text-ink hover:bg-canvas' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                    <span class="flex-1 min-w-0">
                        <span class="block text-sm leading-tight truncate">Navigation &amp; Mega Menu</span>
                        <span class="block text-[11px] text-ink-muted font-normal truncate mt-0.5">Top bar, columns &amp; promo</span>
                    </span>
                </button>
            </div>

            <div class="border-t border-border-subtle pt-3">
                <div class="flex items-center justify-between px-2.5 pb-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Home Sections</p>
                    <span class="text-[11px] text-ink-muted">Drag to reorder</span>
                </div>

                <ul id="hpSectionList" class="space-y-1">
                    @foreach($sectionOrder as $sKey)
                        @php
                            $meta = $sectionMeta[$sKey];
                            $isEnabled = (bool) ($sectionVisibility[$sKey] ?? true);
                            $isActive = $initialActive === $sKey;
                        @endphp
                        <li class="hp-draggable-row group flex items-center gap-1.5 min-h-[44px] px-2 py-1.5 rounded-lg border transition-colors {{ $isActive ? 'bg-plum-soft/70 border-plum/30' : 'bg-transparent border-transparent hover:bg-canvas' }}"
                            draggable="true"
                            data-section-key="{{ $sKey }}">
                            {{-- Drag Handle --}}
                            <span class="hp-drag-handle p-1 text-ink-muted/60 hover:text-ink cursor-grab active:cursor-grabbing shrink-0"
                                  title="Drag to reorder" aria-label="Drag {{ $meta['label'] }}">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="9" cy="6" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="15" cy="6" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="9" cy="12" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="15" cy="12" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="9" cy="18" r="1" fill="currentColor" stroke="none"/>
                                    <circle cx="15" cy="18" r="1" fill="currentColor" stroke="none"/>
                                </svg>
                            </span>

                            {{-- Section Select Button --}}
                            <button type="button"
                                    data-hp-tab="{{ $sKey }}"
                                    onclick="switchHpTab('{{ $sKey }}')"
                                    class="hp-rail-item flex-1 min-w-0 text-left py-1 cursor-pointer focus-visible:outline-none">
                                <span class="hp-rail-label block text-[13px] leading-tight truncate {{ $isActive ? 'text-plum font-semibold' : ($isEnabled ? 'text-ink font-medium' : 'text-ink-muted font-medium line-through') }}">
                                    {{ $meta['label'] }}
                                </span>
                            </button>

                            {{-- Visibility Switch --}}
                            <button type="button"
                                    role="switch"
                                    aria-checked="{{ $isEnabled ? 'true' : 'false' }}"
                                    aria-label="Toggle {{ $meta['label'] }}"
                                    data-toggle-section="{{ $sKey }}"
                                    onclick="event.stopPropagation(); toggleHpSection('{{ $sKey }}', this)"
                                    class="hp-switch relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-plum/40 {{ $isEnabled ? 'bg-plum' : 'bg-slate-300' }}">
                                <span class="hp-switch-thumb inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow-xs transition-transform {{ $isEnabled ? 'translate-x-[18px]' : 'translate-x-[3px]' }}"></span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        {{-- RIGHT PANEL: Active Section Editor --}}
        <div class="min-w-0 space-y-6">
            {{-- Inline Banner Managers (separate forms for Hero & Offer Banner CRUD) --}}
            <div id="hp-panel-hero" class="hp-panel {{ $initialActive === 'hero' ? '' : 'hidden' }}">
                @include('admin.homepage.partials.hero')
            </div>

            <div id="hp-panel-promo_banner" class="hp-panel {{ $initialActive === 'promo_banner' ? '' : 'hidden' }}">
                @include('admin.homepage.partials.promo_banner')
            </div>

            {{-- Unified Settings Form for Navigation + Other 7 Sections --}}
            <form id="hpMainForm"
                  action="{{ route('admin.homepage.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6 {{ in_array($initialActive, ['hero', 'promo_banner'], true) ? 'hidden' : '' }}">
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

                {{-- Sticky Save Bar --}}
                <div class="sticky bottom-4 z-10 flex items-center justify-between gap-4 rounded-xl border border-border-subtle bg-surface/95 backdrop-blur-sm px-5 py-3.5 shadow-sm">
                    <p class="text-xs text-ink-muted hidden sm:block">Changes apply to your live storefront immediately after saving.</p>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-lg bg-plum hover:bg-plum/90 text-white text-sm font-semibold transition-colors cursor-pointer ms-auto">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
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
        if (dot) {
            dot.className = 'w-2 h-2 rounded-full ' + (isError ? 'bg-rose-400' : 'bg-emerald-400');
        }
        el.classList.remove('hidden');
        el.classList.add('flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }, 2600);
    };

    window.switchHpTab = function (key) {
        document.querySelectorAll('.hp-panel').forEach(p => p.classList.add('hidden'));
        const target = document.getElementById('hp-panel-' + key);
        if (target) target.classList.remove('hidden');

        const mainForm = document.getElementById('hpMainForm');
        const activeInput = document.getElementById('hpActiveSectionInput');
        if (activeInput) activeInput.value = key;
        if (mainForm) {
            mainForm.classList.toggle('hidden', bannerPanels.has(key));
        }

        // Update active rail styles
        document.querySelectorAll('aside [data-hp-tab]').forEach(btn => {
            const isMatch = btn.getAttribute('data-hp-tab') === key;
            const row = btn.closest('.hp-draggable-row');
            if (row) {
                row.classList.toggle('bg-plum-soft/70', isMatch);
                row.classList.toggle('border-plum/30', isMatch);
                row.classList.toggle('border-transparent', !isMatch);
                const lbl = row.querySelector('.hp-rail-label');
                if (lbl) {
                    lbl.classList.toggle('text-plum', isMatch);
                    lbl.classList.toggle('font-semibold', isMatch);
                }
            } else {
                btn.classList.toggle('bg-plum-soft', isMatch);
                btn.classList.toggle('text-plum', isMatch);
                btn.classList.toggle('font-semibold', isMatch);
                btn.classList.toggle('text-ink', !isMatch);
            }
        });

        try {
            const url = new URL(window.location.href);
            url.searchParams.set('section', key);
            window.history.replaceState({}, '', url);
        } catch (e) {}
    };

    window.toggleHpSection = function (sectionKey, btn) {
        const currentlyOn = btn.getAttribute('aria-checked') === 'true';
        const nextOn = !currentlyOn;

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
                showHpToast(data.message || 'Could not update visibility.', true);
                return;
            }
            const on = !!data.enabled;
            btn.setAttribute('aria-checked', on ? 'true' : 'false');
            btn.classList.toggle('bg-plum', on);
            btn.classList.toggle('bg-slate-300', !on);
            const thumb = btn.querySelector('.hp-switch-thumb');
            if (thumb) {
                thumb.classList.toggle('translate-x-[18px]', on);
                thumb.classList.toggle('translate-x-[3px]', !on);
            }
            const row = btn.closest('.hp-draggable-row');
            const lbl = row?.querySelector('.hp-rail-label');
            if (lbl) {
                lbl.classList.toggle('line-through', !on);
                lbl.classList.toggle('text-ink-muted', !on);
            }
            showHpToast(data.message || (on ? 'Section enabled.' : 'Section hidden.'));
        })
        .catch(() => showHpToast('Network error while updating.', true));
    };

    // HTML5 Drag-and-Drop Reordering
    const list = document.getElementById('hpSectionList');
    let dragged = null;

    if (list) {
        list.addEventListener('dragstart', e => {
            const row = e.target.closest('.hp-draggable-row');
            if (!row) return;
            dragged = row;
            row.classList.add('opacity-50');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', row.dataset.sectionKey || '');
        });

        list.addEventListener('dragend', () => {
            if (dragged) {
                dragged.classList.remove('opacity-50');
                dragged = null;
            }
            list.querySelectorAll('.hp-draggable-row').forEach(r => r.classList.remove('ring-1', 'ring-plum/40'));
        });

        list.addEventListener('dragover', e => {
            e.preventDefault();
            if (!dragged) return;
            const target = e.target.closest('.hp-draggable-row');
            if (!target || target === dragged) return;
            const rect = target.getBoundingClientRect();
            const after = (e.clientY - rect.top) > (rect.height / 2);
            list.insertBefore(dragged, after ? target.nextSibling : target);
        });

        list.addEventListener('drop', e => {
            e.preventDefault();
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
                    showHpToast('Could not save section order.', true);
                }
            })
            .catch(() => showHpToast('Failed to save order.', true));
        });
    }

    // Respect ?section= query param on load
    const params = new URLSearchParams(window.location.search);
    const qSection = params.get('section');
    if (qSection && document.getElementById('hp-panel-' + qSection)) {
        switchHpTab(qSection);
    }
})();
</script>
@endpush
