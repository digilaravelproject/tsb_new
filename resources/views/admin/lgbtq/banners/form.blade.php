@extends('layouts.admin')

@section('header-actions')
    <a href="{{ route('admin.lgbtq_banners.index') }}" class="px-3.5 py-1.5 rounded-lg border border-border-subtle bg-white text-xs font-semibold text-ink hover:bg-canvas">
        &larr; Back
    </a>
@endsection

@section('content')
    @php
        $isEdit = $banner->exists;
        $existingImages = array_values($banner->images ?? []);
    @endphp

    <style>
        .tsb-switch input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
        .tsb-track { position: relative; display: inline-flex; align-items: center; width: 38px; height: 20px; border-radius: 9999px; background-color: #CBD5E1; transition: background-color 0.18s ease; flex-shrink: 0; }
        .tsb-knob { position: absolute; top: 2px; left: 2px; width: 16px; height: 16px; border-radius: 9999px; background-color: #FFFFFF; box-shadow: 0 1px 2px rgba(15,23,42,0.2); transition: transform 0.18s ease; }
        .tsb-switch input:checked + .tsb-track { background-color: #4A1D33; }
        .tsb-switch input:checked + .tsb-track .tsb-knob { transform: translateX(18px); }
    </style>

    <form action="{{ $isEdit ? route('admin.lgbtq.banners.update', $banner->id) : route('admin.lgbtq.banners.store') }}"
          method="POST" enctype="multipart/form-data" class="bg-surface border border-border-subtle rounded-2xl p-6 space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="redirect_to" value="banners">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}" required placeholder="e.g. Pride Spotlight Banners"
                       class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Layout Type</label>
                <select name="type" class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
                    <option value="1" @selected((int) old('type', $banner->type) === 1)>3-Column Grid (Type 1)</option>
                    <option value="2" @selected((int) old('type', $banner->type) === 2)>2-Column Split (Type 2)</option>
                    <option value="3" @selected((int) old('type', $banner->type) === 3)>Single Wide Banner (Type 3)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                       class="w-full rounded-xl border border-border-subtle bg-white px-3.5 py-2 text-sm text-ink focus:border-plum focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-border-subtle">
            @for ($i = 0; $i < 3; $i++)
                @php $slot = $existingImages[$i] ?? null; @endphp
                <div class="rounded-xl border border-border-subtle bg-canvas/30 p-4 space-y-3">
                    <p class="text-xs font-bold text-ink">Banner Slot #{{ $i + 1 }}</p>
                    <label class="relative group block w-full h-32 rounded-xl border border-dashed border-border-subtle bg-white hover:border-plum flex items-center justify-center overflow-hidden cursor-pointer">
                        <img id="lgbtq-slot-preview-{{ $i }}" src="{{ $slot && !empty($slot['image']) ? asset($slot['image']) : '' }}" alt=""
                             class="{{ $slot && !empty($slot['image']) ? '' : 'hidden' }} w-full h-full object-cover">
                        <span id="lgbtq-slot-ph-{{ $i }}" class="{{ $slot && !empty($slot['image']) ? 'hidden' : '' }} text-xs font-medium text-ink-muted">+ Upload Banner</span>
                        <input type="file" name="image_files[{{ $i }}]" accept="image/*" class="hidden"
                               onchange="previewLgbtqSlot(this, {{ $i }})">
                    </label>
                    <div>
                        <label class="block text-[11px] font-semibold text-ink-muted mb-1">Target Link</label>
                        <input type="text" name="links[{{ $i }}]" value="{{ old("links.{$i}", $slot['link'] ?? '/lgbtq') }}" placeholder="/lgbtq"
                               class="w-full rounded-lg border border-border-subtle bg-white px-3 py-1.5 text-xs text-ink focus:border-plum focus:outline-none">
                    </div>
                </div>
            @endfor
        </div>

        <div class="flex items-center justify-between pt-2 border-t border-border-subtle">
            <label class="tsb-switch inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))>
                <span class="tsb-track"><span class="tsb-knob"></span></span>
                <span class="text-xs font-semibold text-ink">Active on LGBTQ+ Page</span>
            </label>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-plum hover:bg-plum-dark text-white text-xs font-semibold cursor-pointer">
                {{ $isEdit ? 'Save Changes' : 'Create Banner Group' }}
            </button>
        </div>
    </form>

    <script>
        function previewLgbtqSlot(input, idx) {
            if (!input.files || !input.files[0]) return;
            const img = document.getElementById('lgbtq-slot-preview-' + idx);
            const ph = document.getElementById('lgbtq-slot-ph-' + idx);
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            if (ph) ph.classList.add('hidden');
        }
    </script>
@endsection
