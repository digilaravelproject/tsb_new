@extends('layouts.admin')

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="px-6 py-4 border-b border-border-subtle flex items-center justify-between">
            <h2 class="font-serif text-lg font-semibold text-ink">{{ $pageTitle ?? 'Activity Logs' }}</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Reference</th>
                        <th class="px-5 py-3 font-semibold">Gateway / Channel</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($logs ?? [] as $log)
                        <tr class="hover:bg-canvas/50">
                            <td class="px-5 py-3.5 font-mono text-xs text-ink">{{ $log->reference ?? $log->recipient ?? $log->id }}</td>
                            <td class="px-5 py-3.5 text-xs text-ink-muted">{{ $log->gateway ?? $log->provider ?? 'System' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-plum-soft text-plum border border-plum/15">
                                    {{ ucfirst((string) ($log->status ?? 'logged')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs text-ink-muted tabular-nums">
                                {{ optional($log->created_at)->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-14 text-center">
                                <div class="max-w-xs mx-auto space-y-1.5">
                                    <p class="font-serif text-base font-semibold text-ink">No Logs Recorded</p>
                                    <p class="text-xs text-ink-muted">System integration and gateway activity logs will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($logs) && method_exists($logs, 'links') && (! method_exists($logs, 'hasPages') || $logs->hasPages()))
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
