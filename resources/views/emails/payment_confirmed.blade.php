@include('emails._layout_open', ['title' => 'Payment Confirmed — OTT'])
  <span class="badge">Payment Confirmed</span>
  <h1>Your payment has been confirmed</h1>
  <p>Your Bitcoin payment for order <strong>#{{ $orderNumber }}</strong> has been received and confirmed by OTT admin.</p>
  <div class="info-box">
    <div class="info-row"><span class="label">Order #</span><span class="value">#{{ $orderNumber }}</span></div>
    <div class="info-row"><span class="label">Product</span><span class="value">{{ $productName }}</span></div>
    <div class="info-row"><span class="label">Amount</span><span class="value">${{ number_format($amount, 2) }}</span></div>
    <div class="info-row"><span class="label">Status</span><span class="value" style="color:#16a34a;">Payment Received</span></div>
  </div>
  <a href="{{ $chatUrl }}" class="btn">Track Your Order &rarr;</a>
  <p>Admin will keep you updated on delivery progress through your order chat.</p>
@include('emails._layout_close')
