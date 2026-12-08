# GoKwik Full Dynamic Integration Design Spec

**Date:** 2026-12-08  
**Project:** The Secret Boutique (`tsb`, Laravel 13 + Tailwind CSS v4 + MySQL)  
**Selected Approach:** Option A — Complete GoKwik Suite (Admin Control Hub + KwikPass Custom Web Login + Cart/Checkout Express Flow + Payment Webhooks V3 + Shiprocket & SMS Sync)

---

## 1. Intent & Why

The Secret Boutique uses a custom Laravel 13 e-commerce backend (non-Shopify) with existing Shiprocket fulfillment (`ShiprocketService`) and dtasit.ai SMS/OTP (`SmsService`).  
Because the store owner has access to the GoKwik Merchant Dashboard (Setup Hub), **every GoKwik credential, URL, secret, webhook key, and feature toggle must be 100% dynamic and editable from the Admin Panel (`/admin/settings`)**—with zero hardcoded credentials in `.env` or source files—and include a **"Test Connection / Verify Config"** action directly in the Admin Panel.

---

## 2. Goals, Non-Goals & Anti-Goals

### Goals
1. **100% Admin-Controlled Configuration (`/admin/settings` → GoKwik Tab):** Manage all IDs, secrets, Sandbox/Production environment switching, script/API URLs, webhook copy-URLs, feature toggles (`Cart Drawer`, `Cart Page`, `Checkout Page`, `KwikPass Login`, `COD in GoKwik`, `Auto-Push to Shiprocket`, `Order Confirmation SMS`), and a live **"Test GoKwik Connection"** button.
2. **KwikPass Custom Web Auth (`/api/gokwik/user/login` & `/api/gokwik/user/create`):** Implement the official GoKwik *Integration: Custom Web (Non-Shopify)* (`2113601537`) & *Custom Headless* (`1981612150`) contract so GoKwik's OTP login modal, SSO button (`kwikpass-sso-container`), and `page_view_kp` retargeting events work natively while keeping Laravel `users` & session as the single source of truth.
3. **Cart Drawer, Cart Page & Checkout Page Integration:** Render dynamic GoKwik Express Checkout / Buy Now triggers across Cart Drawer, Cart Page, and Payment Methods step whenever enabled, creating live sessions (`POST /gokwik/session`) with real cart items, coupon/offer discounts, and shipping charges.
4. **GoKwik Payment Webhooks V3 + Auto-Shiprocket + SMS Pipeline:** Support V3 webhook events (`transaction.successful`, `transaction.failure`, `transaction.auto_refund`, `refund.*` with SHA-512 HMAC verification) plus legacy checkout order webhooks, creating/updating `Order` & `PaymentLog`, syncing cart clearance, optionally auto-pushing to `ShiprocketService`, and sending customer confirmation via `SmsService`.

### Non-Goals
- Modifying Shopify-specific GoKwik flows (this project is a custom Laravel storefront).
- Replacing Razorpay or COD checkout routes; they stay active alongside GoKwik.
- Hardcoding merchant tokens or test secrets outside the DB/test suite.

### Anti-Goals
- Never expose `app_secret`, `webhook_secret`, or `kwikpass_jwt_secret` to client-side JavaScript (`window.merchantInfo` only receives `mid`, `environment`, `integrationType`, `gkPlatform`).
- Never mark an order `paid` from unverified frontend callbacks alone without backend signature verification.
- Never allow shipping or discount tampering from client payloads when creating an order or GoKwik session.

---

## 3. Key Architectural Decisions & Data Contract

### 3.1 Admin-Managed Settings Keys (`settings` table, group `gokwik`)
| Setting Key | Default | Purpose |
|---|---|---|
| `gokwik_enabled` | `0` / `1` | Master GoKwik switch |
| `gokwik_environment` | `sandbox` | `sandbox` or `production` |
| `gokwik_merchant_id` | `""` | GoKwik Merchant ID (`mid`) |
| `gokwik_app_id` | `""` | Server API `appid` header |
| `gokwik_app_secret` | `""` | Server API `appsecret` header |
| `gokwik_webhook_secret` | `""` | Webhook V3 HMAC-SHA512 / signature secret |
| `gokwik_api_url` | Auto from env (`https://sandbox.gokwik.co/v1` or `https://api.gokwik.co/v1`) | Server checkout API base URL |
| `gokwik_checkout_js_url` | `https://sandbox.gokwik.co/v1/checkout.js` (or prod override) | Checkout modal JS SDK URL |
| `kwikpass_enabled` | `0` | Master KwikPass OTP/SSO login switch |
| `kwikpass_pdp_base_url` | `https://sandbox.pdp.gokwik.co` (prod: `https://pdp.gokwik.co`) | KwikPass core & plugin script host |
| `kwikpass_jwt_secret` | `""` | Verifies `Authorization: Bearer <jwt>` on `/api/gokwik/user/login` & `/create` |
| `kwikpass_jwe_secret` | `""` | Decrypts SSO `kpToken` (optional server-side SSO) |
| `gokwik_show_in_cart_drawer` | `1` | Show GoKwik button inside slide-over cart drawer |
| `gokwik_show_in_cart_page` | `1` | Show GoKwik button on `/cart` page |
| `gokwik_show_in_checkout` | `1` | Show GoKwik payment option on `/checkout/payment-methods` |
| `gokwik_cod_enabled` | `1` | Allow COD orders inside GoKwik flow |
| `gokwik_auto_shiprocket` | `0` | Auto-push confirmed GoKwik order to `ShiprocketService` |
| `gokwik_send_sms` | `1` | Send order confirmation SMS via `SmsService` |

### 3.2 Dynamic Base URL Resolution (Builder Choice Locked)
When `gokwik_api_url` / `kwikpass_pdp_base_url` / `gokwik_checkout_js_url` are saved empty in Admin, `GoKwikService` automatically derives them from `gokwik_environment` (`sandbox` vs `production`). If an explicit URL is entered in Admin, that override wins.

### 3.3 Security & Webhook Verification Contract
- **Checkout Session (`POST /gokwik/session`):** Always computed server-side via `CartService::getSummary()` + `ShippingMethod` charge. Returns `{ status, data: { checkout_token, merchant_id, environment, checkout_js_url, order_payload, mode } }`.
- **KwikPass Backend Auth (`POST /api/gokwik/user/login`, `POST /api/gokwik/user/create`):**
  - Verifies `Authorization: Bearer <jwt>` (HS256 signed with `kwikpass_jwt_secret`) using a dedicated small helper/service so external unauthenticated requests are rejected with `401`.
  - Normalizes phone (`substr(digits, -10)`).
  - `/login`: Returns HTTP `200` with `{ isSuccess: true, data: { email, merchantAuthToken, userId, name } }` if found, or HTTP `200` with `{ isSuccess: false, error: "Customer account not found" }` if not found (per GoKwik doc contract!).
  - `/create`: Creates `User` (`phone`, `email`, `name`, random password) and returns `{ isSuccess: true, data: ... }`.
  - Also provides frontend CSRF-protected session bridge `POST /gokwik/session-login` verifying signed `merchantAuthToken` (or `kpToken`) to `Auth::login($user)` and call `CartService::mergeGuestCart()`!
- **Cart Fetch API (`GET /api/gokwik/cart/{cartToken}`):** Per GoKwik KwikPass/KwikChat contract, returns `{ items, checkout_url, is_checkout_initiated, checkout_initiated_at }`.
- **Payment Webhooks (`POST /webhooks/gokwik`):**
  - Supports GoKwik V3 JSON format (`entity: transaction|refund`, `event`, `data.hmac` = `hash_hmac('sha512', ...)` or SHA-512 string per GoKwik V3 contract: `${merchantReferenceId}|${paymentId}|${amount}|${currency}` for transactions and `${merchantReferenceId}|${paymentId}|${amount}` for refunds using `gokwik_webhook_secret`, as well as `X-GoKwik-Signature` SHA-256 HMAC fallback).
  - Handles `transaction.successful` (idempotently marks/creates `Order` paid + `PaymentLog`, dispatches Shiprocket if `gokwik_auto_shiprocket=1` & SMS if `gokwik_send_sms=1`), `transaction.failure`, `transaction.auto_refund`, and `refund.*` events.
- **Admin Diagnostics (`POST /admin/settings/gokwik/test`):**
  - Checks key completeness, verifies JWT/HMAC config, optionally pings GoKwik endpoint (`GET`/`POST` lightweight health/session probe when credentials are filled), and returns per-check pass/fail diagnostics + latency JSON to the Admin UI.

---

## 4. What Stays Modular for the Builder

- **Builder calls:** Exact file paths, route URIs, Blade partial splits, and database test cases will be detailed in `docs/superpowers/plans/2026-12-08-gokwik-full-integration.md`.
- **No DB migration needed** unless storing extra metadata: check `orders` table columns first (`gokwik_order_id`, `payment_method`, `payment_status`, `order_status` already exist; verify whether `payment_logs` table needs anything or already supports `status` values `paid`, `failed`, `refunded`, `auto_refund`).

---

## 5. Approaches Considered

- **Approach A (Selected — Full Suite):** Admin GoKwik Hub + KwikPass Custom Web Login + Cart/Checkout Buttons + Webhooks V3 + Auto-Shiprocket & SMS sync. Complete native + GoKwik experience with zero hardcoded config.
- **Approach B (Checkout & Webhooks Only):** Keep only dtasit.ai login and add GoKwik button + webhooks. Faster short-term, but lacks KwikPass SSO / Custom Web login & Cart Retargeting events requested by user.
