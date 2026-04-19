# OTT — Online Trade Terminal

> A global marketplace where every order is handled personally by a real admin.
> Buyers chat with OTT admin, sellers list products and receive Bitcoin payouts.
> No automated checkout, no bots.

**Author:** Makeri, Jerry Isuwa — [github.com/jerryisuwamakeri](https://github.com/jerryisuwamakeri)

---

## Table of Contents

1. [Overview](#overview)
2. [How It Works](#how-it-works)
3. [Pricing](#pricing)
4. [Tech Stack](#tech-stack)
5. [Project Structure](#project-structure)
6. [Development Setup](#development-setup)
7. [Database Setup (MySQL)](#database-setup-mysql)
8. [cPanel / Shared Hosting Deployment](#cpanel--shared-hosting-deployment)
9. [Environment Variables](#environment-variables)
10. [Default Login Credentials](#default-login-credentials)
11. [User Roles](#user-roles)
12. [All Endpoints](#all-endpoints)
13. [Key Features](#key-features)
14. [Email & Notifications](#email--notifications)
15. [Bitcoin & Payments](#bitcoin--payments)
16. [File Uploads](#file-uploads)
17. [Security Notes](#security-notes)

---

## Overview

OTT (Online Trade Terminal) is a Laravel 11 marketplace where:

- **Buyers** browse stores, click Order, and chat with admin to complete a purchase
- **Sellers** list products, manage their store, and receive Bitcoin payouts through admin
- **Admin** mediates every transaction — coordinates buyer and seller, sets payment amounts, confirms Bitcoin receipts, and activates stores

All order payments are made in **Bitcoin only**. Store subscriptions and verification badges are paid via **Flutterwave** (card, bank transfer, mobile money).

---

## How It Works

### Buyer flow
1. Browse stores and products on the marketplace
2. Click **Order** on any product → private chat with OTT admin opens instantly
3. Admin contacts the seller on the buyer's behalf
4. Admin sets the BTC payment amount in the chat
5. Buyer sends Bitcoin to admin's wallet address
6. Admin confirms receipt → seller ships → order marked complete

### Seller flow
1. Register → store created → redirected to pay **$2.50/month** activation
2. Admin reviews payment screenshot → activates store within 24 hours
3. Products go live on the marketplace
4. Admin notifies seller when a buyer places an order
5. Seller ships → admin sends BTC payout (minus 3% platform fee) to seller's Bitcoin wallet

### Admin flow
1. Receive new order notification (email + bell)
2. Open **Admin Chat Portal** — 3-column desktop layout: Buyer list (left) | Active chat (center) | Seller list (right, "Live")
3. Search and link the seller store to the buyer's order
4. Set BTC payment amount → buyer pays → confirm payment
5. Manage subscriptions, users, revenue, and store verifications from the admin panel

---

## Pricing

### Store Activation — required to sell

| Plan | Price | Billing |
|------|-------|---------|
| Monthly | **$2.50** | Billed monthly |

Paid via Flutterwave. Upload payment screenshot → admin activates within 24 hours.

### Business Verification — optional blue ✓ badge

| Plan | Price | Per month | Savings |
|------|-------|-----------|---------|
| 1 Month | **$7.50** | $7.50/mo | — |
| 6 Months | **$34.65** | $5.78/mo | Save $10.35 — 23% off |
| 1 Year | **$63.00** | $5.25/mo | Save $27.00 — 30% off |

### Platform Fee

OTT takes a **3% platform fee** on completed orders.
Sellers receive **97%** of the product price as a Bitcoin payout.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 (PHP 8.2+) |
| Frontend | Livewire 3, Alpine.js, Tailwind CSS |
| Database | MySQL 8+ (production), SQLite (local dev) |
| Build tool | Vite |
| Real-time | Laravel Reverb / Soketi (Pusher-compatible WebSockets) |
| Payments | Flutterwave (subscriptions), Bitcoin (orders) |
| Email | SMTP (any provider — configured in `.env`) |
| Queue | Sync (emails fire immediately, no worker needed) |
| Session | File (local) / Database (production) |
| Cache | Database |

---

## Project Structure

```
justinex/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   ├── Auth/           # Registration, login, password reset
│   │   │   ├── ChatController.php
│   │   │   ├── ProductController.php
│   │   │   ├── ReceiptController.php
│   │   │   ├── StoreController.php
│   │   │   └── SubscriptionController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       ├── SellerMiddleware.php
│   │       └── CheckUserActive.php
│   ├── Livewire/
│   │   ├── ChatBox.php                  # Chat UI component
│   │   ├── NotificationBell.php         # Live bell counter
│   │   ├── AdminChatPortal.php          # Admin 3-panel chat
│   │   ├── AdminUserSearch.php          # Real-time admin user search
│   │   ├── AdminVerificationSearch.php  # Real-time verification search
│   │   └── SellerOrderPortal.php        # Seller order management
│   ├── Models/                     # Eloquent models
│   ├── Services/
│   │   ├── NotificationService.php # Email + DB notifications
│   │   └── BtcRateService.php      # Live BTC/USD rate
│   └── Mail/
│       └── GenericMail.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── ott_database.sql            # Ready-to-import MySQL schema + seed data
├── resources/
│   └── views/
│       ├── admin/                  # Admin panel views
│       ├── auth/                   # Login, register pages
│       ├── chat/                   # Chat pages
│       ├── emails/                 # All email templates
│       ├── layouts/                # app.blade.php, guest.blade.php
│       ├── products/               # Product create, edit, show
│       ├── receipts/               # Order receipt (printable)
│       ├── seller/                 # Seller dashboard
│       └── stores/                 # Store pages
├── routes/
│   └── web.php
├── public/
│   ├── build/                      # Compiled Vite assets
│   ├── .htaccess                   # Laravel routing + PHP upload limits
│   └── .user.ini                   # PHP-FPM upload limits (cPanel)
├── .htaccess                       # Root-level (cPanel public_html/ hosting)
└── .env                            # Environment config
```

---

## Development Setup

### Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (built into PHP) — no separate database server needed for local dev

### Step-by-step

```bash
# 1. Clone the repository
git clone https://github.com/jerryisuwamakeri/justinex.git
cd justinex

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 5. Configure local environment
#    Open .env and ensure:
#      DB_CONNECTION=sqlite
#      SESSION_DRIVER=file

# 6. Create the SQLite database file
touch database/database.sqlite

# 7. Run migrations and seed demo data
php artisan migrate --seed

# 8. Link storage for uploaded files
php artisan storage:link

# 9. Build frontend assets
npm run build
```

### Start the dev server

```bash
# Single command — all you need for local development
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000).

> **Hot-reload during development:** run `npm run dev` in a second terminal.
> **Real-time chat (WebSockets):** run `php artisan reverb:start` in a third terminal.
> Without Reverb, chat falls back to Livewire 2-second polling and still works.

### Running Tests

The test suite uses an in-memory SQLite database — no setup required.

```bash
php artisan test
```

Expected: **97 tests, 174 assertions, 0 failures.**

Test files:

| File | Coverage |
|------|---------|
| `tests/Feature/Auth/AuthenticationTest.php` | Login / logout |
| `tests/Feature/Auth/RegistrationTest.php` | Registration + validation |
| `tests/Feature/Auth/PasswordResetTest.php` | Password reset flow |
| `tests/Feature/Auth/PasswordUpdateTest.php` | Password change |
| `tests/Feature/Auth/PasswordConfirmationTest.php` | Confirm password screen |
| `tests/Feature/ProfileTest.php` | Profile update + account delete |
| `tests/Feature/PublicRoutesTest.php` | All public pages load correctly |
| `tests/Feature/AdminRoutesTest.php` | Admin panel access + CRUD |
| `tests/Feature/ChatAndReceiptTest.php` | Chat send, cancel, receipts |
| `tests/Feature/NotificationTest.php` | Notification poll + mark read |
| `tests/Feature/StoreAndProductTest.php` | Store creation, product CRUD |

---

## Database Setup (MySQL)

### Option A — Import the ready-made SQL file (recommended for cPanel)

```
database/ott_database.sql
```

1. In cPanel → **MySQL Databases**, create a database and user
2. Open **phpMyAdmin**, select the new database
3. Click **Import** → choose `database/ott_database.sql` → Go
4. Update `.env` with your credentials

### Option B — Run migrations (SSH or cPanel Terminal)

```bash
php artisan migrate --seed
```

### Database tables

| Table | Purpose |
|-------|---------|
| `users` | Buyers, sellers, and admins |
| `stores` | Seller storefronts |
| `products` | Product listings |
| `conversations` | Chat threads (buyer↔admin, admin↔seller) |
| `messages` | Individual chat messages |
| `store_subscriptions` | Store activation + verification payments |
| `store_verifications` | Verification badge records |
| `orders` | Order records |
| `admin_revenues` | Platform fee tracking |
| `bitcoin_transactions` | BTC payment records |
| `app_notifications` | In-app bell notifications |
| `app_settings` | Admin-configurable settings (BTC rate, etc.) |
| `fcm_tokens` | Firebase push notification tokens |
| `store_currency_requests` | Seller currency change requests |
| `sessions` | Database-backed sessions |
| `cache` / `cache_locks` | Database cache |
| `jobs` / `failed_jobs` | Queue tables (sync queue — not actively used) |

---

## cPanel / Shared Hosting Deployment

1. **Upload files** — upload the entire project to `public_html/`
   - `ottsource.zip` is ready for this: includes `vendor/`, excludes `node_modules/` and `.git/`

2. **Root `.htaccess`** — already included. Routes all traffic through `public/index.php`

3. **Import database** — import `database/ott_database.sql` via phpMyAdmin

4. **Configure `.env`:**

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ott_db
DB_USERNAME=your_cpanel_db_user
DB_PASSWORD=your_cpanel_db_password

MAIL_HOST=mail.yourdomain.com
MAIL_USERNAME=support@yourdomain.com
MAIL_PASSWORD=your_email_password

ADMIN_BTC_WALLET=your_bitcoin_wallet_address
```

5. **Storage symlink** — run once via cPanel Terminal:
```bash
php artisan storage:link
```

6. **Clear caches:**
```bash
php artisan config:clear && php artisan view:clear && php artisan cache:clear
```

### cPanel notes

- **No queue worker needed** — `QUEUE_CONNECTION=sync`
- **No Node.js needed** — compiled assets are in `public/build/`
- **PHP version** — set to **PHP 8.2+** in cPanel → Select PHP Version
- **WebSockets** — requires a long-running process (Reverb/Soketi). Without it, chat falls back to 2-second polling

---

## Environment Variables

```env
# Application
APP_NAME=OTT
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_KEY=base64:...          # generated by: php artisan key:generate

# Database (MySQL for production, SQLite for local)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ott_db
DB_USERNAME=ott_user
DB_PASSWORD=your_password

# Queue & Cache
QUEUE_CONNECTION=sync
CACHE_STORE=database
SESSION_DRIVER=database

# Mail (SMTP)
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=465
MAIL_USERNAME=support@yourdomain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="support@yourdomain.com"
MAIL_FROM_NAME="OTT"

# Bitcoin
ADMIN_BTC_WALLET=your_bitcoin_wallet_address
ADMIN_PLATFORM_FEE_PERCENT=3

# Subscription pricing (USD)
STORE_MONTHLY_FEE=2.50
VERIFICATION_MONTHLY_FEE=7.50

# Flutterwave (subscription payments)
FLUTTERWAVE_PUBLIC_KEY=FLWPUBK-...
FLUTTERWAVE_SECRET_KEY=FLWSECK-...
FLUTTERWAVE_ENCRYPTION_KEY=...

# WebSockets (Reverb / Soketi)
PUSHER_APP_ID=justinex
PUSHER_APP_KEY=justinex_key
PUSHER_APP_SECRET=justinex_secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

---

## Default Login Credentials

> **Change all passwords immediately after first login.**

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@ott.com | Admin@OTT2024! |
| Demo Seller | seller@ott.com | Password@123 |
| Demo Buyer | buyer@ott.com | Password@123 |

To reset admin password via Artisan:
```bash
php artisan tinker
App\Models\User::where('email','admin@ott.com')->first()->update(['password' => bcrypt('YourNewPassword!')]);
```

---

## User Roles

| Role | Access |
|------|--------|
| **buyer** | Browse stores, order products, chat with admin, view order history, download receipts |
| **seller** | Create store, list products, manage inventory, view orders, chat with admin |
| **admin** | Everything above + manage all users, activate stores, confirm payments, set BTC amounts, verify sellers, view revenue, export reports |

---

## All Endpoints

> All endpoints are web routes (HTML responses unless noted).
> Routes marked **Auth** require a logged-in session. **Admin** requires `role=admin`. **Seller** requires `role=seller`.

---

### Public — no authentication required

| Method | URI | Description |
|--------|-----|-------------|
| `GET` | `/` | Homepage — featured stores, latest products |
| `GET` | `/stores` | All active stores listing |
| `GET` | `/stores/{store:slug}` | Individual store page with products |
| `GET` | `/products/{product:slug}` | Product detail page |
| `GET` | `/pricing` | Subscription pricing page |
| `GET` | `/about` | About OTT page |
| `GET` | `/faq` | FAQ page |
| `GET` | `/contact` | Contact form page |
| `POST` | `/contact` | Submit contact form |
| `GET` | `/terms` | Terms of service |
| `GET` | `/privacy` | Privacy policy |

---

### Authentication

| Method | URI | Description |
|--------|-----|-------------|
| `GET` | `/register` | Registration form |
| `POST` | `/register` | Create new account (`name`, `email`, `password`, `role`, `store_name?`) |
| `GET` | `/login` | Login form |
| `POST` | `/login` | Authenticate user |
| `POST` | `/logout` | Log out (Auth) |
| `GET` | `/forgot-password` | Request password reset form |
| `POST` | `/forgot-password` | Send reset link email |
| `GET` | `/reset-password/{token}` | Password reset form |
| `POST` | `/reset-password` | Apply new password |
| `GET` | `/confirm-password` | Confirm password screen (Auth) |
| `POST` | `/confirm-password` | Verify password (Auth) |
| `GET` | `/verify-email` | Email verification notice (Auth) |
| `GET` | `/verify-email/{id}/{hash}` | Verify email link |
| `POST` | `/email/verification-notification` | Resend verification email (Auth) |

---

### Buyer — authenticated user

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/dashboard` | `dashboard` | Redirects to buyer chat list or seller dashboard based on role |
| `GET` | `/my-orders` | `chat.my-chats` | Buyer's active order/chat list |
| `GET` | `/order/{product:slug}` | `chat.order` | Open a new order chat for a product |
| `GET` | `/contact-admin` | `chat.contact-admin` | Open a direct message to admin (non-order) |
| `GET` | `/chat/{conversation}` | `chat.show` | View a specific chat thread |
| `POST` | `/chat/{conversation}/send` | `chat.send` | Send a message — returns JSON `{success, message}` |
| `POST` | `/chat/{conversation}/cancel` | `chat.cancel` | Cancel an open order (with `reason`) |
| `GET` | `/receipt/{conversation}` | `receipt.show` | Printable order receipt (available when payment confirmed / completed) |

---

### Profile — authenticated user

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/profile` | `profile.edit` | Edit profile form (name, email, username, avatar) |
| `PATCH` | `/profile` | `profile.update` | Save profile changes — avatar up to 15 MB |
| `PUT` | `/password` | `password.update` | Change password |
| `DELETE` | `/profile` | `profile.destroy` | Delete account (requires password confirmation) |

---

### Notifications — authenticated user

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/notifications/poll` | `notifications.poll` | Long-poll for unread count — returns JSON `{count}` |
| `POST` | `/notifications/mark-read` | `notifications.mark-read` | Mark all notifications as read |

---

### Store — authenticated seller/buyer

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/create-store` | `stores.create` | New store form |
| `POST` | `/create-store` | `stores.store` | Create store (name, description, category, logo, banner) |
| `GET` | `/seller/dashboard` | `seller.dashboard` | Seller stats, products, orders, subscription status |
| `GET` | `/seller/chat-admin` | `seller.chat-admin` | Seller direct message to admin |
| `POST` | `/seller/payout/save` | `seller.payout.save` | Save seller BTC wallet address |

---

### Products — authenticated seller

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/products/create` | `products.create` | Add new product form |
| `POST` | `/products` | `products.store` | Create product (name, description, price ≥ $50, images up to 15 MB each) |
| `GET` | `/products/{product}/edit` | `products.edit` | Edit product form (owner or admin only) |
| `PATCH` | `/products/{product}` | `products.update` | Update product (owner or admin only) |
| `DELETE` | `/products/{product}` | `products.destroy` | Soft-delete product (owner or admin only) |

---

### Subscriptions — authenticated seller

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/subscribe/store/{store}` | `subscription.store` | Store activation subscription page |
| `GET` | `/subscribe/verification/{store}` | `subscription.verification` | Verification badge subscription page |
| `POST` | `/subscribe/{store}/pay` | `subscription.submit` | Submit subscription (Flutterwave `transaction_id` + payment proof screenshot) |
| `POST` | `/flutterwave/verify-subscription` | `flutterwave.verify-subscription` | Flutterwave webhook/JS callback verification |
| `POST` | `/webhook/flutterwave` | `flutterwave.webhook` | Flutterwave server-side webhook |

---

### Admin — `role=admin` required

#### Dashboard & Profile

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin` | `admin.dashboard` | Revenue overview, recent orders, stats |
| `GET` | `/admin/profile` | `admin.profile` | Admin profile page |
| `PATCH` | `/admin/profile` | `admin.profile.update` | Update admin name / avatar |
| `PATCH` | `/admin/profile/password` | `admin.profile.password` | Change admin password |
| `PATCH` | `/admin/profile/wallets` | `admin.profile.wallets` | Update admin BTC wallet address |
| `PATCH` | `/admin/profile/btc-rate` | `admin.profile.btc-rate` | Set or clear BTC/USD rate override |
| `PATCH` | `/admin/profile/payout/{order}` | `admin.profile.payout.paid` | Mark seller payout as sent |

#### Chat Portal

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/chat` | `admin.chat.portal` | 3-column chat portal (buyer list / active chat / seller list) |
| `GET` | `/admin/chat/{conversation}` | `admin.chat.show` | Load a specific conversation in the portal |
| `POST` | `/admin/chat/{conversation}/send` | `admin.chat.send` | Send admin message — returns JSON `{success, message}` |
| `PATCH` | `/admin/chat/{conversation}/status` | `admin.chat.status` | Update conversation status (e.g. `in_progress`, `payment_confirmed`, `completed`) |

#### User Management

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/users` | `admin.users.index` | User list — real-time Livewire search by name/email/username, filter by role/status |
| `GET` | `/admin/users/{user}` | `admin.users.show` | User detail — profile, store, recent orders |
| `GET` | `/admin/users/{user}/message` | `admin.users.message` | Open admin→user direct chat |
| `POST` | `/admin/users/{user}/suspend` | `admin.users.suspend` | Suspend a user (with `reason`) |
| `PATCH` | `/admin/users/{user}/activate` | `admin.users.activate` | Reactivate a suspended user |
| `GET` | `/admin/users/export` | `admin.users.export` | Export user list as CSV or printable PDF (`?format=csv\|pdf&role=&status=&search=`) |

#### Store Management

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/stores/{store}/edit` | `admin.stores.admin-edit` | Edit store details (admin only) |
| `PATCH` | `/admin/stores/{store}` | `admin.stores.admin-update` | Save store changes — toggle `is_active` |

#### Subscriptions

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/subscriptions/pending` | `admin.subscriptions.pending` | Review pending subscription payments |
| `PATCH` | `/admin/subscriptions/{subscription}/confirm` | `admin.subscriptions.confirm` | Confirm subscription → activate store or grant badge |

#### Revenue

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/revenue` | `admin.revenue.index` | Revenue breakdown by source (orders, store subs, verification) |
| `GET` | `/admin/revenue/export` | `admin.revenue.export` | Export revenue as CSV or printable PDF (`?format=csv\|pdf&period=all\|month\|week`) |

#### Verification

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/verification` | `admin.verification.index` | Manage store verification badges — real-time Livewire search by store/owner, filter by status |
| `GET` | `/admin/verification/manual-log` | `admin.verification.manual-log` | Log of manually granted verifications |
| `POST` | `/admin/verification/{store}/grant` | `admin.verification.grant` | Manually grant verification badge to a store |
| `DELETE` | `/admin/verification/{verification}/revoke` | `admin.verification.revoke` | Revoke a verification badge |

#### Utility

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| `GET` | `/admin/setup/storage-link` | — | One-click storage symlink creation (for cPanel hosts without SSH) |
| `POST` | `/fcm-token` | `chat.fcm-token` | Save Firebase Cloud Messaging token for push notifications |

---

## Key Features

- **Admin-mediated orders** — no automated checkout; admin coordinates every transaction
- **3-panel chat portal** — admin sees buyer conversations (left), active chat (center), seller conversations (right, "Live" indicator)
- **Real-time messaging** — Livewire + WebSockets with audio beep on new messages and browser notifications
- **Bitcoin payments** — live BTC/USD rate with admin override; admin sets exact BTC amount per order
- **Flutterwave subscriptions** — sellers pay monthly activation fee; admin confirms via uploaded payment proof
- **Verified badge** — blue Meta-style ✓ badge for verified stores; paid or manually granted
- **Printable receipts** — branded PDF-ready receipt per order, available when payment is confirmed
- **CSV / PDF exports** — revenue and user lists exportable with OTT logo branding
- **Image upload** — drag-and-drop product images with instant preview; up to 5 images, 15 MB each
- **Seller dashboard** — order stats, revenue chart, product management, subscription management
- **Admin panel** — user management, store activation, revenue tracking, BTC rate settings, chat portal
- **Real-time admin search** — users and verification pages filter instantly as admin types, powered by Livewire with 300ms debounce
- **Email notifications** — welcome, new order, new message, payment confirmed, subscription confirmed, suspension/reactivation
- **In-app notifications** — live bell counter via Livewire polling with unread count badge
- **Soft deletes** — products, stores, orders, messages are soft-deleted (recoverable)
- **Mobile-friendly** — fully responsive Tailwind CSS design

---

## Email & Notifications

Emails fire **synchronously** (`QUEUE_CONNECTION=sync`) — no queue worker required.

### Email templates (`resources/views/emails/`)

| Template | Trigger |
|----------|---------|
| `welcome_buyer.blade.php` | New buyer registration |
| `welcome_seller.blade.php` | New seller registration (includes activation link) |
| `new_order.blade.php` | Admin notified of new buyer order |
| `new_message.blade.php` | Recipient notified of new chat message |
| `seller_linked.blade.php` | Seller notified when admin links them to an order |
| `payment_confirmed.blade.php` | Buyer notified when BTC payment is confirmed |
| `subscription_confirmed.blade.php` | Seller notified when subscription is activated |
| `account_suspended.blade.php` | User notified of account suspension |
| `account_activated.blade.php` | User notified of account reactivation |
| `currency_request_submitted.blade.php` | Admin notified of seller currency change request |
| `currency_request_reviewed.blade.php` | Seller notified of currency request decision |

### In-app notifications

The notification bell (top navbar) shows unread count via Livewire polling every 5 seconds. Clicking opens a dropdown with all notifications and direct links.

---

## Bitcoin & Payments

### Live BTC/USD rate

The app fetches the live rate from a public API. Admin can override it in **Admin → Profile → BTC Rate**. The override is stored in `app_settings`.

### Order payment flow

1. Admin opens buyer chat → sets BTC amount
2. Admin's wallet address (`ADMIN_BTC_WALLET` env) is shown to the buyer
3. Buyer sends BTC and notifies admin in chat
4. Admin confirms → order status set to `payment_confirmed`
5. Admin sends seller payout (product price minus 3% fee) to seller's BTC wallet

### Subscription payments (Flutterwave)

1. Seller selects a plan on the subscription page
2. Flutterwave payment modal opens (card / bank / mobile money)
3. On success, `store_subscription` record created with `status=pending`
4. Seller uploads payment proof screenshot
5. Admin reviews in **Admin → Subscriptions** → Confirm → store/badge activated

---

## File Uploads

| Type | Location | Max Size |
|------|----------|---------|
| Product images (up to 5) | `storage/app/public/products/` | 15 MB each |
| Store logo | `storage/app/public/stores/logos/` | 15 MB |
| Store banner | `storage/app/public/stores/banners/` | 15 MB |
| User / admin avatar | `storage/app/public/avatars/` | 15 MB |
| Payment proof screenshot | `storage/app/public/payment-proofs/` | 15 MB |

PHP upload limits set in `public/.htaccess` and `public/.user.ini`:

```
upload_max_filesize = 16M
post_max_size = 17M
```

All uploaded files are served via `public/storage → storage/app/public`.

---

## Security Notes

- All authenticated routes use Laravel's `auth` middleware
- Admin routes use `AdminMiddleware` (`role=admin` check)
- Seller routes use `SellerMiddleware` (`role=seller` check)
- `CheckUserActive` middleware blocks suspended users
- Rate limiting: chat send (30/min), order cancel (5/min), registration (5/hr), contact form (3/hr)
- CSRF protection on all forms
- SQL injection protected via Eloquent ORM
- File uploads validated by MIME type and size before storage
- Password policy enforced: min 8 chars, mixed case, number, symbol (HIBP check on production only)
- `.env` excluded from git — never commit credentials

---

## License

Private — all rights reserved. © 2025 OTT — Online Trade Terminal.

---

*Built by [Makeri, Jerry Isuwa](https://github.com/jerryisuwamakeri)*
# ott
