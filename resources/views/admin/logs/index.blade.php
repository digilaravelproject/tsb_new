@extends('layouts.admin')

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex items-center justify-between">
            <h2 class="text-sm font-semibold text-ink">{{ $pageTitle ?? 'Activity Logs' }}</h2>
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
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-plum-soft text-plum">
                                    {{ ucfirst((string) ($log->status ?? 'logged')) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs text-ink-muted tabular-nums">
                                {{ optional($log->created_at)->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-xs text-ink-muted">No logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
