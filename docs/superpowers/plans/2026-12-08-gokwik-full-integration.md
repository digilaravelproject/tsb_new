# GoKwik Full Dynamic Integration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a 100% Admin-panel-controlled, non-hardcoded GoKwik Checkout + KwikPass Custom Web Login + Payment Webhooks V3 integration with Shiprocket auto-dispatch and dtasit.ai SMS alerts.

**Architecture:** All GoKwik/KwikPass credentials, environment mode (`sandbox`/`production`), script URLs, secrets, and placement/automation toggles live in `settings` (group `gokwik`). Server routes handle session creation, KwikPass JWT-verified `/api/gokwik/user/login` & `/create`, V3 SHA-512 HMAC webhooks, Shiprocket push, and SMS notifications.

**Tech Stack:** Laravel 13, Blade, Tailwind CSS v4, Vanilla JS, Pest Feature Tests.

**Spec:** [2026-12-08-gokwik-full-integration-design.md](file:///C:/xampp_old/htdocs/Digi_Laravel_Prrojects/tsb/docs/superpowers/specs/2026-12-08-gokwik-full-integration-design.md)

## Global Constraints
- Zero hardcoded credentials/tokens; every GoKwik/KwikPass key, URL, and toggle must read from DB `Setting::getValue(..., group 'gokwik')` with `config/services.php` fallback only.
- Preserve existing Razorpay, COD, and dtasit.ai OTP login flows intact when GoKwik/KwikPass toggles are off.
- Never expose `app_secret`, `webhook_secret`, `kwikpass_jwt_secret`, or `kwikpass_jwe_secret` in client HTML/JS.

## Review Focus
- Unauthenticated `POST /api/gokwik/user/login` or `/create` with bad Bearer JWT must return HTTP `401`.
- Valid JWT for unknown phone on `/api/gokwik/user/login` must return HTTP `200` with `isSuccess: false` (per GoKwik contract).
- Webhook V3 payload with tampered SHA-512 `hmac` must return HTTP `401` and never mark an order `paid`.
- Turning `gokwik_enabled = 0` in Admin must hide GoKwik buttons from Cart Drawer, Cart Page, and Checkout.
- `ShiprocketService` exception during webhook auto-push must be logged without breaking HTTP `200` webhook acknowledgement.

---

### Task 1: Core `GoKwikService` & Config (`config/services.php`, `app/Services/GoKwikService.php`)
- **Files:**
  - Modify: `config/services.php`
  - Modify: `app/Services/GoKwikService.php`
- **Steps:**
  - [ ] Expand `config/services.php` `'gokwik'` keys (`environment`, `checkout_js_url`, `kwikpass_enabled`, `kwikpass_pdp_base_url`, `kwikpass_jwt_secret`, `kwikpass_jwe_secret`).
  - [ ] Refactor `GoKwikService` to dynamically load DB settings cleanly per request, derive Sandbox/Prod URLs automatically unless overridden, verify HS256 JWT (`verifyKwikPassJwt`), sign/verify `merchantAuthToken`, compute V3 SHA-512 HMAC (`verifyWebhookV3` + `verifyWebhook`), handle `transaction.successful`, `transaction.failure`, `transaction.auto_refund`, `refund.*`, auto-push to `ShiprocketService` if `gokwik_auto_shiprocket=1`, send SMS if `gokwik_send_sms=1`, and provide `testConnection(): array`.

### Task 2: Admin GoKwik Control Hub & Live Test Endpoint
- **Files:**
  - Modify: `routes/admin.php`
  - Modify: `app/Http/Controllers/Admin/SettingController.php`
  - Modify: `resources/views/admin/settings/index.blade.php`
- **Steps:**
  - [ ] Add `POST admin/settings/gokwik/test` (`admin.settings.gokwik.test`).
  - [ ] Add all 18 `gokwik_*` and `kwikpass_*` keys (including hidden `'0'` checkbox handling & preserving existing masked secret when blank? Wait: keep direct password field populated or masked safely) and `testGoKwik()` controller action.
  - [ ] Add **GoKwik & KwikPass** tab in `resources/views/admin/settings/index.blade.php` with keys, URL overrides, toggles, copyable callback URLs, and interactive **Test Connection** button.

### Task 3: KwikPass Auth, Cart Details API, Session Bridge & CSRF Exemption
- **Files:**
  - Create: `app/Http/Controllers/GoKwikController.php`
  - Modify: `routes/web.php`
  - Modify: `bootstrap/app.php`
- **Steps:**
  - [ ] Exempt `api/gokwik/*` from CSRF in `bootstrap/app.php`.
  - [ ] Register `/api/gokwik/user/login`, `/api/gokwik/user/create`, `/api/gokwik/cart/{cartToken}`, `/gokwik/session-login`, `/gokwik/verify-payment` in `routes/web.php`.
  - [ ] Implement `GoKwikController` methods with Bearer JWT auth & normalized phone lookup/user creation & session merge.

### Task 4: Storefront SDK, Cart Drawer, Cart Page, Checkout & KwikPass Login Modal
- **Files:**
  - Create: `resources/views/templates/basic/partials/gokwik_sdk.blade.php`
  - Modify: `resources/views/templates/basic/layouts/app.blade.php`
  - Modify: `resources/views/templates/basic/partials/cart.blade.php`
  - Modify: `resources/views/templates/basic/cart.blade.php`
  - Modify: `resources/views/templates/basic/checkout_steps/payment_methods.blade.php`
  - Modify: `resources/views/templates/basic/partials/login.blade.php`
- **Steps:**
  - [ ] Render dynamic `window.merchantInfo`, KwikPass scripts, Checkout SDK script, and JS glue (`tsbLaunchGoKwikCheckout`, `page_view_kp`, `user_loggedin_merchant`).
  - [ ] Add dynamic Express Checkout buttons to Cart Drawer & Cart Page, payment option to Checkout Payment Methods, and KwikPass OTP/SSO controls to Login Modal.

### Task 5: Pest Feature Tests & End-to-End Verification
- **Files:**
  - Create: `tests/Feature/GoKwikIntegrationTest.php`
- **Steps:**
  - [ ] Write & run feature tests covering Admin config save, Test Connection diagnostics, KwikPass JWT auth + `/user/login` + `/user/create`, session login + cart merge, `/gokwik/session`, Webhook V3 SHA-512 verification + Shiprocket + SMS, and storefront visibility toggles.
  - [ ] Run `php artisan view:clear; npm run build; php artisan test`.
