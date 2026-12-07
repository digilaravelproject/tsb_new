@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.products.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink">&larr; All Products</a>
@endsection

@section('content')
    <div class="bg-surface border border-border-subtle rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                @foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $val => $label)
                    <a href="{{ route('admin.products.reviews', $val ? ['status' => $val] : []) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ request('status', '') === $val ? 'bg-plum text-white' : 'bg-canvas text-ink-muted hover:text-ink' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <p class="text-xs text-ink-muted tabular-nums">{{ $reviews->total() }} reviews</p>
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
                                <p class="font-semibold text-amber-600">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', max(0, 5 - (int) $review->rating)) }}</p>
                                @if ($review->title)
                                    <p class="font-semibold text-ink mt-0.5">{{ $review->title }}</p>
                                @endif
                                <p class="text-ink-muted mt-0.5">{{ $review->comment }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                    $badge = match ($review->status) {
                                        'approved' => 'bg-emerald-50 text-emerald-700',
                                        'rejected' => 'bg-rose-50 text-rose-700',
                                        default => 'bg-amber-50 text-amber-800',
                                    };
                                @endphp
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $badge }}">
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
                            <td colspan="5" class="px-5 py-12 text-center text-xs text-ink-muted">No product reviews found.</td>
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
