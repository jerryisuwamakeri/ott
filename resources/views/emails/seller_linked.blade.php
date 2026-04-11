@include('emails._layout_open', ['title' => 'New Order Inquiry — OTT'])
  <span class="badge">Order Inquiry</span>
  <h1>Admin wants to discuss an order with you</h1>
  <p>The OTT admin has linked your store to a buyer order and opened a conversation. Please respond as soon as possible.</p>
  <div class="info-box">
    <div class="info-row"><span class="label">Store</span><span class="value">{{ $storeName }}</span></div>
    @if($productName)<div class="info-row"><span class="label">Product</span><span class="value">{{ $productName }}</span></div>@endif
    <div class="info-row"><span class="label">Time</span><span class="value">{{ now()->format('M d, Y · g:i A') }}</span></div>
  </div>
  <a href="{{ $chatUrl }}" class="btn">View Order Chat &rarr;</a>
  <p style="font-size:12px;color:#9ca3af;">Fast responses help close orders quickly.</p>
@include('emails._layout_close')
