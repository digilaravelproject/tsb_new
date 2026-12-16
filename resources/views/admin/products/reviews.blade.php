@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.products.index') }}" class="px-3.5 py-2 rounded-xl border border-border-subtle bg-surface text-xs font-semibold text-ink hover:border-plum/40 hover:text-plum hover:bg-plum-soft/40 transition-colors">&larr; All Products</a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_-6px_rgba(120,5,31,0.06)]">
        <div class="px-6 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                    <a href="{{ route('admin.products.reviews', $val ? ['status' => $val] : []) }}"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-colors {{ request('status', '') === $val ? 'bg-plum text-white shadow-xs' : 'bg-canvas text-ink-muted hover:text-ink border border-border-subtle' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gold-soft text-amber-900 border border-gold/30 tabular-nums">{{ $reviews->total() }} reviews</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-canvas/70 text-[11px] uppercase tracking-wider text-ink-muted border-b border-border-subtle">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Product</th>
                        <th class="px-5 py-3 font-semibold">Reviewer</th>
                        <th class="px-5 py-3 font-semibold">Rating &amp; Comment</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($reviews as $review)
                        <tr class="hover:bg-canvas/40">
                            <td class="px-5 py-3.5 text-xs font-semibold text-ink">
                                @if ($review->product)
                                    <a href="{{ route('admin.products.edit', $review->product->id) }}" class="text-plum hover:underline">
                                        {{ $review->product->name }}
                                    </a>
                                @else
                                    <span class="text-ink-muted">Deleted Product</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink">
                                {{ $review->user?->name ?? $review->reviewer_name ?? 'Guest' }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-ink max-w-md">
                                <p class="font-semibold text-gold tracking-wide">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}</p>
                                @if ($review->title)
                                    <p class="font-semibold text-ink mt-0.5">{{ $review->title }}</p>
                                @endif
                                <p class="text-ink-muted mt-0.5">{{ $review->comment }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                    $badge = match ($review->status) {
                                        'approved' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                                        'rejected' => 'bg-rose-50 text-rose-800 border border-rose-200',
                                        default => 'bg-gold-soft text-amber-900 border border-gold/30',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $badge }}">
                                    {{ $review->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                                @if ($review->status !== 'approved')
                                    <form action="{{ route('admin.products.reviews.status', $review->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="text-xs font-semibold text-emerald-700 hover:underline cursor-pointer">Approve</button>
                                    </form>
                                @endif
                                @if ($review->status !== 'rejected')
                                    <form action="{{ route('admin.products.reviews.status', $review->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="text-xs font-semibold text-amber-700 hover:underline cursor-pointer">Reject</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.products.reviews.destroy', $review->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="max-w-xs mx-auto space-y-1.5">
                                    <p class="font-serif text-base font-semibold text-ink">No Reviews Yet</p>
                                    <p class="text-xs text-ink-muted">Customer product reviews matching this filter will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reviews->hasPages())
            <div class="px-5 py-4 border-t border-border-subtle">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
@endsection
