@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.offers.create') }}"
       class="inline-flex items-center gap-1.5 rounded-full bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2 shadow-xs transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add New Offer
    </a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)] overflow-hidden">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-plum-soft/30 to-surface">
            <div class="flex items-center gap-3">
                <h2 class="font-serif text-lg font-semibold text-ink">All Offers</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gold-soft text-ink border border-gold/30 tabular-nums">
                    {{ $offers->total() }} total
                </span>
            </div>

            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search offer name..."
                       class="w-56 rounded-full border border-border-subtle bg-white px-4 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <select name="status" class="rounded-full border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Paused</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.offers.index') }}" class="text-xs font-medium text-ink-muted hover:text-plum px-2.5 py-1.5 transition-colors">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/80 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Offer</th>
                        <th class="px-6 py-3.5 font-semibold">Discount</th>
                        <th class="px-6 py-3.5 font-semibold">Schedule</th>
                        <th class="px-6 py-3.5 font-semibold">Products</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($offers as $offer)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-14 rounded-xl border border-border-subtle bg-canvas overflow-hidden shrink-0 shadow-xs">
                                        @if ($offer->banner_image)
                                            <img src="{{ asset($offer->banner_image) }}" alt="" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-ink">{{ $offer->name }}</p>
                                        @if ($offer->show_countdown)
                                            <span class="inline-flex items-center gap-1 mt-1 text-[10px] px-2 py-0.5 rounded-full bg-gold-soft text-ink border border-gold/40 font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gold"></span>
                                                Countdown
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-plum">
                                {{ $offer->discount_type === 'percent' ? rtrim(rtrim((string) $offer->amount, '0'), '.') . '%' : '₹' . number_format((float) $offer->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 text-xs text-ink-muted">
                                <div class="font-medium text-ink">{{ $offer->starts_at ? $offer->starts_at->format('d M Y, h:i A') : 'Immediate' }}</div>
                                <div class="text-[11px] mt-0.5">to {{ $offer->ends_at ? $offer->ends_at->format('d M Y, h:i A') : 'No End Date' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-canvas border border-border-subtle text-xs font-semibold text-ink tabular-nums">
                                    {{ $offer->products_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.offers.toggle', $offer->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cursor-pointer group" title="Click to toggle status">
                                        @if ($offer->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 group-hover:bg-emerald-100 transition-colors">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-canvas text-ink-muted border border-border-subtle group-hover:border-plum/30 transition-colors">
                                                <span class="w-1.5 h-1.5 rounded-full bg-ink-muted/50"></span>
                                                Paused
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.offers.edit', $offer->id) }}"
                                       class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-white text-xs font-semibold text-ink hover:border-plum hover:text-plum hover:bg-plum-soft/40 transition-colors">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.offers.destroy', $offer->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this offer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-white text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="max-w-xs mx-auto space-y-2.5">
                                    <div class="w-11 h-11 rounded-full bg-plum-soft text-plum border border-plum/15 flex items-center justify-center mx-auto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                                    </div>
                                    <p class="font-serif text-base font-semibold text-ink">No offers created yet</p>
                                    <p class="text-xs text-ink-muted">Launch a curated sale or flash event to highlight boutique collections.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($offers->hasPages())
            <div class="px-6 py-4 border-t border-border-subtle bg-canvas/30">
                {{ $offers->links() }}
            </div>
        @endif
    </div>
@endsection
