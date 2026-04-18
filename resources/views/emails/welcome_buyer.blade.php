@include('emails._layout_open', ['title' => 'Welcome to OTT'])
  <span class="badge">Welcome</span>
  <h1>Welcome to OTT, {{ $name }}! 🎉</h1>
  <p>
    Your account is ready. OTT connects buyers and sellers globally — every order is handled personally by a real admin.
    No bots, no checkout forms. Just chat, confirm, and pay in Bitcoin.
  </p>
  <div class="info-box">
    <div class="info-row"><span class="label">Account</span><span class="value">{{ $email }}</span></div>
    <div class="info-row"><span class="label">Role</span><span class="value">Buyer</span></div>
    <div class="info-row"><span class="label">Platform fee</span><span class="value">3% on completed orders</span></div>
  </div>
  <a href="{{ $browseUrl }}" class="btn">Browse Stores &rarr;</a>
  <p style="font-size:12px; color:#9ca3af;">
    Questions? Reply to this email or visit our <a href="{{ url('/contact') }}" style="color:#f97316;">contact page</a>.
  </p>
@include('emails._layout_close')
