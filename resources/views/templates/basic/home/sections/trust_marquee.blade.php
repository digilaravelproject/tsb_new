<!-- ==========================================================================
     8. SCROLLING MARQUEE ("ONLINE SUPPORT ——— FLEXIBLE PAYMENT...")
     ========================================================================== -->
@php
    $tmEnabled = $homeTrustMarquee['enabled'] ?? filter_var(\App\Models\Setting::getValue('home_trust_marquee_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $tmItems = $homeTrustMarquee['items'] ?? null;
    if ($tmItems === null) {
        $rawTrust = \App\Models\Setting::getValue('home_trust_marquee_items', null);
        $tmItems = $rawTrust !== null
            ? (json_decode((string) $rawTrust, true) ?: [])
            : [
                ['text' => 'ONLINE SUPPORT', 'italic' => false],
                ['text' => 'FLEXIBLE PAYMENT', 'italic' => true],
                ['text' => 'FREE SHIPPING', 'italic' => false],
                ['text' => 'EASY REFUND', 'italic' => true],
            ];
    }
    $tmItems = array_values(array_filter((array) $tmItems, fn ($row) => is_array($row) && trim((string) ($row['text'] ?? '')) !== ''));
@endphp
@if($tmEnabled && count($tmItems) > 0)
<style>
    .z-marquee-bar {
        padding: 28px 0 !important;
        margin-bottom: 0 !important;
    }
    .z-marquee-bar .z-marquee-text {
        font-size: 18px !important;
        letter-spacing: 0.14em !important;
    }
</style>
<div class="z-marquee-bar">
    <div class="z-marquee-track">
        @for($t = 0; $t < 2; $t++)
            <div class="z-marquee-item" @if($t === 1) aria-hidden="true" @endif>
                @for($r = 0; $r < 2; $r++)
                    @foreach($tmItems as $tmItem)
                        <span class="z-marquee-text @if(!empty($tmItem['italic'])) is-italic @endif">{{ trim((string) $tmItem['text']) }}</span>
                        <span class="z-marquee-line"></span>
                    @endforeach
                @endfor
            </div>
        @endfor
    </div>
</div>
@endif

