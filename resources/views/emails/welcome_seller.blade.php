@include('emails._layout_open', ['title' => 'Welcome to OTT — Activate Your Store'])
  <span class="badge">Store Created</span>
  <h1>Your store is ready — one step left</h1>
  <p>
    Hi <strong>{{ $name }}</strong>, your OTT seller account and store <strong>{{ $storeName }}</strong> have been created successfully.
  </p>
  <p>
    To go live and start receiving orders, subscribe to the Store Activation plan for <strong>$2.50/month</strong>.
    Pay via Flutterwave — card, bank transfer, or mobile money accepted.
  </p>
  <div class="info-box">
    <div class="info-row"><span class="label">Store</span><span class="value">{{ $storeName }}</span></div>
    <div class="info-row"><span class="label">Status</span><span class="value">⏳ Inactive — payment pending</span></div>
    <div class="info-row"><span class="label">Activation fee</span><span class="value">$2.50 / month</span></div>
    <div class="info-row"><span class="label">Platform fee</span><span class="value">3% on completed orders</span></div>
  </div>
  <a href="{{ $subscribeUrl }}" class="btn">Activate My Store — $2.50 &rarr;</a>
  <p>
    After paying, upload your payment screenshot in the dashboard and our team will activate your store within 24 hours.
  </p>
  <p style="font-size:12px; color:#9ca3af;">
    Questions? Reply to this email or visit our <a href="{{ url('/contact') }}" style="color:#f97316;">contact page</a>.
  </p>
@include('emails._layout_close')
