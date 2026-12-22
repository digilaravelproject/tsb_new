@php
    $tmEnabled = old('home_trust_marquee_enabled', $settings['home_trust_marquee_enabled'] ?? '1');
    $tmList = old('home_trust_marquee_items_list', $homeTrustMarqueeItems ?? []);
@endphp

<div class="bg-surface border border-border-subtle rounded-xl p-6 space-y-5">
    <input type="hidden" name="home_trust_marquee_present" value="1">

    <div class="border-b border-border-subtle pb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-semibold text-ink leading-snug tracking-[-0.01em]">Trust Scrolling Marquee</h2>
            <p class="text-sm text-ink-muted mt-1">Customize the scrolling store highlights bar (e.g. Free Shipping, Easy Refund).</p>
        </div>
        <button type="button" onclick="hpAddTrustItem()"
                class="h-9 px-3 rounded-lg border border-plum/25 bg-plum-soft hover:bg-plum hover:text-white text-plum text-xs font-semibold transition-colors cursor-pointer">
            + Add Phrase
        </button>
    </div>

    <label class="inline-flex items-center gap-2.5 h-10 px-3.5 rounded-lg border border-border-subtle bg-canvas/40 text-sm font-medium text-ink cursor-pointer">
        <input type="hidden" name="home_trust_marquee_enabled" value="0">
        <input type="checkbox" name="home_trust_marquee_enabled" value="1" @checked(filter_var($tmEnabled, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum focus:ring-plum">
        <span>Enable marquee text strip</span>
    </label>

    <div id="hpTrustRows" class="space-y-2">
        @foreach($tmList as $idx => $item)
            <div class="hp-trust-row flex flex-wrap items-center gap-2.5 p-3 rounded-lg border border-border-subtle bg-canvas/30">
                <input type="text" maxlength="60" name="home_trust_marquee_items_list[{{ $idx }}][text]"
                       value="{{ $item['text'] ?? '' }}" placeholder="FREE SHIPPING"
                       class="flex-1 min-w-[180px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-2">
                    <input type="hidden" name="home_trust_marquee_items_list[{{ $idx }}][italic]" value="0">
                    <input type="checkbox" name="home_trust_marquee_items_list[{{ $idx }}][italic]" value="1"
                           @checked(filter_var($item['italic'] ?? false, FILTER_VALIDATE_BOOLEAN)) class="rounded text-plum">
                    <span>Italic</span>
                </label>
                <button type="button" onclick="this.closest('.hp-trust-row').remove()"
                        class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer">
                    Remove
                </button>
            </div>
        @endforeach
    </div>
</div>

<script>
window.hpAddTrustItem = function () {
    const wrap = document.getElementById('hpTrustRows');
    if (!wrap) return;
    const idx = Date.now() + Math.floor(Math.random() * 100);
    const row = document.createElement('div');
    row.className = 'hp-trust-row flex flex-wrap items-center gap-2.5 p-3 rounded-lg border border-border-subtle bg-canvas/30';
    row.innerHTML = `
        <input type="text" maxlength="60" name="home_trust_marquee_items_list[${idx}][text]" placeholder="100% DISCREET"
               class="flex-1 min-w-[180px] h-10 rounded-lg border border-border-subtle bg-white px-3 text-sm text-ink focus:border-plum focus:outline-none">
        <label class="inline-flex items-center gap-1.5 text-xs font-medium text-ink cursor-pointer px-2">
            <input type="hidden" name="home_trust_marquee_items_list[${idx}][italic]" value="0">
            <input type="checkbox" name="home_trust_marquee_items_list[${idx}][italic]" value="1" class="rounded text-plum">
            <span>Italic</span>
        </label>
        <button type="button" onclick="this.closest('.hp-trust-row').remove()"
                class="h-9 px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium cursor-pointer">Remove</button>
    `;
    wrap.appendChild(row);
};
</script>
