@php $emailTitle = 'New Order Request'; @endphp
@include('emails._layout_open', ['title' => $emailTitle])

  <span class="badge">New Order</span>
  <h1>You have a new order request</h1>
  <p>A buyer has placed an order through OTT and it's waiting for your attention in the chat portal.</p>

  <div class="info-box">
    <div class="info-row"><span class="label">Buyer</span><span class="value">{{ $buyerName }}</span></div>
    <div class="info-row"><span class="label">Product</span><span class="value">{{ $productName }}</span></div>
    @if($price)<div class="info-row"><span class="label">Price</span><span class="value">${{ number_format($price, 2) }}</span></div>@endif
    <div class="info-row"><span class="label">Time</span><span class="value">{{ now()->format('M d, Y · g:i A') }}</span></div>
  </div>

  <a href="{{ $portalUrl }}" class="btn">Open Chat Portal &rarr;</a>

  <p style="font-size:12px;color:#9ca3af;">Respond promptly &mdash; buyers expect quick coordination from OTT admin.</p>

@include('emails._layout_close')
