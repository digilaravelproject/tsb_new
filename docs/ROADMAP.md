# The Secret Boutique (TSB) — Laravel 13 Rebuild Roadmap

**Source Legacy App:** `C:\xampp_old\htdocs\Digi_Laravel_Prrojects\thesecretb` (ViserMart-based)  
**Target App:** `C:\xampp_old\htdocs\Digi_Laravel_Prrojects\tsb` (Fresh Laravel 13, PHP 8.3, SQLite, Tailwind CSS v4 + Vite 8, Pest 4)  
**Approved Strategy:** Approach A — Clean D2C Boutique core + exact Zest-theme Storefront parity + brand-new Tailwind CSS v4 Admin Panel + Razorpay, Shiprocket, SMS & GoKwik integrations.

---

## Team Ownership Matrix

| Role | Agent | Primary Ownership |
| --- | --- | --- |
| Project Manager | `@project-manager` | `docs/ROADMAP.md`, milestone coordination, phase gates |
| Project Lead & Architect | `@project-lead` | `docs/ARCHITECTURE.md`, schema & service contracts |
| Backend Engineer | `@backend-dev` | `database/migrations/*`, `database/seeders/*`, `app/Models/*`, `app/Http/Controllers/*`, `app/Services/*`, `routes/*` |
| Frontend Engineer | `@frontend-dev` | `public/assets/*`, `resources/css/*`, `resources/js/*`, `resources/views/*` |
| UI Exactness Verifier | `@ui-verifier` | Storefront visual/structural parity audit & `npm run build` checks |
| QA & Security Engineer | `@qa-security` | `tests/*`, Pest test suite (`php artisan test`), security audit |
| Task & Progress Logger | `@task-logger` | `docs/PROGRESS_LOG.md` |

---

## Phase 1: Clean DB Schema, Migrations, Models & Sample Seeders
**Goal:** Establish a lean, SQLite-compatible D2C Boutique database and service architecture without ViserMart bloat.

### Scope & Stripped Legacy Bloat
- **Keep:** D2C Boutique core (`admins`, `users`, `categories`, `brands`, `products`, `product_variants`/`attributes`, `product_images`, `carts`, `orders`, `order_items`, `shipping_methods`, `coupons`/`offers`, `banners`/`sliders`, `lgbtq_collections`, `lgbtq_promo_banners`, `pages`/`settings`, `sms_logs`, `payment_logs`, `wishlists`, `reviews`).
- **Strip:** 20+ crypto/foreign payment gateways, KYC verification, wallet deposits/withdrawals, support ticket system, ViserLab license/update checks.

### Deliverables & Gate
1. `@project-lead`: Complete `docs/ARCHITECTURE.md` with exact table schemas, Eloquent relationships, storefront Blade variable contracts, and integration interfaces (Razorpay, Shiprocket, SMS, GoKwik).
2. `@backend-dev`:
   - Clean Laravel 13 migrations (`php artisan migrate:fresh --seed` passes cleanly on SQLite).
   - Eloquent models with explicit `$fillable`, casts, and relationships.
   - Realistic sample seeders (admin user, categories, brands, products with variants/images, banners, LGBTQ collections & promo banners, shipping methods, coupons, site settings).
3. `@qa-security`: Migration/seeder & model relationship Pest tests passing.
4. **Parallel Kickoff:** `@frontend-dev` begins auditing `thesecretb/core/resources/views/templates/basic/*` & `thesecretb/assets/*` and copying static Zest-theme assets to `tsb/public/assets`.

---

## Phase 2: Exact Storefront Frontend Port (100% Parity)
**Goal:** Achieve 100% visual and functional parity with `thesecretb/core/resources/views/templates/basic/*`.

### Key Storefront Pages & Partials
- **Layouts & Partials:** `layouts/app.blade.php` (or `master.blade.php`), `partials/header`, `partials/footer`, `partials/quick_view`, `partials/product_card`, `partials/cart_drawer` / GoKwik Smart Cart hooks.
- **Core Pages:**
  - `home.blade.php` & all `sections/*`
  - `products.blade.php` & `product_details.blade.php`
  - `lgbtq.blade.php` (LGBTQ collections & promo banners)
  - `categories.blade.php`, `brands.blade.php`, `offers.blade.php`, `offer_products.blade.php`
  - `cart.blade.php`, `checkout_steps/*`, `order_track.blade.php`
  - `wishlist.blade.php`, `compare.blade.php`
  - `user/*` (Auth, Profile, Orders, Addresses)
  - Static/CMS pages (`about.blade.php`, `contact.blade.php`, `faq.blade.php`, `policy.blade.php`, `cookie.blade.php`, `maintenance.blade.php`)

### Deliverables & Gate
1. `@backend-dev`: Storefront controllers & routes (`routes/web.php`) supplying every expected variable/relation.
2. `@frontend-dev`: All ported Blade views & static assets wired cleanly.
3. `@ui-verifier`: Page-by-page parity sign-off against `thesecretb` (layout, CSS classes, sections, zero missing parts).
4. `@qa-security`: Pest feature tests for all storefront GET/POST routes (200 OK, cart/checkout flows).

---

## Phase 3: Brand-New Admin Panel UI (Tailwind CSS v4)
**Goal:** Build a crisp, fast, luxury-ops Admin Panel using Tailwind CSS v4 (`@tailwindcss/vite`) — zero generic AI-slop, zero legacy ViserMart admin CSS.

### Core Admin Modules
- **Auth & Layout:** Admin login, responsive sidebar/topbar shell, dashboard KPIs (orders, revenue, low stock, recent orders).
- **Catalog:** Categories, Brands, Products (with variants/attributes, images, stock, SEO), Coupons/Offers.
- **Storefront Content:** Banners/Sliders, LGBTQ Collections & Promo Banners, Pages & Site Settings.
- **Operations:** Orders (status updates, Shiprocket dispatch, payment logs), Customers, Shipping Methods, SMS & Payment Logs.

### Deliverables & Gate
1. `@backend-dev`: Admin auth middleware + CRUD controllers & routes (`routes/admin.php` or prefixed `/admin`).
2. `@frontend-dev`: Tailwind CSS v4 Admin layout & CRUD views.
3. `@ui-verifier`: Verify `npm run build` compiles cleanly with zero hardcoded messy CSS and consistent luxury-ops typography/spacing.
4. `@qa-security`: Admin auth protection, CRUD tests, CSRF & authorization checks.

---

## Phase 4: Integrations, QA/Security Audit & Final Verification
**Goal:** Wire production-ready service contracts for Razorpay, Shiprocket, SMS, and GoKwik, and pass full security & test gates.

### Integrations
- **Razorpay:** Order creation, checkout callback, HMAC-SHA256 webhook & payment signature verification, `payment_logs`.
- **Shiprocket:** Auth token handling, order push, AWB/courier assignment, shipment tracking sync.
- **SMS:** Clean SMS driver/service (OTP / order status notifications) with `sms_logs`.
- **GoKwik:** Smart Cart & Checkout integration hooks, order/webhook sync.

### Final Acceptance Gate
1. `@qa-security`:
   - Full Pest suite (`php artisan test`) — 100% pass, zero skipped/relaxed assertions.
   - Security audit: CSRF, admin middleware, `$fillable` mass-assignment protection, SQLi safety, Blade XSS escaping, webhook signature verification.
2. `@ui-verifier`: Final `npm run build` clean pass + storefront/admin visual sanity check.
3. `@task-logger`: `docs/PROGRESS_LOG.md` reflects 100% `[DONE]` across all phases.
4. `@project-manager`: Final milestone sign-off reported to `@coordinator`.
