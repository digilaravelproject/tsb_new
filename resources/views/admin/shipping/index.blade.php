@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="font-serif text-lg font-semibold text-ink">Shipping Methods</h2>
                <p class="text-xs text-ink-muted mt-0.5">Manage delivery charges &amp; free-shipping rules shown at checkout.</p>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($shippingMethods ?? [] as $method)
                    <div class="px-5 py-4">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <p class="text-sm font-medium text-ink">{{ $method->name }}</p>
                                    @if ($method->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-canvas text-ink-muted border border-border-subtle">Disabled</span>
                                    @endif
                                </div>
                                <p class="text-xs text-ink-muted mt-0.5">{{ $method->estimated_days ?: '2-5 business days' }}</p>
                                <p class="text-xs text-ink-muted mt-1">
                                    @if ($method->free_above_amount !== null && (float) $method->free_above_amount > 0)
                                        Free shipping on orders &#8805; &#8377;{{ number_format((float) $method->free_above_amount, 2) }}
                                    @else
                                        No free-shipping threshold
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-4 shrink-0">
                                <div class="text-right">
                                    <p class="text-sm font-semibold tabular-nums text-ink">&#8377;{{ number_format((float) ($method->charge ?? 0), 2) }}</p>
                                    <p class="text-[10px] uppercase tracking-wider text-ink-muted">Shipping fee</p>
                                </div>
                                <a href="{{ route('admin.shipping.edit', $method) }}"
                                   class="px-3 py-1.5 rounded-lg border border-plum/25 bg-plum-soft/70 text-xs font-medium text-plum hover:bg-plum hover:text-white transition-colors cursor-pointer">
                                    Edit
                                </a>
                                @if (Route::has('admin.shipping.destroy'))
                                    <form action="{{ route('admin.shipping.destroy', $method) }}" method="POST"
                                          onsubmit="return confirm('Remove shipping method &quot;{{ addslashes($method->name) }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-xs font-medium text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-14 text-center">
                        <div class="max-w-xs mx-auto space-y-1.5">
                            <p class="font-serif text-base font-semibold text-ink">No Shipping Methods Yet</p>
                            <p class="text-xs text-ink-muted">Add your first delivery tier or flat-rate shipping method using the form on the right.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="font-serif text-lg font-semibold text-ink mb-4">Add Shipping Method</h2>
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</div>
            @endif
            <form action="{{ Route::has('admin.shipping.store') ? route('admin.shipping.store') : '#' }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="shipping_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="shipping_name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Standard Delivery" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label for="shipping_charge" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Charge (&#8377;)</label>
                    <input id="shipping_charge" type="number" step="0.01" min="0" name="charge" value="{{ old('charge', 0) }}" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    <p class="text-[11px] text-ink-muted mt-1">This fee is shown to the customer at checkout.</p>
                </div>
                <div>
                    <label for="shipping_free_above" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Free Above Amount (&#8377;)</label>
                    <input id="shipping_free_above" type="number" step="0.01" min="0" name="free_above_amount"
                           value="{{ old('free_above_amount') }}" placeholder="e.g. 999 (leave empty = no free shipping)"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                    <p class="text-[11px] text-ink-muted mt-1">If order subtotal reaches this amount, shipping becomes free.</p>
                </div>
                <div>
                    <label for="shipping_estimated_days" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Estimated Delivery</label>
                    <input id="shipping_estimated_days" type="text" name="estimated_days" value="{{ old('estimated_days') }}" placeholder="e.g. 2-4 business days"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
                    <span class="text-xs font-semibold text-ink">Active (visible at checkout)</span>
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded border-border-subtle accent-[#78051F] cursor-pointer">
                </label>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Save Method
                </button>
            </form>
        </div>
    </div>
@endsection
