@extends('layouts.admin')

@section('header-actions')
    <div class="flex items-center gap-3">
        <span class="text-xs text-ink-muted">Total Products: <strong class="text-ink">{{ $totalProducts }}</strong></span>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink">&larr; All Products</a>
    </div>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-6">
        <form action="{{ route('admin.products.bulk_export.download') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-4">
                <label class="inline-flex items-center gap-2.5 text-sm font-bold text-ink cursor-pointer select-none">
                    <input type="checkbox" id="export-select-all" checked onchange="toggleAllExportCols(this.checked)"
                           class="w-4 h-4 rounded border-border-subtle text-plum focus:ring-plum">
                    <span>Select Columns</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach ($columns as $key => $label)
                        <label class="flex items-center gap-2.5 text-xs font-medium text-ink cursor-pointer hover:text-plum select-none">
                            <input type="checkbox" name="columns[]" value="{{ $key }}" checked
                                   onchange="syncSelectAllExport()"
                                   class="export-col-cb w-4 h-4 rounded border-border-subtle text-plum focus:ring-plum">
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
                    class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white font-semibold text-sm py-3 px-4 transition-colors cursor-pointer">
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
