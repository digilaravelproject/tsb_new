@php
    $mqEnabled = old('home_marquee_enabled', $settings['home_marquee_enabled'] ?? '1');
    $mqSolid = old('home_marquee_solid_text', $settings['home_marquee_solid_text'] ?? 'EVERYDAY ESSENTIALS');
    $mqStroke = old('home_marquee_stroke_text', $settings['home_marquee_stroke_text'] ?? 'SEASONAL EDITS');
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-5">
    <div class="border-b border-border-subtle pb-4">
        <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Categories &amp; Text Marquee</h2>
        <p class="text-sm text-ink-muted mt-1">Controls the lime-green scrolling banner text above the category pills. Category cards auto-populate from active parent categories with published products.</p>
    </div>

    <label class="inline-flex items-center gap-2.5 h-10 px-3.5 rounded-lg border border-border-subtle bg-canvas/40 text-sm font-medium text-ink cursor-pointer">
        <input type="hidden" name="home_marquee_enabled" value="0">
        <input type="checkbox" name="home_marquee_enabled" value="1" @checked(filter_var($mqEnabled, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum focus:ring-plum">
        <span>Show scrolling headline row inside section</span>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="home_marquee_solid_text" class="block text-xs font-medium text-ink-muted mb-1">Solid Text</label>
            <input id="home_marquee_solid_text" type="text" name="home_marquee_solid_text" value="{{ $mqSolid }}" maxlength="80"
                   placeholder="EVERYDAY ESSENTIALS"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
        <div>
            <label for="home_marquee_stroke_text" class="block text-xs font-medium text-ink-muted mb-1">Outline / Stroke Text</label>
            <input id="home_marquee_stroke_text" type="text" name="home_marquee_stroke_text" value="{{ $mqStroke }}" maxlength="80"
                   placeholder="SEASONAL EDITS"
                   class="w-full h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        </div>
    </div>

    <div class="rounded-lg border border-border-subtle bg-canvas/30 px-4 py-3 flex flex-wrap items-center justify-between gap-2">
        <p class="text-xs text-ink-muted">Want to change category images or names shown in the pills?</p>
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-plum hover:underline">Manage Categories &rarr;</a>
    </div>
</div>
