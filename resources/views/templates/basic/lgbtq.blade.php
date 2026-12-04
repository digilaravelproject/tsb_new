@extends('Template::layouts.master')
@section('content')

    @include('Template::sections.lgbtq_banner') {{-- Directly include the LGBTQ+ banner --}}
    @include('Template::sections.lgbtq_featured_categories') {{-- Directly include the LGBTQ+ featured categories --}}
    @foreach ($allCollections ?? collect([$collections])->filter() as $collectionData)
        @include('Template::sections.lgbtq_collection', ['data' => $collectionData])
    @endforeach
    @foreach ($promoBanners ?? [] as $promoBannerData)
        @include('Template::sections.promo_banner', ['data' => $promoBannerData])
    @endforeach

    @if ($sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @if (View::exists('Template::sections.' . $sec))
                @include('Template::sections.' . $sec)
            @else
                @php
                    $sectionData = getSectionData($sec, isFrontend: true);
                    // Added a comment to force recompilation
                @endphp

                @if ($sectionData && array_key_exists('section', $sectionData))
                    @include($sectionData['section'], ['data' => @$sectionData['data']])
                @endif
            @endif
        @endforeach
    @endif
<section class="marquee-section py-2" style="background-color: #000000;">
    <div class="marquee-wrapper">
        <div class="marquee-content">
            <span class="marquee-text">
               Discreet Packaging Express Shipping Discreet Packaging Express Shipping Discreet Packaging Express Shipping Discreet Packaging Express Shipping Express Shipping Discreet Packaging 
               Express Shipping Discreet Packaging Express Shipping Discreet Packaging Express Shipping Discreet Packaging Express Shipping Discreet Packaging Express Shipping Discreet Packaging 
                
            </span>
        </div>
    </div>
</section>

    @include('Template::sections.lgbtq_testimonials')

<style>
/* Prevent horizontal scrolling on mobile */
html, body {
    max-width: 100%;
    overflow-x: hidden;
}

.marquee-wrapper {
    overflow: hidden;
    position: relative;
    width: 100%;
}

.marquee-content {
    display: inline-block;
    white-space: nowrap;
    animation: marquee 25s linear infinite;
}

.marquee-text {
    color: #fff;
    font-size: 33px;
    padding: 0 10px;
    word-spacing: 30px;
    font-weight: 600;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* Custom property for rotation like a clock */
@property --angle-popup {
  syntax: '<angle>';
  inherits: false;
  initial-value: 0deg;
}

.modal-content {
  border-radius: 11px !important;
}

/* Rainbow popup border */
.rainbow-popup-border {
  position: relative;
  border-radius: 1rem;
  overflow: hidden;
  border: 3px solid transparent;
  z-index: 0;
}

/* FIXED — ensure pseudo-element is below interactive elements */
.rainbow-popup-border::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 10px !important;
  padding: 4px; /* border thickness */
  background: conic-gradient(from var(--angle-popup) at 50% 50%, 
    #ff0033, #ff9900, #ffee00, #00ff00, #0066ff, #7f00ff, #ff00bf, #ff0033);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  pointer-events: none;
  z-index: 1;
  animation: rainbow-rotate-popup 4s linear infinite;
}

/* Bring modal inner content and close button above the pseudo-element */
.rainbow-popup-border > * {
  position: relative;
  z-index: 3;
}
.rainbow-popup-border .btn-close {
  z-index: 5;
  position: absolute;
}

/* Heading rainbow text */
.rainbow-popup-heading {
  background: conic-gradient(from 0deg at 50% 50%, 
    #ff0033, #ff9900, #ffee00, #00ff00, #0066ff, #7f00ff, #ff00bf, #ff0033);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: rainbow-rotate-popup 4s linear infinite;
}

/* Inputs */
.rainbow-popup-input {
  width: 100%;
  padding: 0.65rem;
  border-radius: 0.25rem;
  border: 1px solid #ccc;
  font-size: 1rem;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}
.rainbow-popup-input:focus {
  border-color: #774b46;
  box-shadow: 0 0 10px rgba(119,75,70,0.2);
  outline: none;
}

/* Rainbow gradient button */
.rainbow-popup-btn {
  position: relative;
  width: 100%;
  padding: 0.6rem 0;
  border-radius: 0.25rem;
  border: none;
  background: #fff; /* White background */
  color: #774b46;
  font-size: 1.1rem;
  font-weight: bold;
  overflow: hidden;
  z-index: 0;
  transition: transform 0.3s ease, opacity 0.3s ease;
}

/* Animated border */
.rainbow-popup-btn::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  padding: 3px;
  background: conic-gradient(from var(--angle-popup) at 50% 50%, 
    #ff0033, #ff9900, #ffee00, #00ff00, #0066ff, #7f00ff, #ff00bf, #ff0033);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  pointer-events: none;
  z-index: 1;
  animation: rainbow-rotate-popup 4s linear infinite;
}

/* Bring text above pseudo-element */
.rainbow-popup-btn span {
  position: relative;
  z-index: 2;
}

/* Hover effect */
.rainbow-popup-btn:hover {
  transform: translateY(-2px);
  opacity: 0.95;
}

/* Keyframes for clockwise rotation */
@keyframes rainbow-rotate-popup {
  from { --angle-popup: 0deg; }
  to { --angle-popup: 360deg; }
}
</style>


@endsection

@push('style-lib')
    <link href="{{ asset($activeTemplateTrue . 'css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset($activeTemplateTrue . 'css/product-details.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/xzoom/xzoom.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/lgbtq-custom.css') }}"> {{-- NEW: Include your custom CSS --}}
@endpush

@push('script-lib')
    <script src="{{ asset($activeTemplateTrue . 'js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/owl-carousel.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/xzoom.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/magnific-popup.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/setup.js') }}"></script>
@endpush
