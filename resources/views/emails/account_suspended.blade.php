@php $emailTitle = 'Account Suspended'; @endphp
@include('emails._layout_open', ['title' => $emailTitle])

  <span class="badge" style="background:#fee2e2;color:#991b1b;">Account Suspended</span>
  <h1>Your OTT account has been suspended</h1>
  <p>Hi {{ $userName }}, your account has been suspended by an administrator and you are temporarily unable to access OTT.</p>

  <div class="info-box">
    <div class="info-row"><span class="label">Reason</span><span class="value">{{ $reason }}</span></div>
    <div class="info-row"><span class="label">Date</span><span class="value">{{ now()->format('F j, Y') }}</span></div>
  </div>

  <p style="font-size:13px;color:#6b7280;">If you believe this is a mistake, please contact our support team by replying to this email or visiting our contact page.</p>

@include('emails._layout_close')
