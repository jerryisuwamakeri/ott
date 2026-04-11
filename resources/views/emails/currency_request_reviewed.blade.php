@php $emailTitle = 'Currency Request ' . ucfirst($decision); @endphp
@include('emails._layout_open', ['title' => $emailTitle])

  @if($decision === 'approved')
    <span class="badge" style="background:#d1fae5;color:#065f46;">Approved</span>
    <h1>Your currency request was approved!</h1>
    <p>Great news, {{ $sellerName }}! Admin has approved your currency change request for <strong>{{ $storeName }}</strong>. Your store will now accept the currencies listed below.</p>
  @else
    <span class="badge" style="background:#fee2e2;color:#991b1b;">Rejected</span>
    <h1>Your currency request was not approved</h1>
    <p>Hi {{ $sellerName }}, your currency change request for <strong>{{ $storeName }}</strong> has been reviewed and was not approved at this time.</p>
  @endif

  <div class="info-box">
    <div class="info-row"><span class="label">Store</span><span class="value">{{ $storeName }}</span></div>
    <div class="info-row"><span class="label">Currencies</span><span class="value">{{ implode(', ', $requestedCurrencies) }}</span></div>
    <div class="info-row"><span class="label">Decision</span><span class="value">{{ ucfirst($decision) }}</span></div>
    @if($adminNote)
    <div class="info-row"><span class="label">Admin Note</span><span class="value">{{ $adminNote }}</span></div>
    @endif
  </div>

  <a href="{{ $dashboardUrl }}" class="btn">Go to Dashboard &rarr;</a>

  @if($decision === 'rejected')
    <p style="font-size:12px;color:#9ca3af;">You can submit a new request from your seller dashboard. Contact support if you have questions.</p>
  @endif

@include('emails._layout_close')
