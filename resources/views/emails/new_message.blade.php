@include('emails._layout_open', ['title' => 'New Message on OTT'])
  <span class="badge">New Message</span>
  <h1>You have a new message</h1>
  <p>{{ $senderName }} sent you a message on OTT.</p>
  <div class="info-box">
    <div class="info-row"><span class="label">From</span><span class="value">{{ $senderName }}</span></div>
    <div class="info-row" style="display:block;padding:10px 0;"><span class="label">Message</span><p style="margin-top:6px;font-style:italic;color:#374151;">"{{ Str::limit($messageBody, 200) }}"</p></div>
  </div>
  <a href="{{ $chatUrl }}" class="btn">View Conversation &rarr;</a>
  <p style="font-size:12px;color:#9ca3af;">Reply through the OTT platform. Do not reply to this email.</p>
@include('emails._layout_close')
