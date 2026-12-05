@php
    $footer = getContent('footer.content', true);
    $footer = @$footer->data_values;
    $socials = getContent('social_icon.element', orderById: true);
    $menus = \App\Models\Frontend::where('data_keys', 'footer_menu.content')->first()?->data_values;
@endphp



<!-- ==========================================================================
     CLEAN MINIMAL TRUST FEATURES BAR (ABOVE FOOTER - LIGHT & MODERN UI)
     ========================================================================== -->
<section class="tsb-clean-features-strip" style="border-top: none !important; border-bottom: none !important; margin-top: 1.5rem;">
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
     COMPACT ULTRA-LUXURY FEMININE BOUTIQUE FOOTER (THE SECRET BOUTIQUE)
     ========================================================================== -->
<footer class="tsb-luxury-footer">
    <div class="container">

        <!-- Tier 3: Balanced Main Navigation Grid -->
        <div class="tsb-footer-grid">
            
            <!-- Col 1: Brand & Contact -->
            <div class="tsb-footer-col tsb-footer-col-about">
                <a href="{{ route('home') }}" class="tsb-footer-logo-wrap mb-3 d-inline-block">
                    <img src="{{ siteLogo() }}?v={{ time() }}" 
                         alt="{{ gs('site_name') }}" 
                         class="tsb-footer-logo"
                         onerror="this.onerror=null;this.src='{{ siteLogo('dark') }}';">
                </a>
                <p class="tsb-brand-desc">
                    Comfort, confidence, and sensual elegance for every woman. Handcrafted intimacy designed for sublime luxury.
                </p>

                <div class="tsb-contact-chips">
                    <div class="tsb-contact-chip">
                        <span class="tsb-chip-icon"><i class="las la-map-marker"></i></span>
                        <span class="tsb-chip-text">Jacob Circle, Mahalaxmi, Mumbai</span>
                    </div>
                    <a href="tel:+919987931020" class="tsb-contact-chip">
                        <span class="tsb-chip-icon"><i class="las la-phone"></i></span>
                        <span class="tsb-chip-text">+91 99879 31020</span>
                    </a>
                    <a href="mailto:info@thesecretboutique.in" class="tsb-contact-chip">
                        <span class="tsb-chip-icon"><i class="las la-envelope"></i></span>
                        <span class="tsb-chip-text">info@thesecretboutique.in</span>
                    </a>
                </div>
            </div>

            <!-- Col 2: Collections -->
            <div class="tsb-footer-col tsb-footer-accordion-item tsb-footer-col-collections">
                <button type="button" class="tsb-accordion-trigger" aria-expanded="false">
                    <span>Collections</span>
                    <i class="las la-plus tsb-accordion-icon"></i>
                </button>
                <div class="tsb-accordion-content">
                    <ul>
                        <li><a href="{{ url('category/shape-wear/6') }}">Shape Wear</a></li>
                        <li><a href="{{ url('category/bras/2') }}">Luxury Bras</a></li>
                        <li><a href="{{ url('category/panties/3') }}">Seamless Panties</a></li>
                        <li><a href="{{ url('category/active-wear/4') }}">Active &amp; Loungewear</a></li>
                        <li><a href="{{ route('lgbtq') }}">LGBTQ+ Pride</a></li>
                        <li><a href="{{ route('product.all') }}">All Products</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 3: Concierge -->
            <div class="tsb-footer-col tsb-footer-accordion-item tsb-footer-col-concierge">
                <button type="button" class="tsb-accordion-trigger" aria-expanded="false">
                    <span>Concierge</span>
                    <i class="las la-plus tsb-accordion-icon"></i>
                </button>
                <div class="tsb-accordion-content">
                    <ul>
                        <li><a href="{{ route('order.track') }}">Track Order</a></li>
                        <li><a href="{{ route('user.login') }}">My Account</a></li>
                        <li><a href="{{ route('wishlist.page') }}">Wishlist</a></li>
                        <li><a href="{{ route('cart.page') }}">Shopping Bag</a></li>
                        <li><a href="{{ route('faq') }}">FAQ &amp; Help</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 4: Boutique Policies -->
            <div class="tsb-footer-col tsb-footer-accordion-item tsb-footer-col-boutique">
                <button type="button" class="tsb-accordion-trigger" aria-expanded="false">
                    <span>The Boutique</span>
                    <i class="las la-plus tsb-accordion-icon"></i>
                </button>
                <div class="tsb-accordion-content">
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ url('policy/privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('policy/return-policy') }}">Return &amp; Refund</a></li>
                        <li><a href="{{ url('policy/terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>

            <!-- Col 5: Connect & Social -->
            <div class="tsb-footer-col tsb-footer-accordion-item tsb-footer-col-social">
                <button type="button" class="tsb-accordion-trigger" aria-expanded="false">
                    <span>Connect</span>
                    <i class="las la-plus tsb-accordion-icon"></i>
                </button>
                <div class="tsb-accordion-content">
                    <p class="tsb-social-desc">Follow our lookbooks &amp; sensual stories:</p>
                    <div class="tsb-social-icons">
                        <a href="https://instagram.com" target="_blank" class="tsb-social-btn" title="Instagram" rel="noopener">
                            <i class="lab la-instagram"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank" class="tsb-social-btn" title="Facebook" rel="noopener">
                            <i class="lab la-facebook-f"></i>
                        </a>
                        <a href="https://pinterest.com" target="_blank" class="tsb-social-btn" title="Pinterest" rel="noopener">
                            <i class="lab la-pinterest-p"></i>
                        </a>
                        <a href="https://wa.me/918454882266" target="_blank" class="tsb-social-btn" title="WhatsApp Concierge" rel="noopener">
                            <i class="lab la-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Tier 4: Compact Bottom Bar -->
        <div class="tsb-footer-bottom">
            <div class="row align-items-center g-3 w-100 m-0">
                <div class="col-md-6 p-0 text-center text-md-start">
                    <p class="tsb-copyright-text">
                        &copy; {{ date('Y') }} <strong>The Secret Boutique</strong>. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 p-0 text-center text-md-end">
                    <div class="tsb-payment-methods">
                        <span class="tsb-pay-badge" title="Visa"><i class="lab la-cc-visa"></i></span>
                        <span class="tsb-pay-badge" title="Mastercard"><i class="lab la-cc-mastercard"></i></span>
                        <span class="tsb-pay-badge" title="American Express"><i class="lab la-cc-amex"></i></span>
                        <span class="tsb-pay-badge" title="Apple Pay"><i class="lab la-cc-apple-pay"></i></span>
                        <span class="tsb-pay-badge" title="PayPal"><i class="lab la-cc-paypal"></i></span>
                    </div>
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
    const triggers = document.querySelectorAll('.tsb-accordion-trigger');
    triggers.forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            if (window.innerWidth >= 768) return;
            e.preventDefault();
            const parent = this.closest('.tsb-footer-accordion-item');
            if (!parent) return;
            const isCurrentlyActive = parent.classList.contains('active');
            parent.classList.toggle('active', !isCurrentlyActive);
            this.setAttribute('aria-expanded', !isCurrentlyActive);
        });
    });
});
</script>
@endpush