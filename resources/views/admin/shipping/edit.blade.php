@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="font-serif text-2xl font-bold text-ink">Edit Shipping Method</h1>
                <p class="text-xs text-ink-muted mt-1">{{ $shippingMethod->name }} (ID: {{ $shippingMethod->id }})</p>
            </div>
            <a href="{{ route('admin.shipping.index') }}" class="text-xs font-medium text-plum hover:underline">← Back to Shipping</a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</div>
        @endif

        <div class="bg-surface border border-border-subtle rounded-2xl p-6">
            <form action="{{ route('admin.shipping.update', $shippingMethod) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="shipping_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="shipping_name" type="text" name="name" value="{{ old('name', $shippingMethod->name) }}" required
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div>
                    <label for="shipping_description" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Description (optional)</label>
                    <input id="shipping_description" type="text" name="description" value="{{ old('description', $shippingMethod->description) }}"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="shipping_charge" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Charge (&#8377;)</label>
                        <input id="shipping_charge" type="number" step="0.01" min="0" name="charge" value="{{ old('charge', $shippingMethod->charge) }}" required
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <p class="text-[11px] text-ink-muted mt-1">Shipping fee shown to the customer.</p>
                    </div>
                    <div>
                        <label for="shipping_free_above" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Free Above Amount (&#8377;)</label>
                        <input id="shipping_free_above" type="number" step="0.01" min="0" name="free_above_amount"
                               value="{{ old('free_above_amount', $shippingMethod->free_above_amount) }}"
                               placeholder="e.g. 999 (leave empty = no free shipping)"
                               class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                        <p class="text-[11px] text-ink-muted mt-1">Order subtotal &#8805; this = free shipping.</p>
                    </div>
                </div>

                <div>
                    <label for="shipping_estimated_days" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Estimated Delivery</label>
                    <input id="shipping_estimated_days" type="text" name="estimated_days" value="{{ old('estimated_days', $shippingMethod->estimated_days) }}"
                           placeholder="e.g. 2-4 business days"
                           class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>

                <label class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-canvas/40 hover:border-plum/30 px-3.5 py-2.5 cursor-pointer select-none transition-colors">
                    <span class="text-xs font-semibold text-ink">Active (visible at checkout)</span>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shippingMethod->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-border-subtle accent-[#78051F] cursor-pointer">
                </label>

                <div class="flex items-center gap-3 pt-1">
                    <button type="submit" class="rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium px-5 py-2.5 transition-colors cursor-pointer">
                        Save Changes
                    </button>
                    <a href="{{ route('admin.shipping.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
