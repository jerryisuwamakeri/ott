@php $emailTitle = 'Currency Change Request'; @endphp
@include('emails._layout_open', ['title' => $emailTitle])

  <span class="badge">Action Required</span>
  <h1>Currency change request from {{ $storeName }}</h1>
  <p>A seller has submitted a request to change their accepted payment currencies. Please review and approve or reject below.</p>

  <div class="info-box">
    <div class="info-row"><span class="label">Store</span><span class="value">{{ $storeName }}</span></div>
    <div class="info-row"><span class="label">Current</span><span class="value">{{ implode(', ', $currentCurrencies) }}</span></div>
    <div class="info-row"><span class="label">Requesting</span><span class="value">{{ implode(', ', $requestedCurrencies) }}</span></div>
    <div class="info-row"><span class="label">Submitted</span><span class="value">{{ now()->format('M d, Y · g:i A') }}</span></div>
  </div>

  <a href="{{ $adminUrl }}" class="btn">Review Request &rarr;</a>

  <p style="font-size:12px;color:#9ca3af;">Log in to the OTT Admin panel to approve or reject this request.</p>

@include('emails._layout_close')
