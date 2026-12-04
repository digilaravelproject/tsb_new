@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-surface border border-border-subtle rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-border-subtle">
                <h2 class="text-sm font-semibold text-ink">Shipping Methods</h2>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($shippingMethods ?? [] as $method)
                    <div class="px-5 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-ink">{{ $method->name }}</p>
                            <p class="text-xs text-ink-muted">{{ $method->estimated_days ?? '2-5 business days' }}</p>
                        </div>
                        <p class="text-sm font-medium tabular-nums">&#8377;{{ number_format((float) ($method->charge ?? 0), 2) }}</p>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-xs text-ink-muted">No shipping methods configured.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-border-subtle rounded-2xl p-6 h-fit">
            <h2 class="text-sm font-semibold text-ink mb-4">Add Shipping Method</h2>
            <form action="{{ Route::has('admin.shipping.store') ? route('admin.shipping.store') : '#' }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Name</label>
                    <input type="text" name="name" placeholder="Express Discreet Delivery" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Charge (&#8377;)</label>
                    <input type="number" step="0.01" name="charge" value="0" required class="w-full rounded-xl border border-border-subtle bg-canvas/50 px-3.5 py-2.5 text-sm text-ink">
                </div>
                <button type="submit" class="w-full rounded-xl bg-plum hover:bg-plum-dark text-white text-sm font-medium py-2.5 transition-colors cursor-pointer">
                    Save Method
                </button>
            </form>
        </div>
    </div>
@endsection
