<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>OTT Receipt — {{ $conversation->reference_code }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 13px; color: #111827; background: #f9fafb; min-height: 100vh; display: flex; align-items: flex-start; justify-content: center; padding: 40px 20px; }
    .receipt { background: #fff; width: 100%; max-width: 560px; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
    .top-bar { background: #111827; padding: 24px 32px; display: flex; align-items: center; justify-content: space-between; }
    .top-logo { display: flex; align-items: center; gap: 10px; }
    .top-logo img { height: 36px; width: auto; border-radius: 8px; }
    .top-brand { color: #fff; font-size: 18px; font-weight: 900; letter-spacing: -0.5px; }
    .top-brand small { display: block; color: #6b7280; font-size: 11px; font-weight: 400; margin-top: 1px; }
    .receipt-label { text-align: right; }
    .receipt-label span { display: block; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: #6b7280; }
    .receipt-label strong { display: block; color: #f97316; font-size: 15px; font-weight: 800; margin-top: 2px; font-family: monospace; }
    .status-bar { background: #f0fdf4; border-bottom: 1px solid #d1fae5; padding: 10px 32px; display: flex; align-items: center; gap: 8px; }
    .status-bar .dot { width: 8px; height: 8px; background: #22c55e; border-radius: 50%; }
    .status-bar p { font-size: 12px; font-weight: 600; color: #15803d; }
    .status-bar time { margin-left: auto; font-size: 11px; color: #6b7280; }
    .body { padding: 28px 32px; }
    .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #9ca3af; margin-bottom: 12px; }
    .card { background: #f9fafb; border-radius: 12px; padding: 16px; margin-bottom: 20px; }
    .row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid #f3f4f6; }
    .row:last-child { border-bottom: none; }
    .row .label { color: #6b7280; font-size: 12px; }
    .row .value { font-weight: 600; color: #111827; font-size: 12px; text-align: right; }
    .row .value.btc { font-family: monospace; color: #f97316; }
    .row .value.green { color: #16a34a; }
    .row .value.red { color: #dc2626; }
    .product-card { display: flex; gap: 14px; align-items: center; background: #f9fafb; border-radius: 12px; padding: 14px; margin-bottom: 20px; }
    .product-card img { width: 56px; height: 56px; border-radius: 10px; object-fit: cover; border: 1px solid #e5e7eb; flex-shrink: 0; }
    .product-card .info { flex: 1; min-width: 0; }
    .product-card .info .name { font-weight: 700; font-size: 13px; color: #111827; line-height: 1.3; }
    .product-card .info .store { font-size: 11px; color: #6b7280; margin-top: 3px; }
    .product-card .price { font-size: 16px; font-weight: 800; color: #111827; flex-shrink: 0; }
    .totals { border: 1.5px solid #e5e7eb; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
    .totals .row { padding: 10px 16px; }
    .totals .row:not(:last-child) { border-bottom: 1px solid #f3f4f6; }
    .totals .grand { background: #111827; }
    .totals .grand .label { color: #9ca3af; font-weight: 600; }
    .totals .grand .value { color: #fff; font-size: 15px; }
    .totals .grand .value.btc { color: #f97316; }
    .footer { background: #f9fafb; border-top: 1px solid #f3f4f6; padding: 20px 32px; display: flex; justify-content: space-between; align-items: center; }
    .footer p { font-size: 11px; color: #9ca3af; }
    .footer a { font-size: 11px; color: #f97316; text-decoration: none; font-weight: 600; }
    .no-print { position: fixed; bottom: 24px; right: 24px; display: flex; gap: 8px; flex-direction: column; z-index: 99; }
    .btn { padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; display: inline-block; text-align: center; text-decoration: none; }
    .btn-print { background: #111827; color: #fff; }
    .btn-back { background: #f3f4f6; color: #374151; }
    @media print {
        body { background: #fff; padding: 0; }
        .receipt { box-shadow: none; border-radius: 0; max-width: 100%; }
        .no-print { display: none !important; }
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
    @media (max-width: 600px) {
        body { padding: 0; }
        .receipt { border-radius: 0; }
        .top-bar, .body, .footer, .status-bar { padding-left: 20px; padding-right: 20px; }
        .no-print { bottom: 12px; right: 12px; }
    }
</style>
</head>
<body>

<div class="no-print">
    <a href="javascript:history.back()" class="btn btn-back">← Back</a>
    <button class="btn btn-print" onclick="window.print()">Print / Save PDF</button>
</div>

<div class="receipt">

    {{-- Header --}}
    <div class="top-bar">
        <div class="top-logo">
            <img src="/logo.jpeg" alt="OTT">
            <div class="top-brand">
                OTT
                <small>Order Through Trenz</small>
            </div>
        </div>
        <div class="receipt-label">
            <span>Receipt</span>
            <strong>#{{ strtoupper($conversation->reference_code) }}</strong>
        </div>
    </div>

    {{-- Status --}}
    <div class="status-bar">
        <div class="dot"></div>
        <p>Payment Confirmed</p>
        <time>{{ $conversation->updated_at->format('d M Y, g:i A') }}</time>
    </div>

    <div class="body">

        {{-- Parties --}}
        <p class="section-title">Transaction Parties</p>
        <div class="card">
            <div class="row">
                <span class="label">Buyer</span>
                <span class="value">{{ $conversation->buyer?->name ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Buyer email</span>
                <span class="value">{{ $conversation->buyer?->email ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Store</span>
                <span class="value">{{ $conversation->store?->name ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Reference</span>
                <span class="value" style="font-family:monospace;color:#f97316">{{ strtoupper($conversation->reference_code) }}</span>
            </div>
        </div>

        {{-- Product --}}
        @if($conversation->product)
            <p class="section-title">Product</p>
            <div class="product-card">
                <img src="{{ $conversation->product->first_image }}" alt="{{ $conversation->product->name }}">
                <div class="info">
                    <p class="name">{{ $conversation->product->name }}</p>
                    <p class="store">{{ $conversation->store?->name }}</p>
                </div>
                <p class="price">${{ number_format($amountUsd, 2) }}</p>
            </div>
        @endif

        {{-- Payment breakdown --}}
        <p class="section-title">Payment Breakdown</p>
        <div class="totals">
            <div class="row">
                <span class="label">Product price</span>
                <span class="value">${{ number_format($amountUsd, 2) }}</span>
            </div>
            <div class="row">
                <span class="label">Platform fee ({{ $platformFeePercent }}%)</span>
                <span class="value red">−${{ number_format($platformFeeUsd, 2) }}</span>
            </div>
            <div class="row">
                <span class="label">Seller receives</span>
                <span class="value green">${{ number_format($sellerPayoutUsd, 2) }}</span>
            </div>
            @if($conversation->payment_amount)
                <div class="row grand">
                    <span class="label">BTC paid</span>
                    <span class="value btc">{{ number_format($conversation->payment_amount, 8) }} ₿</span>
                </div>
            @endif
        </div>

        {{-- Order status --}}
        <p class="section-title">Order Status</p>
        <div class="card">
            <div class="row">
                <span class="label">Status</span>
                <span class="value" style="text-transform:capitalize">{{ str_replace('_',' ',$conversation->status) }}</span>
            </div>
            <div class="row">
                <span class="label">Payment method</span>
                <span class="value">Bitcoin (BTC)</span>
            </div>
            <div class="row">
                <span class="label">Order date</span>
                <span class="value">{{ $conversation->created_at->format('d M Y') }}</span>
            </div>
            <div class="row">
                <span class="label">Receipt generated</span>
                <span class="value">{{ now()->format('d M Y, g:i A') }}</span>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Thank you for using OTT. Keep this receipt for your records.</p>
        <a href="{{ url('/') }}">ott.com</a>
    </div>

</div>

</body>
</html>
