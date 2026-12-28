# SafeDev Technologies — Product Management User Flow Completion & Rebrand Plan

**Repository Root:** `safedev-technologies/`  
**Live Deployment:** `https://safedevtech.vercel.app` (Vercel Serverless `vercel-php@0.7.4`, Region `sin1`)  
**Database:** TiDB Cloud Serverless (MySQL-compatible)  
**Media Storage:** Supabase public bucket (`MEDIA_STORAGE=supabase` via `AdminImageUploadService` & `MediaController`)

---

## 1. Objectives

1. **Naming & URL Migration (`theme/themes` → `product/products`):**  
   Remove all `theme` / `themes` terminology and URLs from the product store, checkout, client portal, analytics, and admin product management, replacing them with **`product` / `products`** everywhere.
2. **End-to-End User Flow Completion:**  
   Make the entire lifecycle — *Storefront Discovery → Product Details → Login/Checkout → Payment & Approval → Digital Delivery (Google Drive / Subscription License + Nameserver Setup) → Client Portal → Admin Order Management* — 100% functional both locally and on Vercel serverless production.

---

## 2. Critical Scope Boundary (DO NOT Rename These)

The codebase has a separate **Website Color/CSS Appearance** feature that also uses the word `theme`. **Do NOT rename or break these files/symbols:**
- `project/app/Http/Controllers/Admin/FrontendThemeController.php` & routes `admin.frontend-theme.*` (`অন্যান্য পেজের রং`)
- `project/app/Services/FrontendThemeService.php`
- `project/resources/views/admin/frontend-theme/edit.blade.php`
- `project/resources/views/partial/front/theme.blade.php` (injects CSS color variables in `layouts/front.blade.php`)
- `generalsettings.theme_color` database column & `frontend_theme_settings` table
- CSS class names/tokens unrelated to products (e.g., `meta name="theme-color"`)

Only rename/refactor **Digital Product & Website Software Store** references from `theme/themes` to `product/products`.

---

## 3. Current Gap Summary (Baseline Verified)

| Area | Current State | Gap to Fix |
|---|---|---|
| **Routes & URLs** | `/themes`, `/theme/{slug}`, `/theme/{product:slug}/buy` | Must become `/products`, `/product/{slug}`, `/product/{product:slug}/buy` |
| **Main Navbar (`inqord-home.json`)** | Links only `Home`, `About`, `Services`, `Portfolio`, `Pricing`, `Contact` | No link to `/products`; public visitors cannot discover the store from navigation |
| **Storefront (`themes.blade.php`)** | Lists 9 paginated cards; broken images on 3 DB rows; no search/filter | Needs rename to `products.blade.php`, search/plan filter, `onerror` fallback, non-digital CTA fallback |
| **Missing Product Photos on Vercel** | `1786071246_bar.webp`, `1786071954_company.webp`, `1786072427_ngo.webp` return `HTTP 404` | Files missing from Supabase `media/images/products/` bucket & local `assets/images/products/` |
| **Google Drive Delivery on Vercel** | `GoogleDriveService` only reads `storage/app/google-drive-service-account.json` from disk | File is gitignored in `project/storage/app/.gitignore` (`*`), so Vercel fails with `Google Drive সেটআপ হয়নি`; needs Env JSON support |
| **Admin Product Management** | Only `All Themes` & `Add New Theme`; no `status` toggle in Edit/Create | Needs rename to `Product Management` / `All Products` / `Add New Product`; add `status` toggle + dedicated **Product Orders** page (`product_orders`) |
| **Analytics & Route Guide** | `SiteVisitTracker` tracks `^/theme/([^/]+)$` as `page_type = 'theme'`; `RouteGuideController` documents `/themes` | Update tracker & stats to support `/product/{slug}` (`page_type = 'product'`) while preserving historical `theme` counts; update `RouteGuideController` |

---

## 4. Detailed Implementation Plan

### Phase 1 — Routes, Controllers, Analytics & Terminology Migration (`theme` → `product`)

#### 1.1 Routes (`project/routes/web.php`)
- Replace duplicate `/themes` definitions (lines ~312, ~614–615, ~632–634):
  - `Route::get('/products', [App\Http\Controllers\Front\FrontendController::class, 'products'])->name('frontend.products');`
  - `Route::get('/product/{slug}', [App\Http\Controllers\Front\FrontendController::class, 'productDetails'])->name('frontend.product.details');`
  - `Route::get('/product/{product:slug}/buy', [App\Http\Controllers\DigitalProductPurchaseController::class, 'checkoutForm'])->name('digital-product.checkout');`
  - `Route::post('/product/{product:slug}/buy', [App\Http\Controllers\DigitalProductPurchaseController::class, 'checkout'])->name('digital-product.checkout.submit');`
- **Legacy URL handling:** If zero `/themes` or `/theme/*` routes should remain active, remove them cleanly; OR add permanent `301` redirects (`/themes` → `/products`, `/theme/{slug}` → `/product/{slug}`) only if preserving old shared links is desired. *(Confirm preference before finalizing; default per user instruction `"themes/theme name kisu thakbe na"` is to use `/products` and `/product/...` directly as canonical routes.)*
- Add Admin Product Orders routes inside the `admin.` authenticated group:
  - `Route::get('product-orders', [ProductOrderController::class, 'index'])->name('product-orders.index');`
  - `Route::post('product-orders/{order}/grant-drive', [ProductOrderController::class, 'grantDriveAccess'])->name('product-orders.grant-drive');`
  - `Route::post('product-orders/{order}/reset-downloads', [ProductOrderController::class, 'resetDownloads'])->name('product-orders.reset-downloads');`

#### 1.2 Frontend Controller (`project/app/Http/Controllers/Front/FrontendController.php`)
- Rename `themes()` method to `products(Request $request)`:
  - Accept optional query params `q` (search by `name`, `description`, `slug`) and `plan` (`all`, `subscription`, `one_time`).
  - Query `Product::where('status', 1)` with filters, paginate `9` items (`->withQueryString()`), and return `view('frontend.products', compact('products', 'gs', 'search', 'planFilter'))`.

#### 1.3 Site Visit Tracking & Admin Dashboard Analytics
- **`project/app/Services/SiteVisitTracker.php`:**
  - In `track(Request $request)`: update path matcher from `#^/theme/([^/]+)$#` to `#^/product/([^/]+)$#` and set `$pageType = 'product'`.
  - In `productViewStats(array $productIds)`: check both `'/product/' . $product->slug` and legacy `'/theme/' . $product->slug` when aggregating fallback path-only rows so existing view counts are not lost.
- **`project/app/Http/Controllers/Admin/DashboardController.php` & `project/resources/views/admin/dashboard.blade.php`:**
  - Query `SiteVisit::whereIn('page_type', ['product', 'theme'])` for total product views and traffic sources.
  - Rename quick link labels and dashboard stat labels:
    - `All Themes` → `All Products`
    - `Add New Theme` → `Add New Product`
    - `Themes` stat card → `Products`
    - `Theme page views` / `Theme Views` / `Theme Pages` → `Product page views` / `Product Views` / `Product Pages`
    - Keep internal variable keys clean or update JS/Blade keys (`trafficProduct`, `#trafficChartProduct`, etc.) consistently across controller and Blade.
- **`project/app/Services/CreativePayAppDashboardService.php`:**
  - Update quick links (`Theme Management` → `Product Management`, `All Themes` → `All Products`, `Add New Theme` → `Add New Product`, `' themes'` → `' products'`).
- **`project/app/Http/Controllers/Admin/RouteGuideController.php`:**
  - Update all route paths and descriptions from `/themes`, `/theme/{slug}`, `/theme/{product}/buy` to `/products`, `/product/{slug}`, `/product/{product}/buy` and label them as **Product Store / Product Details / Product Checkout**.
- **`project/app/Http/Controllers/Admin/ProductController.php`:**
  - Update flash messages (`থিম সফলভাবে যুক্ত হয়েছে` → `প্রোডাক্ট সফলভাবে যুক্ত হয়েছে`, etc.), action labels, default slug prefix `'theme-'` → `'product-'`, and handle `status` boolean on `store()` and `update()`.

---

### Phase 2 — Blade Views Rebrand (`theme/themes` → `product/products`) & UX Improvements

#### 2.1 Public Storefront Views
1. **`project/resources/views/frontend/themes.blade.php` → rename to `products.blade.php`:**
   - Rename CSS prefix `.thm-*` to `.prd-*` (optional or keep clean) and update all copy:
     - Banner title: `Our digital [products]`, crumb: `Products`
     - Perks text: *"We set the product up on your domain so you can go live fast."*
     - Section title: `Product store` / `Ready-made solutions, [built to grow]`
     - Card badge: `Premium product`
     - Meta pill: `$product->is_digital ? 'Instant delivery' : 'Web solution'`
     - Empty state: `No products available yet`
   - Add Search input (`q`) + Filter tabs/pills (`All`, `Subscription`, `One-time`) above the grid.
   - Non-digital fallback button: if `!$product->is_digital` and empty `$product->purchase_link`, render `<a href="{{ url('/contact') }}">Order / Enquire</a>`.
   - Image reliability: add safe `onerror` fallback on product `<img>` tags (e.g., fallback to `/assets/inqord/images/single-img-5.jpg` or `noimage.png` if missing) so `404` thumbnails never render broken icons.
   - Include `@include('frontend.partials.product-buy-modal')`.
2. **`project/resources/views/frontend/partials/theme-buy-modal.blade.php` → rename to `product-buy-modal.blade.php`:**
   - Update IDs/classes/copy (`productBuyModal`, `.js-product-buy`, *"Once payment is successful, a license for this domain will be generated automatically."*).
3. **`project/resources/views/frontend/product_details.blade.php`:**
   - Update breadcrumb `'Themes' => route('frontend.products')` → `'Products' => route('frontend.products')`.
   - Update `js-theme-buy` → `js-product-buy` and `@include('frontend.partials.product-buy-modal')`.
   - Add `onerror` image fallback on `.main-product-img`.
4. **`project/resources/views/frontend/digital_product_checkout.blade.php` & `digital_product_thankyou.blade.php`:**
   - Update breadcrumb `'Themes'` → `'Products'`, route calls to `route('frontend.products')`, and CTA `Browse themes` → `Browse products`.
5. **Other Frontend / Legal / Auth Views:**
   - `project/resources/views/partial/front/bn/log-reg-page.blade.php`: `Themes & digital products` → `Products & digital downloads`.
   - `project/resources/views/partial/front/bn/digital-product-success-page.blade.php`: rename DOM id `themeLicenseKey` → `productLicenseKey`.
   - `project/resources/views/pages/terms-of-service.blade.php`: update `Website themes` / `themes` terms copy to `Digital products & software`.

#### 2.2 Client Portal Views
- **`project/resources/views/user/client/dashboard.blade.php`:**
  - Replace `url('/themes')` & `Browse themes` → `route('frontend.products')` & `Browse products`.
  - Update *"Theme / website plans..."* → *"Products & website plans..."* and *"Themes, downloads, and support"* → *"Products, downloads, and support"*.
- **`project/resources/views/user/client/digital-downloads.blade.php`:**
  - Replace `route('frontend.themes')` → `route('frontend.products')`.
  - Replace `themes and digital products`, `Buy New Themes`, `buy a premium theme`, `Browse Themes` → `products`, `Buy New Products`, `Browse Products`.
- **`project/resources/views/user/services/index.blade.php`:**
  - Replace `route('frontend.themes')` → `route('frontend.products')` and *"Subscribe to a website product and we'll host it for you..."* / *"Browse products"*.

#### 2.3 Admin Views & Sidebar
- **`project/resources/views/partial/admin-role/super.blade.php`:**
  - Rename `Theme Management` → `Product Management`
  - Rename `All Themes` → `All Products`
  - Rename `Add New Theme` → `Add New Product`
  - Add `<li><a href="{{ route('admin.product-orders.index') }}"><span><i class="fas fa-receipt"></i> {{ __('Product Orders') }}</span></a></li>`
- **`project/resources/views/admin/product/index.blade.php` & `project/resources/views/admin/partials/theme-traffic-modal.blade.php`:**
  - Rename `theme-traffic-modal.blade.php` → `product-traffic-modal.blade.php`.
  - Update all UI strings (`Theme Management` → `Product Management`, `Themes` → `Products`, `Add New Theme` → `Add New Product`, `All Themes` → `All Products`, `Total Theme Views` → `Total Product Views`, delete confirmation text, modal chart labels).
  - Add a **Status** column (`Active` / `Hidden` badge) in the DataTable (`ProductController::datatables()`).
- **`project/resources/views/admin/product/create.blade.php` & `edit.blade.php`:**
  - Update all `Theme` labels (`Add New Product`, `Edit Product`, `Product Details`, `Product Name`, `/product/{{ $data->slug }}`, `theme.zip` → `product.zip`).
  - Add **Status (`Active / Published`)** toggle switch/checkbox (`name="status" value="1"`) to both Create and Edit forms.
- **`project/resources/views/admin/generalsettings/websiteContent.blade.php`:**
  - Update comment `{{-- Site payment settings (product / digital checkout) --}}`.

---

### Phase 3 — Storefront Navigation & Broken Product Images Remediation

1. **Add `Products` to Main Navigation (`project/storage/app/inqord-home.json`):**
   - Add `{ "label": "Products", "url": "/products", "submenu": "" }` inside `menu.items` (alongside `Services` and `Portfolio`, or inside `Services` dropdown based on preference).
   - Also check footer quick links / hero CTAs if desired so `/products` is discoverable from the homepage.
   - Verify `project/bootstrap/app.php` copies updated `storage/app/inqord-home.json` on Vercel cold start (if `/tmp/storage/app/inqord-home.json` already exists in a warm Vercel container, consider refreshing it when bundled file mtime is newer).
2. **Fix the 3 `HTTP 404` Product Images on Live Site:**
   - Currently `ngo-laravel-software`, `company-profile-laravel-script`, and `ukil-bar-laravel-software` reference filenames (`1786072427_ngo.webp`, `1786071954_company.webp`, `1786071246_bar.webp`) that do not exist in Supabase `media/images/products/` or local `assets/images/products/`.
   - **Action:** Either upload their actual `.webp` images via **Admin → All Products → Edit → Upload Image** (which automatically writes to Supabase bucket `media/images/products/` when `MEDIA_STORAGE=supabase`) OR update those 3 rows via Admin Edit using existing Media Library images until final screenshots are ready.

---

### Phase 4 — Vercel Runtime Readiness (Google Drive & Auth/Checkout Flow)

#### 4.1 Google Drive Credentials via Environment Variable
- **File 1: `project/config/digital_product.php`**
  - Add `'service_account_json' => env('GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON'),` under `'google_drive'`.
- **File 2: `project/app/Services/GoogleDriveService.php`**
  - Add helper `private function resolveEnvCredentials(): ?array`:
    - Read `config('digital_product.google_drive.service_account_json')`.
    - Support both raw JSON string (`{...}`) and base64-encoded JSON string.
    - Validate `client_email` & `private_key` exist.
  - Update `isConfigured(): bool` to return `true` when `resolveEnvCredentials() !== null` OR `is_readable($this->serviceAccountPath())`.
  - Update `credentials(): array` to check `resolveEnvCredentials()` first, then fall back to disk file `serviceAccountPath()`.
- **Deployment Step:**
  - Set `GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON` in Vercel Project Environment Variables (`production` & `preview`) using the JSON content from local `project/storage/app/google-drive-service-account.json` (never commit the secret JSON file to Git).

#### 4.2 Guest → Login/Register → Checkout Redirect Check
- Verify `GET /product/{product:slug}/buy` triggers Laravel `auth` middleware and sets `url.intended` in session.
- Verify both `Front\LoginController::login()` and `Front\RegisterController::register()` execute `redirect()->intended(...)` (returning the buyer straight back to `/product/{slug}/buy`).
- Check **Admin → Website Settings** on live deployment to confirm:
  - At least one payment method (`bKash`/`Nagad`/`Rocket` or `PayMethod`) + `payment_mode` (`sms` or `manual`) is configured so `CreativePayService::isConfigured()` returns `true`.
  - SMTP (`is_smtp = 1`) is configured if paid-order confirmation emails should be delivered automatically.
  - Default `Nameservers` (`Admin -> Nameservers`) are set for subscription products.

---

### Phase 5 — Admin Operations Completion (`Product Orders` Management)

Create full visibility and operational recovery tools for admins over the `product_orders` table:

1. **New Controller: `project/app/Http/Controllers/Admin/ProductOrderController.php`**
   - Guarded by `auth:admin` + `admin.otp`.
   - **`index(Request $request)`:**
     - Paginated list of `ProductOrder::with(['product', 'license', 'user'])->latest('id')`.
     - Filters: `status` (`all`, `paid`, `pending`, `failed`), `type` (`all`, `subscription`, `digital`), and search (`customer_name`, `customer_email`, `install_domain`, `invoice_id`).
     - Summary stats: Total Orders, Paid, Pending, Subscription Orders, Drive Access Pending/Failed.
   - **`grantDriveAccess(ProductOrder $order)`:**
     - Requires `$order->isPaid()` and `!$order->isSubscription()`.
     - Calls `app(DigitalProductDriveAccessService::class)->grantForOrder($order)` (if `drive_access_granted_at` failed earlier or Google Drive was configured later) and flashes success/error message.
   - **`resetDownloads(ProductOrder $order)`:**
     - Resets `download_count` to `0` (or increments `download_limit`) so support can help buyers who hit their limit.
2. **New View: `project/resources/views/admin/product-orders/index.blade.php`**
   - Styled with existing `adm-pro` classes (`pro-hero`, `adm-panel`, badges, filter bar, modal/form buttons).
   - Displays: Order `#DP-000001`, Product Name & Photo, Customer (`name`, `email`, `phone`), Plan/Domain (`install_domain` + `billing_cycle`), Amount, Status badge, Downloads (`used / limit`), Drive Access (`Granted to email` or `Not granted`), License Key link, and Action buttons (**Grant Drive**, **Reset Downloads**, **Check Payment** link if pending).

---

## 5. Verification & QA Checklist

Execute these checks after completing all edits:

1. **Syntax & Route Validation (Local):**
   - Run `php -l` on all modified/created PHP files (`routes/web.php`, controllers, services).
   - Run `php artisan route:list` and confirm `/products`, `/product/{slug}`, `/product/{product}/buy`, `admin.products.*`, and `admin.product-orders.*` are registered with expected names & middleware.
   - Grep codebase (`grep -rn -i "theme" project/routes/ project/resources/views/frontend/ project/resources/views/user/ project/resources/views/admin/product*`) to confirm zero unintended `theme/themes` strings remain in product flows.
2. **Browser QA (Playwright Desktop + Mobile):**
   - Visit `/`, verify `Products` link in navbar works.
   - Visit `/products`, test search & plan filter, verify zero broken images and zero console errors.
   - Visit `/product/ngo-laravel-software`, verify product details, demos, tutorials, and `Buy now` / `Choose plan & buy`.
   - Test guest click on `Buy now` → redirects to `/login` → login returns to `/product/{slug}/buy`.
   - Test checkout form validation (`install_domain` + plan selection).
   - Test Admin `/admin/products` (create/edit with `status` toggle) and `/admin/product-orders` (filters, Drive grant, download reset).
3. **Production Deployment Verification (`https://safedevtech.vercel.app`):**
   - Push changes to GitHub `main` and wait for Vercel deployment `READY`.
   - Verify `GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON` env var is set on Vercel.
   - Confirm live `/products` returns `HTTP 200`, all product card images return `200`/`302` (zero `404`), and old `/themes` is removed/redirected as configured.
