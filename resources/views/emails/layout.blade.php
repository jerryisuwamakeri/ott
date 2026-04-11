<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $subject ?? 'OTT Notification' }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: #f9fafb; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #111827; }
  .wrapper { max-width: 560px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e5e7eb; }
  .header { background: #111827; padding: 28px 32px; text-align: center; }
  .header img { height: 40px; width: auto; }
  .body { padding: 32px; }
  .body h1 { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 8px; }
  .body p { font-size: 14px; color: #6b7280; line-height: 1.7; margin-bottom: 14px; }
  .body p strong { color: #111827; }
  .btn { display: inline-block; background: #f97316; color: #ffffff !important; text-decoration: none; font-weight: 600; font-size: 14px; padding: 12px 28px; border-radius: 10px; margin: 6px 0 16px; }
  .info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 20px; margin: 16px 0; }
  .info-box p { margin: 0; color: #374151; }
  .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f3f4f6; font-size: 13px; }
  .info-row:last-child { border-bottom: none; }
  .info-row .label { color: #9ca3af; }
  .info-row .value { font-weight: 600; color: #111827; }
  .footer { background: #f9fafb; border-top: 1px solid #e5e7eb; padding: 20px 32px; text-align: center; }
  .footer p { font-size: 12px; color: #9ca3af; line-height: 1.6; }
  .footer a { color: #f97316; text-decoration: none; }
  .badge { display: inline-block; background: #fff7ed; color: #f97316; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px; border: 1px solid #fed7aa; margin-bottom: 16px; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <img src="{{ url('/logo.jpeg') }}" alt="OTT">
  </div>
  <div class="body">
    {{ $slot }}
  </div>
  <div class="footer">
    <p>
      This email was sent by <strong>OTT — Order Through Trenz</strong><br>
      <a href="{{ url('/') }}">Visit marketplace</a> &middot;
      <a href="{{ url('/contact') }}">Contact support</a>
    </p>
    <p style="margin-top:8px;">© {{ date('Y') }} Order Through Trenz. All rights reserved.</p>
  </div>
</div>
</body>
</html>
