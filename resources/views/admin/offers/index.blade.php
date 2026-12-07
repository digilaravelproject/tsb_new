@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.offers.create') }}"
       class="inline-flex items-center gap-1.5 rounded-lg bg-plum hover:bg-plum-dark text-white text-xs font-semibold px-4 py-2 transition-colors">
        + Add New Offer
    </a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search offer name..."
                       class="w-56 rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-xs text-ink focus:border-plum focus:outline-none">
                <select name="status" class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs text-ink">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Paused</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-border-subtle text-xs font-medium text-ink hover:bg-canvas cursor-pointer">Filter</button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.offers.index') }}" class="text-xs text-ink-muted hover:text-ink px-2">Reset</a>
                @endif
            </form>
            <p class="text-xs text-ink-muted tabular-nums">{{ $offers->total() }} offers</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Offer</th>
                        <th class="px-5 py-3 font-semibold">Discount</th>
                        <th class="px-5 py-3 font-semibold">Schedule</th>
                        <th class="px-5 py-3 font-semibold">Products</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($offers as $offer)
                        <tr class="hover:bg-canvas/40">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-13 rounded-lg border border-border-subtle bg-canvas overflow-hidden shrink-0">
                                        @if ($offer->banner_image)
                                            <img src="{{ asset($offer->banner_image) }}" alt="" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-ink">{{ $offer->name }}</p>
                                        @if ($offer->show_countdown)
                                            <span class="inline-block mt-0.5 text-[10px] px-1.5 py-0.5 rounded bg-amber-50 text-amber-800 font-semibold">Countdown</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-ink">
                                {{ $offer->discount_type === 'percent' ? rtrim(rtrim((string) $offer->amount, '0'), '.') . '%' : '₹' . number_format((float) $offer->amount, 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink-muted">
                                <div>{{ $offer->starts_at ? $offer->starts_at->format('d M Y, h:i A') : 'Immediate' }}</div>
                                <div class="text-[11px]">to {{ $offer->ends_at ? $offer->ends_at->format('d M Y, h:i A') : 'No End Date' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-ink tabular-nums">
                                {{ $offer->products_count }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.offers.toggle', $offer->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cursor-pointer">
                                        @if ($offer->is_active)
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Active</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-stone-100 text-ink-muted">Paused</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.offers.edit', $offer->id) }}" class="text-xs font-semibold text-plum hover:underline">Edit</a>
                                <form action="{{ route('admin.offers.destroy', $offer->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this offer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-700 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-ink-muted">
                                No offers created yet. Click <strong>+ Add New Offer</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($offers->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $offers->links() }}
            </div>
        @endif
    </div>
@endsection
