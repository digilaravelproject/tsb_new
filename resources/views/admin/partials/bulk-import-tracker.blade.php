@auth('admin')
<div id="tsbBulkImportTracker"
     class="hidden print:hidden fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100vw-2.5rem)]"
     data-status-url="{{ route('admin.products.bulk_import.status') }}"
     data-tick-url-template="{{ route('admin.products.bulk_import.tick', ['job' => '__ID__']) }}"
     data-dismiss-url-template="{{ route('admin.products.bulk_import.dismiss', ['job' => '__ID__']) }}"
     data-csrf="{{ csrf_token() }}">

    {{-- Minimized Pill --}}
    <button type="button"
            id="tsbImportPill"
            class="hidden ml-auto flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-surface border border-border-subtle shadow-[0_10px_30px_-8px_rgba(120,5,31,0.22)] text-xs font-semibold text-ink hover:border-plum/40 transition-all cursor-pointer">
        <span id="tsbImportPillDot" class="w-2.5 h-2.5 rounded-full bg-plum animate-pulse"></span>
        <span id="tsbImportPillText">Importing 0/0 · 0%</span>
        <span class="text-[10px] font-bold text-plum uppercase tracking-wide">Show</span>
    </button>

    {{-- Expanded Card --}}
    <div id="tsbImportCard"
         class="rounded-2xl bg-surface border border-border-subtle shadow-[0_14px_40px_-10px_rgba(120,5,31,0.25)] overflow-hidden">
        <div class="px-4 py-3 border-b border-border-subtle flex items-center justify-between gap-2 bg-canvas/40">
            <div class="flex items-center gap-2 min-w-0">
                <span id="tsbImportDot" class="w-2.5 h-2.5 rounded-full bg-plum animate-pulse shrink-0"></span>
                <span class="text-xs font-bold text-ink truncate">Bulk Product Import</span>
                <span id="tsbImportStatusBadge"
                      class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-plum-soft text-plum shrink-0">
                    Queued
                </span>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button type="button"
                        id="tsbImportMinimizeBtn"
                        title="Hide / Minimize"
                        class="px-2 py-1 rounded-lg text-[11px] font-semibold text-ink-muted hover:text-ink hover:bg-canvas transition-colors cursor-pointer">
                    Hide
                </button>
                <button type="button"
                        id="tsbImportDismissBtn"
                        title="Close / Cancel"
                        class="p-1 rounded-lg text-ink-muted hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-4 space-y-3">
            <div class="flex items-baseline justify-between gap-2">
                <p id="tsbImportCountText" class="text-sm font-bold text-ink tabular-nums">0 / 0 products</p>
                <span id="tsbImportPercentText" class="text-sm font-extrabold text-plum tabular-nums">0%</span>
            </div>

            <div class="h-2.5 w-full rounded-full bg-canvas overflow-hidden">
                <div id="tsbImportProgressBar"
                     class="h-full rounded-full bg-plum transition-all duration-300"
                     style="width: 0%"></div>
            </div>

            <p id="tsbImportCurrentText" class="text-xs text-ink-muted truncate">Waiting to start...</p>

            <div class="flex items-center justify-between text-[11px] text-ink-muted pt-1 border-t border-border-subtle/70">
                <span id="tsbImportVariantsText" class="tabular-nums">0 variants</span>
                <span id="tsbImportImagesText" class="tabular-nums">0 images</span>
            </div>

            <p id="tsbImportErrorText" class="hidden text-[11px] text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-2.5 py-1.5"></p>
        </div>
    </div>
</div>

<script>
(() => {
    const root = document.getElementById('tsbBulkImportTracker');
    if (!root) return;

    const statusUrl = root.dataset.statusUrl;
    const tickTemplate = root.dataset.tickUrlTemplate;
    const dismissTemplate = root.dataset.dismissUrlTemplate;
    const csrf = root.dataset.csrf;

    const pill = document.getElementById('tsbImportPill');
    const pillDot = document.getElementById('tsbImportPillDot');
    const pillText = document.getElementById('tsbImportPillText');
    const card = document.getElementById('tsbImportCard');
    const dot = document.getElementById('tsbImportDot');
    const badge = document.getElementById('tsbImportStatusBadge');
    const countText = document.getElementById('tsbImportCountText');
    const percentText = document.getElementById('tsbImportPercentText');
    const progressBar = document.getElementById('tsbImportProgressBar');
    const currentText = document.getElementById('tsbImportCurrentText');
    const variantsText = document.getElementById('tsbImportVariantsText');
    const imagesText = document.getElementById('tsbImportImagesText');
    const errorText = document.getElementById('tsbImportErrorText');
    const minBtn = document.getElementById('tsbImportMinimizeBtn');
    const dismissBtn = document.getElementById('tsbImportDismissBtn');

    let currentJob = null;
    let tickInFlight = false;
    let tickTimer = null;

    const isMinimized = () => {
        try { return localStorage.getItem('tsb_bulk_import_minimized') === '1'; } catch (e) { return false; }
    };

    const setMinimized = (val) => {
        try { localStorage.setItem('tsb_bulk_import_minimized', val ? '1' : '0'); } catch (e) {}
        applyVisibility();
    };

    const applyVisibility = () => {
        if (!currentJob) {
            root.classList.add('hidden');
            return;
        }
        root.classList.remove('hidden');
        const min = isMinimized();
        pill.classList.toggle('hidden', !min);
        card.classList.toggle('hidden', min);
    };

    const render = (job) => {
        currentJob = job;
        if (!job) {
            applyVisibility();
            return;
        }

        const pct = job.percent ?? 0;
        const done = job.processed_rows ?? 0;
        const total = job.total_rows ?? 0;
        const isActive = job.status === 'pending' || job.status === 'processing';

        countText.textContent = `${done} / ${total} products`;
        percentText.textContent = `${pct}%`;
        progressBar.style.width = `${pct}%`;
        variantsText.textContent = `${job.variants_count ?? 0} variants`;
        imagesText.textContent = `${job.images_count ?? 0} images`;

        const statusLabel = {
            pending: 'Queued',
            processing: 'Running',
            completed: 'Done',
            failed: 'Failed',
            cancelled: 'Stopped',
        }[job.status] || job.status;
        badge.textContent = statusLabel;

        pillText.textContent = isActive
            ? `Importing ${done}/${total} · ${pct}%`
            : `Import ${statusLabel} (${done}/${total})`;

        if (isActive) {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-plum animate-pulse shrink-0';
            pillDot.className = 'w-2.5 h-2.5 rounded-full bg-plum animate-pulse';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-plum-soft text-plum shrink-0';
            progressBar.className = 'h-full rounded-full bg-plum transition-all duration-300';
            currentText.textContent = job.current_product_name
                ? `Processing: ${job.current_product_name}`
                : 'Starting background import...';
            errorText.classList.add('hidden');
            dismissBtn.title = 'Cancel import';
        } else if (job.status === 'completed') {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0';
            pillDot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-emerald-100 text-emerald-800 shrink-0';
            progressBar.className = 'h-full rounded-full bg-emerald-500 transition-all duration-300';
            currentText.textContent = `Completed! ${job.imported_count ?? done} products imported safely.`;
            errorText.classList.add('hidden');
            dismissBtn.title = 'Close tracker';
        } else {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0';
            pillDot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-rose-100 text-rose-800 shrink-0';
            progressBar.className = 'h-full rounded-full bg-rose-500 transition-all duration-300';
            currentText.textContent = 'Import paused/stopped.';
            if (job.error_message) {
                errorText.textContent = job.error_message;
                errorText.classList.remove('hidden');
            }
            dismissBtn.title = 'Close tracker';
        }

        applyVisibility();
    };

    const scheduleTick = (delayMs = 200) => {
        if (tickTimer) clearTimeout(tickTimer);
        if (!currentJob || (currentJob.status !== 'pending' && currentJob.status !== 'processing')) return;
        tickTimer = setTimeout(runTick, delayMs);
    };

    const runTick = async () => {
        if (tickInFlight || !currentJob) return;
        if (currentJob.status !== 'pending' && currentJob.status !== 'processing') return;

        tickInFlight = true;
        try {
            const url = tickTemplate.replace('__ID__', currentJob.id);
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
            });
            if (!res.ok) {
                scheduleTick(3000);
                return;
            }
            const data = await res.json();
            if (data.job) {
                render(data.job);
                if (data.job.status === 'pending' || data.job.status === 'processing') {
                    scheduleTick(150);
                }
            }
        } catch (e) {
            scheduleTick(3000);
        } finally {
            tickInFlight = false;
        }
    };

    const fetchStatus = async () => {
        try {
            const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            render(data.job || null);
            if (data.job && (data.job.status === 'pending' || data.job.status === 'processing')) {
                scheduleTick(300);
            }
        } catch (e) {}
    };

    minBtn?.addEventListener('click', () => setMinimized(true));
    pill?.addEventListener('click', () => setMinimized(false));

    dismissBtn?.addEventListener('click', async () => {
        if (!currentJob) return;
        const isActive = currentJob.status === 'pending' || currentJob.status === 'processing';
        if (isActive && !confirm('Stop this background bulk import? Already imported products will stay safe.')) {
            return;
        }
        try {
            const url = dismissTemplate.replace('__ID__', currentJob.id);
            await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
            });
        } catch (e) {}
        if (tickTimer) clearTimeout(tickTimer);
        currentJob = null;
        applyVisibility();
    });

    fetchStatus();
})();
</script>
@endauth
