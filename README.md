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

---

## What OTT Does

OTT is a three-party marketplace:

- **Buyers** browse products from verified stores and open order chats
- **Admin** coordinates every transaction between buyer and seller personally
- **Sellers** list products, receive buyers through admin, and get paid in cryptocurrency

There is no automated payment gateway. The admin holds funds (crypto) in escrow and releases them to the seller after delivery is confirmed.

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

### Currency Flow

Sellers request which cryptocurrencies they accept. Admin approves the request. When a payment is made, the buyer sends the agreed crypto to the admin wallet; the seller receives an equivalent payout in their preferred currency.

Supported: **BTC, USDT, ETH, LTC, BNB, XRP, SOL, DOGE**

---

## Roles & Permissions

| Feature | Buyer | Seller | Admin |
|---|---|---|---|
| Browse products & stores | ✓ | ✓ | ✓ |
| Open order chat | ✓ | — | — |
| List products | — | ✓ | — |
| Manage store | — | ✓ | — |
| Request currency change | — | ✓ | — |
| View seller dashboard | — | ✓ | — |
| Admin chat portal | — | — | ✓ |
| Approve subscriptions | — | — | ✓ |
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
- See all open buyer chats
- Link a seller to a buyer conversation
- Update order status (open → awaiting payment → payment received → in progress → completed / cancelled)
- Send messages to both buyer and seller

### Subscriptions (`/admin/subscriptions/pending`)
- Review seller subscription payment proofs
- Confirm or reject store subscriptions and verification subscriptions

### Verification (`/admin/verification`)
- Grant the blue verified badge to a store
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

### Store Setup
1. Register as a seller — a store record is created automatically
2. Subscribe to activate the store (`$15/month`)
3. Optionally apply for the verified badge (`$10/month extra`)

### Products
- Add products with name, price, description, images (multiple), stock status
- Edit or delete products anytime

### Payment Currencies
- View currently accepted currencies
- Submit a change request to add/remove currencies
- Admin reviews and approves — both parties notified by email

### Dashboard Stats
- Total products, in-stock count
- Total orders, completed, pending
- Total earnings (after platform fee)
- 6-month orders chart

---

## Buyer Flow

1. Browse products at `/` or stores at `/stores`
2. Click a product → view detail page
3. Click **Order This Product** (must be logged in)
4. A chat opens with OTT Admin
5. Chat in real time — admin coordinates the order
6. Receive a crypto wallet address from admin
7. Send payment
8. Receive product / confirm delivery

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11 |
| UI | Blade, Tailwind CSS, Alpine.js |
| Reactive components | Livewire 3 |
| Database | SQLite (dev) / MySQL or PostgreSQL (prod) |
| File storage | Laravel storage (public disk) |
| Email | SMTP (Mailtrap for dev, Gmail-compatible for prod) |
| Asset bundling | Vite |
| Font | Inter (served locally via @fontsource) |

---

## Local Setup

### Requirements
- PHP 8.2+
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
```

---

## Payments & Fees

OTT operates on a straightforward fee model:

| Item | Cost |
|---|---|
| Store subscription | $15 / month |
| Verified badge add-on | $10 / month |
| Platform fee per sale | 10% of transaction value |

Subscriptions are paid by sending crypto to the admin wallet. Admin manually confirms receipt and activates the subscription. Sellers keep **90%** of each completed sale; the platform retains 10%.

---

## Email Notifications

OTT sends automated emails for the following events:

| Event | Recipients |
|---|---|
| New order opened | All admins |
| New chat message | The other party in the conversation |
| Seller linked to order | The seller |
| Payment confirmed | The buyer |
| Subscription activated | The seller |
| Currency request submitted | All admins |
| Currency request approved/rejected | The seller |
| Account suspended | The user |
| Account reactivated | The user |

All emails are sent via the configured SMTP server. Failed sends are logged to `storage/logs/laravel.log`.
