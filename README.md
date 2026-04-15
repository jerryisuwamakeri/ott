# OTT — Order Through Trenz

A personal marketplace where every order is handled by a real admin. Buyers chat directly with the OTT admin, sellers list products and receive crypto payouts. No automated checkout, no bots.

---

## Table of Contents

1. [What OTT Does](#what-ott-does)
2. [How the System Works](#how-the-system-works)
3. [Roles & Permissions](#roles--permissions)
4. [Admin Functions](#admin-functions)
5. [Seller Functions](#seller-functions)
6. [Buyer Flow](#buyer-flow)
7. [Tech Stack](#tech-stack)
8. [Local Setup](#local-setup)
9. [Demo Credentials](#demo-credentials)
10. [Environment Variables](#environment-variables)
11. [Payments & Fees](#payments--fees)
12. [Security](#security)
13. [Email Notifications](#email-notifications)

---

## What OTT Does

OTT is a three-party marketplace:

- **Buyers** browse products from verified stores and open order chats
- **Admin** coordinates every transaction between buyer and seller personally
- **Sellers** list products, receive buyers through admin, and get paid in cryptocurrency

All order payments and seller payouts are handled exclusively in **Bitcoin (BTC)**. The admin manually shares their BTC wallet address with the buyer in chat — there are no payment links or redirects. Seller store subscriptions and verification badges are paid separately via Flutterwave.

---

## How the System Works

### Order Flow

```
Buyer views product → clicks "Order"
        ↓
Private chat opens with OTT Admin
        ↓
Admin contacts Seller's store in a separate thread
        ↓
Admin confirms: product available, price, delivery terms
        ↓
Admin sends buyer the crypto wallet address
        ↓
Buyer sends payment → Admin confirms receipt
        ↓
Seller ships / delivers the product
        ↓
Both parties confirm delivery
        ↓
Admin releases payout to seller (minus platform fee)
```

### Payment Currency

All order payments use **Bitcoin (BTC) only**. The flow is:

1. Buyer is ready to pay → admin shares their BTC wallet address directly in the chat thread
2. Buyer sends BTC to that address
3. Admin confirms receipt and marks the order as payment received
4. After delivery, admin sends the seller's BTC payout to the seller's saved BTC address (minus the 10% platform fee)

Sellers save their BTC payout address in their dashboard settings. There is no multi-currency selection — BTC is the only payment method for orders.

---

## Roles & Permissions

| Feature | Buyer | Seller | Admin |
|---|---|---|---|
| Browse products & stores | ✓ | ✓ | ✓ |
| Open order chat | ✓ | — | — |
| Cancel an order | ✓ | — | — |
| List products | — | ✓ | — |
| Manage store | — | ✓ | — |
| Upgrade / pay for plan (Flutterwave) | — | ✓ | — |
| View seller dashboard | — | ✓ | — |
| Admin chat portal | — | — | ✓ |
| Suspend / activate users | — | — | ✓ |
| Set store currencies | — | — | ✓ |
| Grant verification badges | — | — | ✓ |
| View revenue reports | — | — | ✓ |

---

## Admin Functions

Access the admin panel at `/admin` after logging in as admin.

### Dashboard
- Live counts: buyers, sellers, pending subscriptions, active orders
- 6-month revenue chart and user growth chart
- Top stores by product count
- Recent active conversations

### Chat Portal (`/admin/chat`)
- See all open buyer inquiries in one list
- Chat directly with the buyer to coordinate the order
- Enter a USD amount — live BTC equivalent is calculated instantly using the current rate
- Send BTC payment details (amount + wallet address) to the buyer in one click
- Confirm BTC payment receipt manually — notifies the buyer automatically
- Update order status (open → in progress → awaiting payment → payment confirmed → completed / cancelled)

### BTC Rate Settings (`/admin/profile`)
- Live BTC/USD rate is pulled from CoinGecko and cached for 10 minutes
- Admin can set a custom override rate at any time
- Reset to live rate with one click

### Verification (`/admin/verification`)
- Grant the blue verified badge to a store manually
- Revoke verification if needed
- Manual log of all verification actions

### Users (`/admin/users`)
- Search by name, email, or username
- Filter by role (buyer/seller) and status (active/suspended)
- **Suspend a user** — requires a written reason; the user receives an email and is logged out immediately
- **Reactivate a user** — restores access, user receives reactivation email

### Currencies (`/admin/currencies`)
- **Set currencies for any store directly** — pick from the supported list, saves immediately
- Review pending currency change requests from sellers
- Approve (applies immediately to the store) or reject (with optional note)
- History of all reviewed requests

### Revenue (`/admin/revenue`)
- See total revenue, platform fee collected, seller payouts
- Mark individual seller payouts as paid

---

## Seller Functions

Access the seller dashboard at `/seller/dashboard`.

### Store Plans

The seller dashboard has a two-step upgrade flow — both steps are paid automatically via **Flutterwave inline checkout** (no manual confirmation required):

**Step 1 — Activate Your Store**

| Plan | Price |
|---|---|
| Monthly | $15 / month |
| Quarterly | $40 / 3 months |
| Annual | $140 / year |

Clicking "Activate" launches the Flutterwave inline payment modal. On success the server verifies the transaction and activates the store subscription immediately.

**Step 2 — Business Verification** *(requires Step 1 to be active)*

| Plan | Price |
|---|---|
| 1 Month | $10 / month |
| 3 Months | $25 / 3 months |
| 6 Months | $45 / 6 months |

Same Flutterwave inline flow — payment is verified server-side and the verified badge is applied automatically.

### Products
- Add products with name, price, description, images (multiple), stock status
- Edit or delete products anytime

### BTC Payout Address
- Set a BTC wallet address in the seller dashboard
- Admin sends your payout to this address after each completed order

### Dashboard Stats
- Total products, in-stock count
- Total orders, completed, pending
- Total earnings (after platform fee)
- 6-month orders chart

---

## Buyer Flow

1. Browse products at `/` or stores at `/stores`
2. Click a product → view detail page
3. Click **Order This Product** (must be logged in and email verified)
4. A chat opens with OTT Admin
5. Chat in real time — admin coordinates the order
6. Receive a crypto wallet address from admin
7. Send payment
8. Receive product / confirm delivery

### Order Cancellation

Buyers can cancel an order at any time before payment is confirmed. A dropdown panel in the chat header offers the following cancellation reasons:

- Changed my mind
- Found a better price elsewhere
- Ordered by mistake
- Taking too long
- Product no longer needed
- Other

Once cancelled, the buyer, seller, and admin are notified and the order is closed.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11 |
| UI | Blade, Tailwind CSS, Alpine.js (bundled via Livewire) |
| Reactive components | Livewire 3 |
| Real-time | Laravel Echo + Pusher (WebSockets) |
| Push notifications | Firebase Cloud Messaging (FCM) |
| Database | SQLite (dev) / MySQL or PostgreSQL (prod) |
| File storage | Laravel storage (public disk) |
| Email | SMTP (Mailtrap for dev, Gmail-compatible for prod) |
| Payments | Flutterwave (inline JS checkout + server-side verification) |
| BTC rate | CoinGecko live API (10-min cache, admin override available) |
| Asset bundling | Vite |
| Font | Inter (served locally via @fontsource) |

---

## Local Setup

### Requirements
- PHP 8.3+
- Composer
- Node.js 18+
- SQLite (default) or MySQL/PostgreSQL

### Steps

```bash
# 1. Clone the repository
git clone <repo-url>
cd justinex

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 5. Create the SQLite database
touch database/database.sqlite

# 6. Run migrations
php artisan migrate

# 7. Seed demo data (creates admin, seller, buyer accounts)
php artisan db:seed

# 8. Create storage symlink (for file uploads)
php artisan storage:link

# 9. Build frontend assets
npm run build
# or for development with hot reload:
npm run dev

# 10. Start the development server
php artisan serve
```

Open `http://localhost:8000` in your browser.

---

## Demo Credentials

| Role | Email | Password |
|---|---|---|
| Admin | `admin@ott.com` | `Admin@OTT2024!` |
| Seller | `seller@ott.com` | `Password@123` |
| Buyer | `buyer@ott.com` | `Password@123` |

The demo seller account has an active store ("Demo Store") with the verified badge. Use it to explore the seller dashboard, currency management, and product management.

All demo accounts have email verification pre-confirmed so they work immediately after seeding.

---

## Environment Variables

Key `.env` variables to configure:

```dotenv
APP_NAME="OTT"
APP_URL=http://localhost:8000

# Database (SQLite default)
DB_CONNECTION=sqlite

# Mail (Mailtrap for dev)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_FROM_ADDRESS="noreply@ott.com"
MAIL_FROM_NAME="OTT Marketplace"

# For production with Gmail:
# MAIL_HOST=smtp.gmail.com
# MAIL_PORT=587
# MAIL_ENCRYPTION=tls
# MAIL_USERNAME=your@gmail.com
# MAIL_PASSWORD=your_gmail_app_password

# Flutterwave (for seller subscription payments)
FLW_PUBLIC_KEY=your_flutterwave_public_key
FLW_SECRET_KEY=your_flutterwave_secret_key
FLW_ENCRYPTION_KEY=your_flutterwave_encryption_key
```

---

## Payments & Fees

### Seller Subscriptions (Flutterwave — automatic)

| Item | Price |
|---|---|
| Store activation — Monthly | $15 / month |
| Store activation — Quarterly | $40 / 3 months |
| Store activation — Annual | $140 / year |
| Verified badge — 1 month | $10 / month |
| Verified badge — 3 months | $25 / 3 months |
| Verified badge — 6 months | $45 / 6 months |

Subscription payments go through the Flutterwave inline checkout. The server verifies the transaction via the Flutterwave API before activating any plan — the client result is never trusted alone.

### Order Payouts (manual, BTC only)

| Item | Amount |
|---|---|
| Platform fee per sale | 10% of transaction value |
| Seller payout | 90% of transaction value |

Buyers send BTC to the admin's wallet address (shared manually in chat). After delivery is confirmed, admin sends the seller's 90% share to the seller's saved BTC payout address.

---

## Security

### Authentication & Access
- Email verification is required before buyers and sellers can access any transactional routes (order chat, store management, products, subscriptions)
- Admin routes are protected by a separate `AdminMiddleware` — role check independent of the `verified` middleware

### Password Policy
All accounts must use a password that meets:
- Minimum 8 characters
- Mixed case (upper + lower)
- At least one number
- At least one symbol
- Not found in known data breaches (HaveIBeenPwned check via `uncompromised()`)

### Rate Limiting

| Endpoint | Limit |
|---|---|
| `POST /register` | 5 per hour per IP |
| `POST /chat/{conversation}/send` | 30 per minute per user |
| `POST /chat/{conversation}/cancel` | 5 per minute per user |
| `POST /flutterwave/verify-*` | 10 per minute per user |
| `POST /contact` | 3 per hour per IP |
| `POST /fcm-token` | 20 per minute per user |

### Payment Verification
Flutterwave payments are always re-verified server-side using the transaction ID against the Flutterwave API. The inline checkout result passed from the browser is treated as untrusted input.

### Webhook Security
The Flutterwave webhook route is excluded from CSRF protection and instead verified by the Flutterwave secret hash header.

---

## Email Notifications

OTT sends automated emails for the following events:

| Event | Recipients |
|---|---|
| New order opened | All admins |
| New chat message | The other party in the conversation |
| Seller linked to order | The seller |
| Payment confirmed | The buyer |
| Order cancelled | Admins + linked seller |
| Subscription activated | The seller |
| Account suspended | The user |
| Account reactivated | The user |

All emails are sent via the configured SMTP server. Failed sends are logged to `storage/logs/laravel.log`.

---

## Changelog

### April 2026
- Fixed Alpine.js initialisation conflict — Alpine is now exclusively managed by Livewire's bundle; removed standalone `alpinejs` import from `app.js`
- Fixed notification bell: "Mark all as read" and individual dismiss now update visually immediately without closing the dropdown
- Fixed admin chat portal: payment Send button now reliably passes the USD amount directly to the server
- Fixed buyer and admin chat message send — text is passed as a direct method argument, eliminating property-sync race conditions
- Fixed registration page: `@livewireScripts` was missing from the guest layout, breaking Alpine on `/register`, `/login`, `/forgot-password`, and `/reset-password`
- Restyled forgot-password and reset-password pages to match the app design system
- Locked Terms of Service and Privacy Policy "last updated" date to April 1, 2026
