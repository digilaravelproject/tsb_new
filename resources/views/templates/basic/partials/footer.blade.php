@php
    $footer = getContent('footer.content', true);
    $footer = @$footer->data_values;
    $socials = getContent('social_icon.element', orderById: true);
    $menus = \App\Models\Frontend::where('data_keys', 'footer_menu.content')->first()?->data_values;
@endphp



<!-- ==========================================================================
     CLEAN MINIMAL TRUST FEATURES BAR (ABOVE FOOTER - LIGHT & MODERN UI)
     ========================================================================== -->
<section class="tsb-clean-features-strip" style="display: none !important; border-top: none !important; border-bottom: none !important; margin-top: 1.5rem;">
    <div class="container">
        <div class="row g-4 align-items-center">

            <!-- Feature 1: Free Shipping -->
            <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                <div class="tsb-clean-feature-item">
                    <div class="tsb-clean-feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                    </div>
                    <div class="tsb-clean-feature-text">
                        <h6 class="tsb-clean-feature-title">Free Shipping</h6>
                        <p class="tsb-clean-feature-desc">Complimentary on orders &gt; ₹1,499</p>
                    </div>
                </div>
            </div>

            <!-- Feature 2: 100% Discreet Delivery -->
            <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                <div class="tsb-clean-feature-item">
                    <div class="tsb-clean-feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="tsb-clean-feature-text">
                        <h6 class="tsb-clean-feature-title">100% Discreet Delivery</h6>
                        <p class="tsb-clean-feature-desc">Plain unbranded luxury parcel</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3: Hassle-Free Returns / Money Guarantee -->
            <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                <div class="tsb-clean-feature-item">
                    <div class="tsb-clean-feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                            <path d="M12 6v2m0 8v2"></path>
                        </svg>
                    </div>
                    <div class="tsb-clean-feature-text">
                        <h6 class="tsb-clean-feature-title">Money Guarantee</h6>
                        <p class="tsb-clean-feature-desc">Within 30 days for an exchange</p>
                    </div>
                </div>
            </div>

            <!-- Feature 4: Online Support -->
            <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                <div class="tsb-clean-feature-item">
                    <div class="tsb-clean-feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                        </svg>
                    </div>
                    <div class="tsb-clean-feature-text">
                        <h6 class="tsb-clean-feature-title">Online Support</h6>
                        <p class="tsb-clean-feature-desc">24 hours a day, 7 days a week</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================================================
     MODERN DARK LUXURY FOOTER (REDESIGNED)
     ========================================================================== -->
<style>
    .tsb-v2-footer {
        background-color: #080808;
        color: #d4d4d4;
        font-family: 'Jost', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        line-height: 1.6;
        padding: 0;
        margin-top: 64px;
        border-top: 1px solid #1f1f1f;
    }

    .tsb-v2-footer a {
        color: #b5b5b5;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .tsb-v2-footer a:hover {
        color: #ffffff;
    }

    /* Top Bar */
    .tsb-v2-footer-top {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        padding: 24px 0;
        border-bottom: 1px solid #1c1c1c;
        gap: 16px;
    }

    .tsb-v2-socials {
        display: flex;
        align-items: center;
        gap: 18px;
        justify-self: start;
    }

    .tsb-v2-socials a {
        color: #ffffff;
        font-size: 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        opacity: 0.85;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .tsb-v2-socials a:hover {
        opacity: 1;
        transform: translateY(-1px);
    }

    .tsb-v2-brand-logo {
        max-height: 75px;
        width: auto;
        object-fit: contain;
        display: block;
    }

    .tsb-v2-brand-name {
        color: #ffffff;
        font-family: 'Cormorant', 'Cormorant Garamond', Georgia, serif;
        font-size: 26px;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        line-height: 1.2;
        display: inline-block;
        transition: opacity 0.2s ease;
    }

    .tsb-v2-brand-name:hover {
        opacity: 0.85;
    }

    .tsb-v2-top-call {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #d4d4d4;
        font-size: 14px;
        justify-self: end;
    }

    .tsb-v2-top-call i {
        font-size: 16px;
        color: #ffffff;
    }

    .tsb-v2-top-call strong {
        color: #ffffff;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.01em;
    }

    /* Main 4-Column Grid */
    .tsb-v2-footer-main {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        padding: 48px 0 44px;
    }

    .tsb-v2-col-title {
        color: #ffffff;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 18px;
        letter-spacing: 0.01em;
    }

    .tsb-v2-newsletter-desc {
        color: #a3a3a3;
        font-size: 13.5px;
        line-height: 1.55;
        margin-bottom: 16px;
        max-width: 340px;
    }

    .tsb-v2-newsletter-form {
        display: flex;
        align-items: stretch;
        gap: 10px;
        max-width: 360px;
        margin-bottom: 12px;
    }

    .tsb-v2-newsletter-input {
        flex: 1;
        min-width: 0;
        background-color: #121212;
        border: 1px solid #333333;
        border-radius: 6px;
        padding: 10px 14px;
        color: #ffffff;
        font-size: 13.5px;
        outline: none;
        transition: border-color 0.2s ease;
    }

    .tsb-v2-newsletter-input::placeholder {
        color: #7a7a7a;
    }

    .tsb-v2-newsletter-input:focus {
        border-color: #666666;
    }

    .tsb-v2-newsletter-btn {
        background-color: #78051F;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.2s ease;
    }

    .tsb-v2-newsletter-btn:hover {
        background-color: #590018;
    }

    .tsb-v2-newsletter-note {
        color: #8a8a8a;
        font-size: 12px;
        margin: 0;
    }

    .tsb-v2-newsletter-note a {
        color: #b5b5b5;
        text-decoration: underline;
    }

    .tsb-v2-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tsb-v2-links li {
        margin-bottom: 11px;
    }

    .tsb-v2-links li:last-child {
        margin-bottom: 0;
    }

    .tsb-v2-links a {
        font-size: 13.5px;
        color: #b5b5b5;
    }

    .tsb-v2-contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tsb-v2-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 13.5px;
        color: #b5b5b5;
    }

    .tsb-v2-contact-list li i {
        font-size: 16px;
        color: #d4d4d4;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .tsb-v2-store-link {
        display: inline-block;
        margin-top: 4px;
        font-size: 13.5px;
        color: #b5b5b5;
    }

    /* Bottom Bar */
    .tsb-v2-footer-bottom {
        border-top: 1px solid #1c1c1c;
        padding: 20px 0 24px;
    }

    .tsb-v2-bottom-row-1 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 14px;
    }

    .tsb-v2-policy-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 13px;
    }

    .tsb-v2-policy-links a {
        color: #b5b5b5;
    }

    .tsb-v2-policy-sep {
        color: #3a3a3a;
        font-size: 12px;
    }

    .tsb-v2-locale {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 13px;
        color: #d4d4d4;
    }

    .tsb-v2-bottom-row-2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .tsb-v2-copyright {
        font-size: 13px;
        color: #8a8a8a;
        margin: 0;
    }

    .tsb-v2-payments {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tsb-v2-pay-pill {
        background: #ffffff;
        color: #111111;
        border-radius: 4px;
        padding: 2px 7px;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 24px;
    }

    /* Mobile Accordion & Responsive */
    .tsb-v2-accordion-btn {
        display: none;
    }

    @media (max-width: 1199px) {
        .tsb-v2-footer-main {
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
    }

    @media (max-width: 991px) {
        .tsb-v2-footer-main {
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
        }
        .tsb-v2-footer-bottom {
            padding-bottom: 84px;
        }
    }

    @media (max-width: 767px) {
        .tsb-v2-footer-top {
            grid-template-columns: 1fr;
            justify-items: center;
            text-align: center;
            padding: 20px 0;
        }
        .tsb-v2-socials,
        .tsb-v2-top-call {
            justify-self: center;
        }
        .tsb-v2-footer-main {
            grid-template-columns: 1fr;
            gap: 0;
            padding: 28px 0 20px;
        }
        .tsb-v2-col-newsletter {
            margin-bottom: 24px;
        }
        .tsb-v2-newsletter-form {
            max-width: 100%;
        }
        .tsb-v2-accordion-col {
            border-top: 1px solid #1c1c1c;
        }
        .tsb-v2-col-title.desktop-only {
            display: none;
        }
        .tsb-v2-accordion-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            padding: 15px 0;
            cursor: pointer;
            text-align: left;
        }
        .tsb-v2-accordion-body {
            display: none;
            padding-bottom: 16px;
        }
        .tsb-v2-accordion-col.active .tsb-v2-accordion-body {
            display: block;
        }
        .tsb-v2-accordion-col.active .tsb-v2-acc-icon {
            transform: rotate(180deg);
        }
        .tsb-v2-acc-icon {
            transition: transform 0.2s ease;
        }
        .tsb-v2-bottom-row-1,
        .tsb-v2-bottom-row-2 {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    .scrollToTop {
        background-color: #78051F !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
        transition: background-color 0.2s ease, transform 0.2s ease !important;
    }

    .scrollToTop:hover {
        background-color: #590018 !important;
        color: #ffffff !important;
        transform: translateY(-2px);
    }

    .scrollToTop i {
        color: #ffffff !important;
    }
</style>

<footer class="tsb-v2-footer">
    <div class="container">

        <!-- Top Bar: Socials | Brand | Call Us -->
        <div class="tsb-v2-footer-top">
            <div class="tsb-v2-socials">
                <a href="https://facebook.com" target="_blank" title="Facebook" rel="noopener"><i class="lab la-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank" title="Instagram" rel="noopener"><i class="lab la-instagram"></i></a>
                <a href="https://pinterest.com" target="_blank" title="Pinterest" rel="noopener"><i class="lab la-pinterest-p"></i></a>
                <a href="https://wa.me/918454882266" target="_blank" title="WhatsApp" rel="noopener"><i class="lab la-whatsapp"></i></a>
            </div>

            <a href="{{ route('home') }}" class="d-inline-block text-decoration-none">
                <span class="tsb-v2-brand-name">{{ gs('site_name') }}</span>
            </a>

            <a href="tel:+919987931020" class="tsb-v2-top-call">
                <i class="las la-phone-volume"></i>
                <span>Call us:</span>
                <strong>+91 99879 31020</strong>
            </a>
        </div>

        <!-- Main 4-Column Grid -->
        <div class="tsb-v2-footer-main">

            <!-- Col 1: Quick links -->
            <div class="tsb-v2-accordion-col">
                <h5 class="tsb-v2-col-title desktop-only">Quick links</h5>
                <button type="button" class="tsb-v2-accordion-btn" aria-expanded="false">
                    <span>Quick links</span>
                    <i class="las la-angle-down tsb-v2-acc-icon"></i>
                </button>
                <div class="tsb-v2-accordion-body">
                    <ul class="tsb-v2-links">
                        <li><a href="{{ url('category/shape-wear/6') }}">Shape Wear</a></li>
                        <li><a href="{{ url('category/bras/2') }}">Luxury Bras</a></li>
                        <li><a href="{{ url('category/panties/3') }}">Seamless Panties</a></li>
                        <li><a href="{{ url('category/active-wear/4') }}">Active &amp; Loungewear</a></li>
                        <li><a href="{{ route('lgbtq') }}">LGBTQ+ Pride</a></li>
                        <li><a href="{{ route('product.all') }}">All Products</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 3: Information -->
            <div class="tsb-v2-accordion-col">
                <h5 class="tsb-v2-col-title desktop-only">Information</h5>
                <button type="button" class="tsb-v2-accordion-btn" aria-expanded="false">
                    <span>Information</span>
                    <i class="las la-angle-down tsb-v2-acc-icon"></i>
                </button>
                <div class="tsb-v2-accordion-body">
                    <ul class="tsb-v2-links">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                        <li><a href="{{ route('order.track') }}">Track Order</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 4: Concierge -->
            <div class="tsb-v2-accordion-col">
                <h5 class="tsb-v2-col-title desktop-only">Concierge</h5>
                <button type="button" class="tsb-v2-accordion-btn" aria-expanded="false">
                    <span>Concierge</span>
                    <i class="las la-angle-down tsb-v2-acc-icon"></i>
                </button>
                <div class="tsb-v2-accordion-body">
                    <ul class="tsb-v2-links">
                        <li><a href="{{ route('user.login') }}">My Account</a></li>
                        <li><a href="{{ route('wishlist.page') }}">Wishlist</a></li>
                        <li><a href="{{ route('cart.page') }}">Shopping Bag</a></li>
                        <li><a href="{{ url('policy/return-policy') }}">Return &amp; Refund</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 5: Contact Info -->
            <div class="tsb-v2-accordion-col">
                <h5 class="tsb-v2-col-title desktop-only">Contact Info</h5>
                <button type="button" class="tsb-v2-accordion-btn" aria-expanded="false">
                    <span>Contact Info</span>
                    <i class="las la-angle-down tsb-v2-acc-icon"></i>
                </button>
                <div class="tsb-v2-accordion-body">
                    <ul class="tsb-v2-contact-list">
                        <li>
                            <i class="las la-map-marker"></i>
                            <span>Address: Jacob Circle, Mahalaxmi, Mumbai</span>
                        </li>
                        <li>
                            <i class="las la-phone"></i>
                            <a href="tel:+919987931020">+91 99879 31020</a>
                        </li>
                        <li>
                            <i class="las la-envelope"></i>
                            <a href="mailto:info@thesecretboutique.in">Email: info@thesecretboutique.in</a>
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="tsb-v2-store-link">Find our Boutique</a>
                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="tsb-v2-footer-bottom">
            <div class="tsb-v2-bottom-row-1">
                <div class="tsb-v2-policy-links">
                    <a href="{{ url('policy/return-policy') }}">Refund policy</a>
                    <span class="tsb-v2-policy-sep">|</span>
                    <a href="{{ url('policy/privacy-policy') }}">Privacy policy</a>
                    <span class="tsb-v2-policy-sep">|</span>
                    <a href="{{ url('policy/terms-and-conditions') }}">Terms of service</a>
                </div>
                <div class="tsb-v2-locale">
                    <span>English</span>
                    <span class="tsb-v2-policy-sep">|</span>
                    <span>India (₹)</span>
                </div>
            </div>

            <div class="tsb-v2-bottom-row-2">
                <p class="tsb-v2-copyright">
                    &copy; {{ date('Y') }}, The Secret Boutique. All Rights Reserved.
                </p>
                <div class="tsb-v2-payments">
                    <span class="tsb-v2-pay-pill" title="Visa"><i class="lab la-cc-visa"></i></span>
                    <span class="tsb-v2-pay-pill" title="Mastercard"><i class="lab la-cc-mastercard"></i></span>
                    <span class="tsb-v2-pay-pill" title="American Express"><i class="lab la-cc-amex"></i></span>
                    <span class="tsb-v2-pay-pill" title="Apple Pay"><i class="lab la-cc-apple-pay"></i></span>
                    <span class="tsb-v2-pay-pill" title="PayPal"><i class="lab la-cc-paypal"></i></span>
                </div>
            </div>
        </div>

    </div>
</footer>
<!-- Footer Section Ends Here -->

<div class="modal fade" id="quickView">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <button type="button" class="close modal-close-btn " data-bs-dismiss="modal" aria-label="Close">
                <i class="las la-times"></i>
            </button>
            <div class="modal-body">
                <div class="ajax-loader-wrapper d-flex align-items-center justify-content-center">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">@lang('Loading')...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const triggers = document.querySelectorAll('.tsb-v2-accordion-btn');
    triggers.forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            if (window.innerWidth >= 768) return;
            e.preventDefault();
            const parent = this.closest('.tsb-v2-accordion-col');
            if (!parent) return;
            const isCurrentlyActive = parent.classList.contains('active');
            parent.classList.toggle('active', !isCurrentlyActive);
            this.setAttribute('aria-expanded', !isCurrentlyActive);
        });
    });
});
</script>
@endpush