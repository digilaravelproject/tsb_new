@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="font-serif text-lg font-semibold text-ink">Shipping Methods</h2>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($shippingMethods ?? [] as $method)
                    <div class="px-5 py-4 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ $method->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $method->estimated_days ?: '2-5 business days' }}</p>
                        </div>
                        <div class="flex items-center gap-4 shrink-0">
                            <p class="text-sm font-semibold tabular-nums text-ink">&#8377;{{ number_format((float) ($method->charge ?? 0), 2) }}</p>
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
            <form action="{{ Route::has('admin.shipping.store') ? route('admin.shipping.store') : '#' }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="shipping_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input id="shipping_name" type="text" name="name" value="{{ old('name') }}" placeholder="Express Discreet Delivery" required class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label for="shipping_charge" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Charge (&#8377;)</label>
                    <input id="shipping_charge" type="number" step="0.01" min="0" name="charge" value="{{ old('charge', 0) }}" required class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <div>
                    <label for="shipping_estimated_days" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Estimated Delivery</label>
                    <input id="shipping_estimated_days" type="text" name="estimated_days" value="{{ old('estimated_days') }}" placeholder="e.g. 2-4 business days" class="w-full rounded-xl border border-[#DEC8C3] bg-white px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none">
                </div>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Save Method
                </button>
            </form>
        </div>
    </div>
@endsection
