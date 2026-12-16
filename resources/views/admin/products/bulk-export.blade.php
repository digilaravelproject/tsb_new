@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-3">
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">Total Products: {{ $totalProducts }}</span>
        <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-xl border border-border-subtle bg-surface text-xs font-semibold text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">&larr; All Products</a>
    </div>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-6 shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="border-b border-border-subtle pb-3">
            <h2 class="font-serif text-lg font-semibold text-ink">Configure Export Columns</h2>
            <p class="text-xs text-ink-muted mt-0.5">Select the fields and optional ID range to include in your CSV export.</p>
        </div>

        <form action="{{ route('admin.products.bulk_export.download') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-4">
                <label class="inline-flex items-center gap-2.5 text-sm font-bold text-ink cursor-pointer select-none">
                    <input type="checkbox" id="export-select-all" checked onchange="toggleAllExportCols(this.checked)"
                           class="tsb-raw-checkbox w-4 h-4 rounded border-border-subtle accent-[#78051F] cursor-pointer">
                    <span>Select Columns</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach ($columns as $key => $label)
                        <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer hover:text-plum select-none">
                            <input type="checkbox" name="columns[]" value="{{ $key }}" checked
                                   onchange="syncSelectAllExport()"
                                   class="tsb-raw-checkbox export-col-cb w-4 h-4 rounded border-border-subtle accent-[#78051F] cursor-pointer">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-border-subtle space-y-2">
                <div class="flex items-center gap-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-ink-muted">ID Range</label>
                    <span class="text-[11px] text-ink-muted">(Optional — leave blank to export all)</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-0 rounded-xl border border-border-subtle overflow-hidden bg-white">
                    <input type="number" name="from_id" min="1" placeholder="From ID"
                           class="w-full px-3.5 py-2.5 text-sm text-ink border-b sm:border-b-0 sm:border-r border-border-subtle focus:outline-none">
                    <input type="number" name="to_id" min="1" placeholder="To ID"
                           class="w-full px-3.5 py-2.5 text-sm text-ink focus:outline-none">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer shadow-xs">
                Export CSV
            </button>
        </form>
    </div>

    <script>
        function toggleAllExportCols(checked) {
            document.querySelectorAll('.export-col-cb').forEach(cb => cb.checked = checked);
        }
        function syncSelectAllExport() {
            const all = Array.from(document.querySelectorAll('.export-col-cb'));
            document.getElementById('export-select-all').checked = all.every(cb => cb.checked);
        }
    </script>
@endsection
