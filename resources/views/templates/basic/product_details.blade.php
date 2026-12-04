@extends('Template::layouts.master')

@section('content')
    <div class="shopify-product-details-page sinderella-product-page py-3 py-lg-4">
        <div class="container">
            {{-- Breadcrumbs --}}
            <nav aria-label="breadcrumb" class="sinderella-breadcrumb-nav mb-3 mb-lg-4">
                <ol class="sinderella-breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="las la-home me-1"></i>@lang('Home')</a></li>
                    <li class="separator">/</li>
                    <li><a href="{{ route('product.all') }}">@lang('Shop')</a></li>
                    @if ($product->categories && $product->categories->count())
                        <li class="separator">/</li>
                        <li><a href="{{ $product->categories->first()->shopLink() }}">{{ __($product->categories->first()->name) }}</a></li>
                    @endif
                    <li class="separator">/</li>
                    <li class="current" aria-current="page">{{ Str::limit(__($product->name), 40) }}</li>
                </ol>
            </nav>

            {{-- Main Content (Gallery + Details Form) --}}
            <div class="row g-4 g-xl-5">
                <div class="col-12">
                    @include($activeTemplate . 'partials.quick_view')
                </div>

                {{-- 2. Full-Width Luxury Tabbed Section (Editorial Minimalist Underline Tabs) --}}
                <div class="col-12 mt-3 mt-md-5 pt-1 pt-md-3">
                    <div class="luxury-tabs-wrapper">
                        <ul class="nav luxury-editorial-tabs justify-content-start justify-content-md-center" id="productInfoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-story-btn" data-bs-toggle="tab" data-bs-target="#tab-story" type="button" role="tab">
                                    <i class="las la-feather-alt me-1.5 fs-15"></i>@lang('Description & Details')
                                </button>
                            </li>
                            @if ($product->specification && $product->productType)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tab-specs-btn" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab">
                                        <i class="las la-list-alt me-1.5 fs-15"></i>@lang('Specifications')
                                    </button>
                                </li>
                            @endif
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-shipping-btn" data-bs-toggle="tab" data-bs-target="#tab-shipping" type="button" role="tab">
                                    <i class="las la-shield-alt me-1.5 fs-15"></i>@lang('Discreet Shipping & Returns')
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-faq-btn" data-bs-toggle="tab" data-bs-target="#tab-faq" type="button" role="tab">
                                    <i class="las la-question-circle me-1.5 fs-15"></i>@lang('FAQs')
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content luxury-tab-content-card" id="productInfoTabsContent">
                            {{-- Tab 1: Product Story & Description --}}
                            <div class="tab-pane fade show active" id="tab-story" role="tabpanel">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-7">
                                        @if ($product->categories && $product->categories->count())
                                            <span class="text-uppercase fw-bold text-plum fs-11 letter-spacing-1 mb-2 d-block">{{ __($product->categories->first()->name) }}</span>
                                        @endif
                                        <h4 class="fw-bold mb-3 font-serif text-dark fs-22">{{ __($product->name) }}</h4>
                                        <div class="product-description-content fs-14 text-muted lh-lg">
                                            @php
                                                $desc = preg_replace('/<\/?br>/', '', $product->description, 1);
                                                echo $desc;
                                            @endphp
                                        </div>
                                        @if ($product->extra_descriptions)
                                            <div class="row g-2 mt-3">
                                                @foreach ($product->extra_descriptions as $extra)
                                                    <div class="col-sm-6">
                                                        <div class="p-2.5 rounded-2 bg-light border">
                                                            <strong class="d-block text-dark mb-0.5 fs-13">{{ __(@$extra['key']) }}</strong>
                                                            <div class="text-muted fs-12">@php echo @$extra['value']; @endphp</div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="atelier-summary-card">
                                            <div class="d-flex align-items-center gap-2 mb-3">
                                                <span class="atelier-dot"></span>
                                                <span class="text-uppercase fs-11 fw-bold letter-spacing-1 text-muted">@lang('The Secret Boutique Standard')</span>
                                            </div>
                                            <h6 class="font-serif fw-bold text-dark fs-17 mb-2">@lang('Designed For Flawless Comfort')</h6>
                                            <p class="text-muted fs-13 mb-3">@lang('Engineered to support, contour, and celebrate your natural silhouette with zero compromise on luxury.')</p>
                                            
                                            <div class="atelier-features-list">
                                                <div class="atelier-feature-item">
                                                    <i class="las la-lock"></i>
                                                    <span><strong>@lang('100% Discreet Delivery'):</strong> @lang('Shipped in completely plain, unmarked boxes for absolute privacy.')</span>
                                                </div>
                                                <div class="atelier-feature-item">
                                                    <i class="las la-feather"></i>
                                                    <span><strong>@lang('Seamless Fit Architecture'):</strong> @lang('Ultra-soft, breathable fabrics contoured for effortless all-day wear.')</span>
                                                </div>
                                                <div class="atelier-feature-item mb-0">
                                                    <i class="las la-check-circle"></i>
                                                    <span><strong>@lang('Hand-Inspected Quality'):</strong> @lang('Every piece passes thorough boutique inspection before dispatch.')</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 2: Specifications --}}
                            @if ($product->specification && $product->productType)
                                <div class="tab-pane fade" id="tab-specs" role="tabpanel">
                                    <h4 class="fw-bold mb-3 font-serif text-dark fs-22">@lang('Detailed Specifications')</h4>
                                    @foreach ($product->productType->specifications as $specificationGroup)
                                        @if (collect($product->specification)->whereIn('key', $specificationGroup['attributes'])->whereNotNull('value')->count())
                                            <div class="spec-table-group mb-4">
                                                <h6 class="fw-bold mb-2 text-uppercase text-muted fs-12 letter-spacing-1">{{ __($specificationGroup['group_name']) }}</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered align-middle mb-0">
                                                        <tbody>
                                                            @foreach ($specificationGroup['attributes'] ?? [] as $attribute)
                                                                @php $spec = collect($product->specification)->firstWhere('key', $attribute); @endphp
                                                                @if (@$spec->value)
                                                                    <tr>
                                                                        <td class="text-muted fs-13 bg-light" style="width: 35%;">{{ __($attribute) }}</td>
                                                                        <td class="fw-medium text-dark fs-13">{{ @$spec->value }}</td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            {{-- Tab 3: Discreet Shipping & Returns --}}
                            <div class="tab-pane fade" id="tab-shipping" role="tabpanel">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="shipping-card p-3.5 rounded-3 h-100 bg-light border text-center">
                                            <div class="shipping-icon-wrap mb-2 text-plum fs-2"><i class="las la-box-open"></i></div>
                                            <h5 class="fw-bold fs-15 mb-1.5 text-dark">@lang('100% Discreet Packaging')</h5>
                                            <p class="text-muted fs-12 mb-0 lh-base">@lang('Shipped in plain brown or white boxes with zero external logos or hints. Your privacy is 100% protected.')</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="shipping-card p-3.5 rounded-3 h-100 bg-light border text-center">
                                            <div class="shipping-icon-wrap mb-2 text-plum fs-2"><i class="las la-shipping-fast"></i></div>
                                            <h5 class="fw-bold fs-15 mb-1.5 text-dark">@lang('Fast Express Delivery')</h5>
                                            <p class="text-muted fs-12 mb-0 lh-base">@lang('Dispatched within 24 hours via premium express couriers with live end-to-end SMS & WhatsApp updates.')</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="shipping-card p-3.5 rounded-3 h-100 bg-light border text-center">
                                            <div class="shipping-icon-wrap mb-2 text-plum fs-2"><i class="las la-sync-alt"></i></div>
                                            <h5 class="fw-bold fs-15 mb-1.5 text-dark">@lang('7-Day Doorstep Pickup')</h5>
                                            <p class="text-muted fs-12 mb-0 lh-base">@lang('Hassle-free size exchanges arranged directly at your doorstep with zero awkward questions asked on eligible items.')</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 4: FAQs --}}
                            <div class="tab-pane fade" id="tab-faq" role="tabpanel">
                                <h4 class="fw-bold mb-3 font-serif text-dark fs-22">@lang('Frequently Asked Questions')</h4>
                                <div class="accordion sinderella-faq-accordion" id="productFaqAccordion">
                                    <div class="accordion-item border rounded-3 mb-2.5 overflow-hidden">
                                        <h2 class="accordion-header" id="faq-h1">
                                            <button class="accordion-button collapsed fw-bold fs-14 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c1">
                                                <i class="las la-box text-plum me-2 fs-5"></i>@lang('How is my package delivered? Will anyone know what is inside?')
                                            </button>
                                        </h2>
                                        <div id="faq-c1" class="accordion-collapse collapse" data-bs-parent="#productFaqAccordion">
                                            <div class="accordion-body text-muted fs-13 lh-base">
                                                @lang('Your privacy is our utmost priority. All orders are packed inside completely opaque, plain brown or white boxes with no brand logos or product mentions. The shipping label only lists generic courier details and your shipping address.')
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border rounded-3 mb-2.5 overflow-hidden">
                                        <h2 class="accordion-header" id="faq-h2">
                                            <button class="accordion-button collapsed fw-bold fs-14 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c2">
                                                <i class="las la-ruler-horizontal text-plum me-2 fs-5"></i>@lang('How do I find my accurate size?')
                                            </button>
                                        </h2>
                                        <div id="faq-c2" class="accordion-collapse collapse" data-bs-parent="#productFaqAccordion">
                                            <div class="accordion-body text-muted fs-13 lh-base">
                                                @lang('Please consult our Size Guide located above the size selector. Measure your underbust and bust in inches or centimeters and refer to our standard chart. If you are between two sizes, we recommend sizing up for comfort.')
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border rounded-3 mb-2.5 overflow-hidden">
                                        <h2 class="accordion-header" id="faq-h3">
                                            <button class="accordion-button collapsed fw-bold fs-14 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c3">
                                                <i class="las la-soap text-plum me-2 fs-5"></i>@lang('What are the recommended washing and care instructions?')
                                            </button>
                                        </h2>
                                        <div id="faq-c3" class="accordion-collapse collapse" data-bs-parent="#productFaqAccordion">
                                            <div class="accordion-body text-muted fs-13 lh-base">
                                                @lang('To preserve delicate lace, sheer mesh, and elasticity, hand wash in cool water with mild detergent. Gently squeeze out excess water without wringing, and lay flat to dry in shade away from direct heat.')
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border rounded-3 overflow-hidden">
                                        <h2 class="accordion-header" id="faq-h4">
                                            <button class="accordion-button collapsed fw-bold fs-14 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c4">
                                                <i class="las la-truck text-plum me-2 fs-5"></i>@lang('Can I exchange if the size does not fit?')
                                            </button>
                                        </h2>
                                        <div id="faq-c4" class="accordion-collapse collapse" data-bs-parent="#productFaqAccordion">
                                            <div class="accordion-body text-muted fs-13 lh-base">
                                                @lang('Yes! We offer a 7-day doorstep size exchange on eligible unworn items with original boutique tags intact. Simply initiate a request from your order dashboard.')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. Dedicated Full-Width Customer Reviews Section (Orion Elite Pro Style) --}}
                @if (gs('product_review'))
                    <div class="col-12 mt-3 mt-md-5 pt-0 pt-md-2" id="reviewsSectionCol">
                        <div class="luxury-reviews-container">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                <div>
                                    <h3 class="fw-bold font-serif mb-1 fs-22 fs-md-24 text-dark">@lang('Customer Reviews')</h3>
                                    <div class="d-flex align-items-center gap-2 text-warning fs-13">
                                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                                        <span class="text-dark fw-bold ms-1">5.0</span>
                                        <span class="text-muted fs-12">• @lang('Verified Boutique Patrons across India')</span>
                                    </div>
                                </div>
                                <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-medium fs-11 fs-md-12">
                                    <i class="las la-shield-alt me-1"></i> @lang('100% Verified Buyer Community')
                                </span>
                            </div>

                            {{-- 3 Curated Verified Testimonials (Mobile Swipe Carousel / Desktop Grid) --}}
                            <div class="reviews-slider-wrap mb-3 mb-md-4">
                                <div class="row g-3 luxury-reviews-slider-track">
                                    <div class="col-md-4 review-slide-col">
                                        <div class="luxury-testimonial-card h-100">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="testimonial-avatar">P</span>
                                                    <div>
                                                        <strong class="fs-13 text-dark d-block">Priya S.</strong>
                                                        <span class="fs-11 text-success"><i class="las la-check-circle me-0.5"></i>@lang('Verified Buyer')</span>
                                                    </div>
                                                </div>
                                                <div class="text-warning fs-12"><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i></div>
                                            </div>
                                            <p class="fs-13 text-muted mb-0 lh-base">"@lang('The fit is absolute perfection. Completely seamless under clothing with zero discomfort. Highly recommended!')"</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 review-slide-col">
                                        <div class="luxury-testimonial-card h-100">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="testimonial-avatar">A</span>
                                                    <div>
                                                        <strong class="fs-13 text-dark d-block">Ananya R.</strong>
                                                        <span class="fs-11 text-success"><i class="las la-check-circle me-0.5"></i>@lang('Verified Buyer')</span>
                                                    </div>
                                                </div>
                                                <div class="text-warning fs-12"><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i></div>
                                            </div>
                                            <p class="fs-13 text-muted mb-0 lh-base">"@lang('Discreet delivery arrived within 2 days in a plain brown box with no labels. The fabric is ultra-luxurious and soft.')"</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 review-slide-col">
                                        <div class="luxury-testimonial-card h-100">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="testimonial-avatar">N</span>
                                                    <div>
                                                        <strong class="fs-13 text-dark d-block">Neha M.</strong>
                                                        <span class="fs-11 text-success"><i class="las la-check-circle me-0.5"></i>@lang('Verified Buyer')</span>
                                                    </div>
                                                </div>
                                                <div class="text-warning fs-12"><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i></div>
                                            </div>
                                            <p class="fs-13 text-muted mb-0 lh-base">"@lang('Followed the size guide and it fit like a glove. Beautiful craftsmanship and exceptional comfort all day long.')"</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Live Database Reviews Container --}}
                            <div class="review-area"></div>
                        </div>
                    </div>
                @endif

                {{-- Related / Pair With These Section --}}
                @if ($otherProducts->count() > 0)
                    <div class="col-12 mt-3 mt-md-5 pt-0 pt-md-3" id="crossSellSectionCol">
                        <div class="sinderella-cross-sell text-center">
                            <div class="cross-sell-pretitle">@lang('CURATED FOR YOU')</div>
                            <h2 class="cross-sell-title">@lang('Frequently Paired With')</h2>
                            <p class="cross-sell-subtitle">@lang('Handpicked styles crafted to complement your comfort and silhouette.')</p>

                            <div class="row gx-2 gx-sm-3 gy-3 gy-md-4 mt-4 justify-content-center">
                                @foreach ($otherProducts as $relatedProduct)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <x-dynamic-component :component="frontendComponent('product-card')" :product="$relatedProduct" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Mobile Sticky Bottom Action Bar --}}
    <div class="mobile-sticky-cta d-lg-none" id="mobileStickyCta">
        <div class="container-fluid px-3 py-2 d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 overflow-hidden flex-grow-1">
                <img src="{{ $images->first()?->full_url ?? asset('assets/images/default.png') }}" alt="{{ $product->name }}" class="sticky-cta-thumb">
                <div class="text-truncate">
                    <div class="sticky-cta-title text-truncate">{{ $product->name }}</div>
                    <div class="sticky-cta-price">@php echo $product->formattedPrice(); @endphp</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm sinderella-btn-cart sticky-buy-trigger addToCart" data-id="{{ $product->id }}" data-product_type="{{ $product->product_type }}" @disabled(!$product->salePrice())>
                    <i class="las la-shopping-bag me-1"></i> @lang('Add to Cart')
                </button>
            </div>
        </div>
    </div>

    {{-- Modern Comprehensive Size Guide Modal --}}
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content sinderella-modal-content">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title type-h3 fw-semibold text-dark" id="sizeGuideModalLabel">
                        <i class="las la-ruler me-2 text-danger"></i>@lang('Size & Fit Guide')
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">@lang('Find your ideal fit below. If you fall between two sizes, we suggest choosing the larger size for a relaxed and comfortable fit.')</p>
                    
                    <ul class="nav nav-pills mb-3 size-guide-pills" id="sizeGuideTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="inches-tab" data-bs-toggle="pill" data-bs-target="#inches-pane" type="button" role="tab">@lang('Inches (in)')</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="cm-tab" data-bs-toggle="pill" data-bs-target="#cm-pane" type="button" role="tab">@lang('Centimeters (cm)')</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="sizeGuideTabsContent">
                        {{-- Inches Table --}}
                        <div class="tab-pane fade show active" id="inches-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle sinderella-size-table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Size')</th>
                                            <th>@lang('Bust (in)')</th>
                                            <th>@lang('Waist (in)')</th>
                                            <th>@lang('Hips (in)')</th>
                                            <th>@lang('Best For (Bra/Fit)')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td><strong>XS</strong></td><td>30" - 32"</td><td>24" - 26"</td><td>32" - 34"</td><td>30A / 30B / 32A</td></tr>
                                        <tr><td><strong>S</strong></td><td>32" - 34"</td><td>26" - 28"</td><td>34" - 36"</td><td>32B / 32C / 34A</td></tr>
                                        <tr><td><strong>M</strong></td><td>34" - 36"</td><td>28" - 30"</td><td>36" - 38"</td><td>34B / 34C / 36B</td></tr>
                                        <tr><td><strong>L</strong></td><td>36" - 38"</td><td>30" - 33"</td><td>38" - 41"</td><td>36C / 36D / 38B</td></tr>
                                        <tr><td><strong>XL</strong></td><td>38" - 41"</td><td>33" - 36"</td><td>41" - 44"</td><td>38C / 38D / 40C</td></tr>
                                        <tr><td><strong>XXL</strong></td><td>41" - 44"</td><td>36" - 40"</td><td>44" - 47"</td><td>40D / 42C / 42D</td></tr>
                                        <tr><td><strong>Free Size (Stretch)</strong></td><td>32" - 42"</td><td>26" - 38"</td><td>34" - 44"</td><td>Super-stretch fabric</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Centimeters Table --}}
                        <div class="tab-pane fade" id="cm-pane" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle sinderella-size-table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Size')</th>
                                            <th>@lang('Bust (cm)')</th>
                                            <th>@lang('Waist (cm)')</th>
                                            <th>@lang('Hips (cm)')</th>
                                            <th>@lang('Height Suggestion')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td><strong>XS</strong></td><td>76 - 81 cm</td><td>61 - 66 cm</td><td>81 - 86 cm</td><td>150 - 160 cm</td></tr>
                                        <tr><td><strong>S</strong></td><td>81 - 86 cm</td><td>66 - 71 cm</td><td>86 - 91 cm</td><td>155 - 165 cm</td></tr>
                                        <tr><td><strong>M</strong></td><td>86 - 91 cm</td><td>71 - 76 cm</td><td>91 - 97 cm</td><td>160 - 170 cm</td></tr>
                                        <tr><td><strong>L</strong></td><td>91 - 97 cm</td><td>76 - 84 cm</td><td>97 - 104 cm</td><td>165 - 175 cm</td></tr>
                                        <tr><td><strong>XL</strong></td><td>97 - 104 cm</td><td>84 - 91 cm</td><td>104 - 112 cm</td><td>165 - 180 cm</td></tr>
                                        <tr><td><strong>XXL</strong></td><td>104 - 112 cm</td><td>91 - 102 cm</td><td>112 - 120 cm</td><td>165 - 180+ cm</td></tr>
                                        <tr><td><strong>Free Size (Stretch)</strong></td><td>81 - 107 cm</td><td>66 - 97 cm</td><td>86 - 112 cm</td><td>Adaptive stretch</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- How to Measure Guidelines --}}
                    <div class="how-to-measure-card mt-3 p-3 rounded-2 bg-light">
                        <div class="fw-semibold text-dark small mb-2"><i class="las la-info-circle me-1 text-danger"></i>@lang('How to Measure'):</div>
                        <div class="row g-2 text-muted small">
                            <div class="col-md-4">
                                <strong>@lang('1. Bust'):</strong> @lang('Measure under your arms, around the fullest part of your chest.')
                            </div>
                            <div class="col-md-4">
                                <strong>@lang('2. Waist'):</strong> @lang('Measure around your natural waistline, keeping the tape comfortably loose.')
                            </div>
                            <div class="col-md-4">
                                <strong>@lang('3. Hips'):</strong> @lang('Measure around the fullest part of your hips and rear.')
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-3 p-2 bg-light rounded text-muted small">
                        <i class="las la-shield-alt fs-5 text-success"></i>
                        <span>@lang('Still unsure about size? Contact our fit specialists anytime for confidential assistance.')</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/xzoom/xzoom.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/xzoom/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-products.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue . 'css/shopify-product-details.css') }}?v={{ time() }}">
@endpush

@push('script-lib')
    <script src="{{ asset($activeTemplateTrue . 'js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/owl-carousel.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/xzoom.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/magnific-popup.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/xzoom/setup.js') }}?v={{ time() }}"></script>
@endpush

@push('script')
    <script>
        "use strict";

        // 1. AJAX Reviews Loader Function
        function loadReviews(url) {
            if (!url) return;
            $.ajax({
                url: url,
                method: 'GET',
                beforeSend: function() {
                    $('.review-area').html('<div class="text-center py-4"><span class="spinner-border spinner-border-sm text-secondary" role="status"></span></div>');
                },
                success: function(response) {
                    $('.review-area').html(response);
                    if (typeof lazyload === "function") {
                        lazyload();
                    }
                },
                error: function() {
                    $('.review-area').html('<p class="text-muted text-center py-4">@lang("No reviews yet for this product.")</p>');
                }
            });
        }

        @if (gs('product_review'))
            loadReviews(`{{ route('product.reviews', $product->id) }}`);
        @endif

        // Load More Reviews pagination handler
        $(document).on('click', '#loadMoreBtn', function() {
            let url = $(this).data('url');
            let $btn = $(this);
            $btn.text('@lang("Loading...")').prop('disabled', true);
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    $btn.remove();
                    $('.review-area').append(response);
                    if (typeof lazyload === "function") {
                        lazyload();
                    }
                }
            });
        });

        // 2. Magnific Popup for Review Gallery
        $('.review-rating-tab').on("click", function() {
            $('.review-gallery').each(function() {
                $(this).magnificPopup({
                    delegate: 'a',
                    type: 'image',
                    gallery: {
                        enabled: true
                    }
                });
            });
        });

        // 3. Pincode Check Simulation
        $(document).on('click', '#checkPincodeBtn', function() {
            let pin = $('#pincodeInput').val().trim();
            let $msg = $('#pincodeMessage');
            if (pin.length === 6 && /^\d+$/.test(pin)) {
                $msg.removeClass('d-none text-danger').addClass('text-success').html('<i class="las la-check-circle me-1"></i> @lang("Delivery available to") ' + pin + ' • @lang("Dispatches within 24 hours")');
            } else {
                $msg.removeClass('d-none text-success').addClass('text-danger').html('<i class="las la-exclamation-circle me-1"></i> @lang("Please enter a valid 6-digit pincode")');
            }
        });

        // 4. Mobile Sticky CTA Bar scroll detection
        $(window).on('scroll', function() {
            let $mainCta = $('.sinderella-btn-cart:first');
            if ($mainCta.length) {
                let rect = $mainCta[0].getBoundingClientRect();
                if (rect.bottom < 0) {
                    $('#mobileStickyCta').addClass('show');
                } else {
                    $('#mobileStickyCta').removeClass('show');
                }
            }
        });
    </script>
@endpush
