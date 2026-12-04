# The Secret Boutique (`tsb`) — Architecture & Schema Specification

**Target Stack:** Laravel 13 (`^13.17`), PHP `^8.3`, SQLite (`database/database.sqlite`), Tailwind CSS v4, Vite.  
**Legacy Source:** `C:\xampp_old\htdocs\Digi_Laravel_Prrojects\thesecretb`  
**New Codebase:** `C:\xampp_old\htdocs\Digi_Laravel_Prrojects\tsb`

---

## 1. Architectural Principles & Bloat Removal

The legacy `thesecretb` codebase is built on ViserMart/ViserLab. For `tsb`, we are keeping 100% of the D2C boutique domain, storefront UX, and Indian D2C integrations while stripping all ViserMart bloat:

| Removed (ViserMart Bloat) | Replaced / Kept in `tsb` |
| :--- | :--- |
| 30+ crypto & foreign payment gateways (`Binance`, `BTCPay`, `CoinbaseCommerce`, `Paypal`, `Stripe`, `Skrill`, etc.) | **Razorpay**, **Cash on Delivery (COD)**, and **GoKwik** (Smart Cart & Checkout) |
| `deposits` & `gateways` / `gateway_currencies` multi-currency wallet flow | Direct `orders` payment tracking + `payment_logs` audit table (INR `₹` primary) |
| `support_tickets` / `support_messages` | Clean `contact` form + email/SMS notification |
| KYC verification, `device_tokens`, `digital_files`, `user_logins` bloat | Clean `users` + `admins` guards |
| ViserLab license checks, `extensions`, `frontends` JSON-blob CMS | Dedicated typed tables: `banners`, `lgbtq_collections`, `lgbtq_promo_banners`, `pages`, `settings` |
| `media` table indirection for every image | Direct `product_images` + clean `storage/app/public/...` or `public/assets/...` paths |

### SQLite Compatibility Rules
- Use standard Laravel 13 schema types (`id()`, `string()`, `text()`, `integer()`, `decimal(10, 2)`, `boolean()`, `json()`, `timestamp()`, `softDeletes()`).
- **Never** use MySQL-only `enum()` or raw `BINARY` comparisons (use `string` columns with PHP `App\Enums\*` or constants, and case-sensitive/exact matching in PHP or `COLLATE BINARY` only if needed—better yet, store coupon codes uppercased).
- Enable SQLite foreign keys (`DB_FOREIGN_KEYS=true` in `.env` / `config/database.php`).

---

## 2. Database Schema (Migrations)

### 2.1 Auth & Users
- **`admins`**: `id`, `name`, `email` (unique), `username` (unique), `password`, `remember_token`, `timestamps`.
- **`users`**: `id`, `name`, `email` (unique), `phone` (nullable, index), `password`, `default_shipping_address` (json, nullable), `email_verified_at` (nullable), `remember_token`, `timestamps`.

### 2.2 Catalog & Inventory
- **`categories`**: `id`, `parent_id` (nullable FK -> `categories.id` nullOnDelete), `name`, `slug` (unique), `description` (text, nullable), `image` (nullable), `icon` (nullable), `header_banner` (nullable), `is_featured` (boolean, default false), `is_active` (boolean, default true), `sort_order` (integer, default 0), `meta_title` (nullable), `meta_description` (nullable), `softDeletes`, `timestamps`.
- **`brands`**: `id`, `name`, `slug` (unique), `logo` (nullable), `is_featured` (boolean, default false), `is_active` (boolean, default true), `meta_title` (nullable), `meta_description` (nullable), `softDeletes`, `timestamps`.
- **`attributes`**: `id`, `name`, `type` (string: `text` | `color` | `image`, default `text`), `timestamps`.
- **`attribute_values`**: `id`, `attribute_id` (FK -> `attributes.id` cascadeOnDelete), `name`, `value` (string — hex code for color, label for text), `timestamps`.
- **`offers`**: `id`, `name`, `discount_type` (string: `fixed` | `percent`), `amount` (decimal 10,2), `starts_at` (timestamp, nullable), `ends_at` (timestamp, nullable), `banner_image` (nullable), `is_active` (boolean, default true), `timestamps`.
- **`products`**:
  - `id`, `brand_id` (nullable FK -> `brands.id` nullOnDelete), `offer_id` (nullable FK -> `offers.id` nullOnDelete)
  - `name`, `slug` (unique), `sku` (nullable, index)
  - `product_type` (string: `simple` | `variable`, default `simple`)
  - `regular_price` (decimal 10,2, default 0), `sale_price` (decimal 10,2, nullable), `sale_starts_from` (timestamp, nullable), `sale_ends_at` (timestamp, nullable)
  - `track_inventory` (boolean, default true), `in_stock` (integer, default 0), `alert_quantity` (integer, default 5)
  - `summary` (text, nullable), `description` (longText, nullable)
  - `extra_descriptions` (json, nullable — array of `{key, value}`), `specifications` (json, nullable — array of `{key, value}`)
  - `main_image` (string, nullable)
  - `is_published` (boolean, default true), `show_in_products_page` (boolean, default true), `is_featured` (boolean, default false), `is_lgbtq` (boolean, default false)
  - `meta_title` (nullable), `meta_description` (text, nullable), `meta_keywords` (json, nullable)
  - `softDeletes`, `timestamps`.
- **Pivot Tables**:
  - `category_product`: `category_id`, `product_id` (composite PK).
  - `attribute_product`: `attribute_id`, `product_id` (composite PK).
  - `attribute_value_product`: `attribute_value_id`, `product_id`, `product_image_id` (nullable).
- **`product_variants`**: `id`, `product_id` (FK -> `products.id` cascadeOnDelete), `sku` (nullable, index), `name` (nullable), `attribute_value_ids` (json — array of `attribute_value.id`), `regular_price` (decimal 10,2), `sale_price` (decimal 10,2, nullable), `sale_starts_from` (timestamp, nullable), `sale_ends_at` (timestamp, nullable), `manage_stock` (boolean, default true), `track_inventory` (boolean, default true), `in_stock` (integer, default 0), `alert_quantity` (integer, default 5), `image` (string, nullable), `is_published` (boolean, default true), `softDeletes`, `timestamps`.
- **`product_images`**: `id`, `product_id` (FK -> `products.id` cascadeOnDelete), `product_variant_id` (nullable FK -> `product_variants.id` nullOnDelete), `path` (string), `is_main` (boolean, default false), `sort_order` (integer, default 0), `timestamps`.
- **`product_reviews`**: `id`, `product_id` (FK -> `products.id` cascadeOnDelete), `user_id` (nullable FK -> `users.id` nullOnDelete), `reviewer_name` (nullable), `rating` (unsignedTinyInteger 1-5), `title` (nullable), `comment` (text, nullable), `status` (string: `pending` | `approved` | `rejected`, default `pending`), `timestamps`.

### 2.3 Cart, Wishlist, Coupons & Shipping
- **`carts`**: `id`, `user_id` (nullable FK -> `users.id` cascadeOnDelete), `session_id` (string, index), `product_id` (FK -> `products.id` cascadeOnDelete), `product_variant_id` (nullable FK -> `product_variants.id` cascadeOnDelete), `quantity` (integer, default 1), `timestamps`.
- **`wishlists`**: `id`, `user_id` (nullable FK -> `users.id` cascadeOnDelete), `session_id` (string, index), `product_id` (FK -> `products.id` cascadeOnDelete), `timestamps`.
- **`shipping_methods`**: `id`, `name`, `description` (nullable), `charge` (decimal 10,2, default 0), `free_above_amount` (decimal 10,2, nullable), `estimated_days` (string, nullable), `is_active` (boolean, default true), `timestamps`.
- **`coupons`**: `id`, `code` (unique, uppercase), `name` (nullable), `discount_type` (string: `fixed` | `percent`), `amount` (decimal 10,2), `minimum_spend` (decimal 10,2, nullable), `maximum_spend` (decimal 10,2, nullable), `usage_limit` (integer, nullable), `used_count` (integer, default 0), `starts_at` (timestamp, nullable), `expires_at` (timestamp, nullable), `is_active` (boolean, default true), `timestamps`.
- **`coupon_category`** / **`coupon_product`** (optional scoping pivots).

### 2.4 Orders & Fulfillment
- **`orders`**:
  - `id`, `order_number` (unique, e.g. `TSB-20261203-XXXX`), `user_id` (nullable FK -> `users.id` nullOnDelete), `session_id` (nullable)
  - `customer_name`, `customer_email` (nullable), `customer_phone`
  - `shipping_address` (json: `{firstname, lastname, mobile, email, address, city, state, zip, country}`)
  - `shipping_method_id` (nullable FK -> `shipping_methods.id` nullOnDelete)
  - `subtotal` (decimal 10,2), `discount_amount` (decimal 10,2, default 0), `shipping_charge` (decimal 10,2, default 0), `total_amount` (decimal 10,2)
  - `coupon_code` (nullable)
  - `payment_method` (string: `razorpay` | `cod` | `gokwik`), `payment_status` (string: `pending` | `paid` | `failed` | `refunded`, default `pending`), `is_cod` (boolean, default false)
  - `order_status` (string: `pending` | `processing` | `dispatched` | `delivered` | `cancelled` | `returned`, default `pending`)
  - `courier_name` (nullable, e.g. `shiprocket`), `courier_order_id` (nullable, index), `courier_shipment_id` (nullable, index), `tracking_number` (nullable)
  - `gokwik_order_id` (nullable, index)
  - `notes` (text, nullable), `timestamps`.
- **`order_items`**: `id`, `order_id` (FK -> `orders.id` cascadeOnDelete), `product_id` (nullable FK -> `products.id` nullOnDelete), `product_variant_id` (nullable FK -> `product_variants.id` nullOnDelete), `product_name`, `sku` (nullable), `variant_details` (json, nullable), `quantity` (integer), `unit_price` (decimal 10,2), `total_price` (decimal 10,2), `timestamps`.

### 2.5 Storefront CMS, LGBTQ+ & Logs
- **`banners`**: `id`, `placement` (string: `home_hero` | `home_offer` | `lgbtq_hero` | `category_promo`), `title` (nullable), `subtitle` (nullable), `button_text` (nullable), `link` (nullable), `desktop_image` (string), `mobile_image` (string, nullable), `sort_order` (integer, default 0), `is_active` (boolean, default true), `timestamps`.
- **`lgbtq_collections`**: `id`, `title`, `slug` (unique), `description` (text, nullable), `product_ids` (json — array of `product.id`), `sort_order` (integer, default 0), `is_active` (boolean, default true), `timestamps`.
- **`lgbtq_promo_banners`**: `id`, `unique_key` (unique), `title`, `type` (unsignedTinyInteger: `1`, `2`, or `3` columns), `images` (json — array of `{image, link}`), `sort_order` (integer, default 0), `is_active` (boolean, default true), `timestamps`.
- **`pages`**: `id`, `slug` (unique), `title`, `content` (longText, nullable), `sections` (json, nullable), `meta_title` (nullable), `meta_description` (text, nullable), `is_active` (boolean, default true), `timestamps`.
- **`settings`**: `id`, `key` (unique), `value` (text, nullable), `group` (string: `general` | `razorpay` | `shiprocket` | `sms` | `gokwik`, default `general`), `timestamps`.
- **`sms_logs`**: `id`, `phone`, `message` (text), `template_id` (nullable), `provider` (string), `status` (string: `sent` | `failed`), `response_payload` (json, nullable), `timestamps`.
- **`payment_logs`**: `id`, `order_id` (nullable FK -> `orders.id` nullOnDelete), `gateway` (string: `razorpay` | `gokwik` | `cod`), `gateway_order_id` (nullable, index), `gateway_payment_id` (nullable, index), `amount` (decimal 10,2), `currency` (string, default `INR`), `status` (string), `payload` (json, nullable), `timestamps`.
- **`subscribers`**: `id`, `email` (unique), `name` (nullable), `source` (string: `footer` | `lgbtq_popup`, default `footer`), `timestamps`.

---

## 3. Storefront Route & View-Model Contracts

Controllers must provide these exact route names and view variables so the ported Blade views work seamlessly:

### 3.1 Key Routes
- **Public Storefront**:
  - `GET /` -> `home` (`SiteController@index`)
  - `GET /lgbtq` -> `lgbtq` (`SiteController@lgbtq`)
  - `GET /products` -> `product.all` (`ProductController@products`)
  - `GET /products/{category:slug}` -> `product.by.category` (`ProductController@productByCategory`)
  - `GET /{slug}/products` -> `product.by.brand` (`ProductController@productsByBrand`)
  - `GET /product/{slug}` -> `product.detail` (`ProductController@productDetails`)
  - `GET /product/{slug}/stock-by-variant` -> `product.variant.stock`
  - `GET /images-by-variant/{productId}` -> `product.variant.image`
  - `GET /categories` -> `categories`, `GET /brands` -> `brands`, `GET /offers` -> `offers`, `GET /track-order` -> `order.track`
  - `GET /about-us` -> `about`, `GET /faq` -> `faq`, `GET /contact` -> `contact`, `POST /contact-submit` -> `contact.submit`, `GET /policy/{slug}` -> `policy.pages`
  - `POST /subscribe` -> `subscribe`, `POST /popup-submit` -> `popup.submit`
- **Cart & Wishlist**:
  - `GET /cart` -> `cart.page`, `POST /add-to-cart/{productId}` -> `cart.add`, `POST /cart-update/{id}` -> `cart.update`, `POST /remove-from-cart/{id}` -> `cart.remove`
  - `GET /cart-shortlist` -> `cart.shortlist`, `GET /cart-items-count` -> `cart.items.count`, `GET /cart-subtotal` -> `cart.items.subtotal`
  - `POST /apply-coupon` -> `cart.coupon.apply`, `POST /remove-coupon` -> `cart.coupon.remove`
  - `GET /wishlist` -> `wishlist.page`, `POST /add-to-wishlist/{productId}` -> `wishlist.add`, `POST /remove-from-wishlist/{id}` -> `wishlist.remove`
- **Checkout & Payments**:
  - `GET /checkout` -> `checkout.index`, `POST /checkout/place-order` -> `checkout.place`
  - `POST /checkout/razorpay/verify` -> `checkout.razorpay.verify`
  - `GET /order-confirmation/{order:order_number}` -> `checkout.confirmation`
- **GoKwik Smart Cart & Checkout**:
  - `POST /gokwik/session` -> `gokwik.session` (returns checkout payload + token for GoKwik modal)
- **Webhooks (CSRF-exempt, signature-verified)**:
  - `POST /webhooks/razorpay` -> `webhooks.razorpay`
  - `POST /webhooks/shiprocket` -> `webhooks.shiprocket`
  - `POST /webhooks/gokwik` -> `webhooks.gokwik`
- **Admin (`/admin/*`, `auth:admin` middleware)**:
  - `admin.login`, `admin.dashboard`, `admin.products.*`, `admin.categories.*`, `admin.brands.*`, `admin.attributes.*`, `admin.orders.*`, `admin.coupons.*`, `admin.offers.*`, `admin.shipping.*`, `admin.banners.*`, `admin.lgbtq.*`, `admin.pages.*`, `admin.settings.*`, `admin.logs.sms`, `admin.logs.payments`.

### 3.2 Expected View Variables
- **`home.blade.php`**: `$pageTitle`, `$bannerSliders` (`Banner::placement('home_hero')->active()->ordered()->get()`), `$offerBanner` (`Banner::placement('home_offer')->active()->first()`), `$featuredCategories`, `$featuredProducts`, `$newArrivals`, `$bestSellers`.
- **`products.blade.php`**: `$pageTitle`, `$products` (paginated `Product` with `categories`, `brand`, `productVariants`, `images`, `activeOffer`, `reviews_count`, `reviews_avg_rating`), `$category` (optional), `$brand` (optional), `$breadcrumbs` (assoc array `label => url|null`), `$brands`, `$categories`, `$attributes` (with `attributeValues`), `$minPrice`, `$maxPrice`.
- **`product_details.blade.php` & `partials/quick_view.blade.php`**: `$pageTitle`, `$product` (loaded with `brand`, `categories`, `activeOffer`, `productVariants`, `attributes`, `attributeValues`, `images`, `reviews`), `$images`, `$quickView` (bool), `$otherProductsTitle`, `$otherProducts`.
- **`lgbtq.blade.php`**: `$pageTitle`, `$bannerSliders` (`lgbtq_hero`), `$lgbtqSubcategories` (ordered: `Prothesis`, `Wigs`, `Shoes`, `Nails`, `Makeup Station`), `$subcategoryProducts` (`[subcatName => Collection<Product>]`), `$collections` (`LgbtqCollection` active), `$promoBanners` (`LgbtqPromoBanner` active).

---

## 4. Service & Integration Contracts

All services live in `app/Services/` and read credentials from `config/services.php` (backed by `.env` and `settings` table overrides).

### 4.1 `App\Services\CartService`
- Resolves cart scope by `auth()->id()` or `session()->getId()`.
- `getSummary(): array` -> `['items', 'count', 'subtotal', 'discount', 'coupon_code', 'total']`.
- `add(int $productId, ?int $variantId, int $qty): Cart` (validates stock).
- `updateQuantity(int $cartId, int $qty): Cart` / `remove(int $cartId): void` / `clear(): void`.
- `applyCoupon(string $code): Coupon` / `removeCoupon(): void`.

### 4.2 `App\Services\RazorpayService`
- `createOrder(Order $order): array` — Calls Razorpay Orders API (`https://api.razorpay.com/v1/orders`) with `amount` in paise (`round($order->total_amount * 100)`), `currency => 'INR'`, `receipt => $order->order_number`. Logs to `payment_logs` and returns `['razorpay_order_id', 'key_id', 'amount', 'currency']`.
- `verifySignature(string $razorpayOrderId, string $razorpayPaymentId, string $signature): bool` — Verifies `hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret)` using `hash_equals()`.
- `handleWebhook(array $payload, string $signature): void` — Verifies `X-Razorpay-Signature` with webhook secret, updates `Order` (`payment_status = 'paid'`, `order_status = 'processing'`) and `PaymentLog` idempotently.

### 4.3 `App\Services\ShiprocketService`
- `authenticate(): string` — `POST {baseUrl}/auth/login`, caches token for 240 hours (Shiprocket tokens last 10 days).
- `createOrder(Order $order, float $length, float $width, float $height, float $weight): array` — `POST {baseUrl}/orders/create/adhoc` using `$order->shipping_address`, `$order->is_cod ? 'COD' : 'PREPAID'`, and `$order->items`. Updates `courier_order_id`, `courier_shipment_id`, `courier_name = 'shiprocket'`.
- `cancelShipment(int|string $courierOrderId): array` — `POST {baseUrl}/orders/cancel`.
- `getOrderDetails(int|string $shipmentId): ?array` — `GET {baseUrl}/shipments/{shipmentId}`, updates `tracking_number` & `order_status`.
- `handleWebhook(array $payload): void` — Maps `shipment_status_id`: `'6' => 'processing'`, `'7' => 'dispatched'`, `'8' => 'delivered'`, `'10' => 'returned'`.

### 4.4 `App\Services\SmsService`
- `send(string $phone, string $message, ?string $dltTemplateId = null): bool`
- Supports drivers via `config('services.sms.driver')`:
  - `log`: Writes to Laravel log + `sms_logs` (default for local/testing).
  - `custom`: Sends HTTP GET/POST to configured DLT gateway URL with `{{number}}`, `{{message}}`, `{{dlt_template_id}}` placeholders.
  - `twilio`: Sends via Twilio REST API.
- Always creates a row in `sms_logs` with status `sent` or `failed` and response payload.

### 4.5 `App\Services\GoKwikService` (Smart Cart & Checkout)
- `createCheckoutSession(array $cartSummary, ?User $user = null): array` — Builds GoKwik checkout payload (`merchant_id`, `merchant_order_id`, `amount` in paise, `currency => 'INR'`, `cart_items`, `customer` prefill if logged in), calls GoKwik session endpoint (or generates signed local session when in sandbox/mock mode), and returns `['checkout_token', 'merchant_id', 'order_payload']` for the Smart Cart JS drawer.
- `verifyWebhook(string $rawBody, string $signature): bool` — Verifies HMAC-SHA256 `X-GoKwik-Signature` using `hash_equals()`.
- `handleOrderWebhook(array $payload): Order` — Idempotently creates or updates `Order` + `OrderItem` + `PaymentLog` from GoKwik's confirmed order payload (supports Prepaid & COD), clears the user/session cart, and dispatches order confirmation SMS via `SmsService`.
