@include('emails._layout_open', ['title' => 'Subscription Active — OTT'])
  <span class="badge">Subscription Active</span>
  <h1>Your {{ $type }} subscription is now active</h1>
  <p>Your Bitcoin payment has been confirmed and your <strong>{{ $storeName }}</strong> subscription is now live.</p>
  <div class="info-box">
    <div class="info-row"><span class="label">Store</span><span class="value">{{ $storeName }}</span></div>
    <div class="info-row"><span class="label">Plan</span><span class="value">{{ ucfirst($type) }} — ${{ number_format($amount, 2) }}/month</span></div>
    <div class="info-row"><span class="label">Expires</span><span class="value">{{ $expiresAt }}</span></div>
  </div>
  <a href="{{ $dashboardUrl }}" class="btn">Go to Seller Dashboard &rarr;</a>
  @if($type === 'store')
  <p>Your store is now active on the OTT marketplace. Add products to start receiving orders!</p>
  @else
  <p>Your verified badge is now displayed on your store, signalling trust to all buyers.</p>
  @endif
@include('emails._layout_close')
