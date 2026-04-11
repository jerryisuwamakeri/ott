@php $emailTitle = 'Account Reactivated'; @endphp
@include('emails._layout_open', ['title' => $emailTitle])

  <span class="badge" style="background:#d1fae5;color:#065f46;">Account Reactivated</span>
  <h1>Your account is back!</h1>
  <p>Hi {{ $userName }}, great news — your OTT account has been reactivated. You can now log in and continue using the marketplace.</p>

  <a href="{{ $dashboardUrl }}" class="btn">Go to Dashboard &rarr;</a>

  <p style="font-size:12px;color:#9ca3af;">If you have any questions, feel free to contact our support team.</p>

@include('emails._layout_close')
