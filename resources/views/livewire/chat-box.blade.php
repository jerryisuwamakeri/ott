<div class="flex flex-col h-full" wire:poll.2s="$refresh">

    {{-- Messages --}}
    <div class="flex-1 overflow-y-auto p-4 space-y-3" id="chat-messages">
        @forelse($messages as $message)
            @php $mine = $message->sender_id === auth()->id(); @endphp
            <div class="flex items-end gap-2 {{ $mine ? 'flex-row-reverse' : '' }}">
                <img src="{{ $message->sender->avatar_url ?? '' }}"
                     class="w-7 h-7 rounded-full object-cover flex-shrink-0 border border-gray-100"
                     alt="{{ $message->sender->name ?? '' }}">
                <div class="max-w-[75%]">
                    @if(!$mine)
                        <p class="text-xs text-gray-400 mb-1 ml-1">{{ $message->sender->name ?? 'Admin' }}</p>
                    @endif
                    <div class="{{ $mine ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-800' }} rounded-2xl {{ $mine ? 'rounded-br-sm' : 'rounded-bl-sm' }} px-4 py-2.5 text-sm leading-relaxed">
                        {{ $message->body }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">
                        {{ $message->created_at->format('g:i A') }}
                        @if($mine && $message->is_read)
                            · <span class="text-blue-400">Read</span>
                        @endif
                    </p>
                </div>
            </div>
        @empty
            <div class="flex items-center justify-center h-full text-sm text-gray-400">
                No messages yet. Say hello!
            </div>
        @endforelse
    </div>

    {{-- Input --}}
    @if(!in_array($this->conversation->status, ['completed', 'cancelled']))
        <div class="border-t border-gray-100 p-3" x-data="{ body: '' }">
            <div class="flex items-end gap-2">
                <textarea
                    x-model="body"
                    rows="1"
                    placeholder="Type a message…"
                    class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    style="max-height: 120px;"
                    @keydown.enter.prevent="if(!$event.shiftKey && body.trim()) { $wire.sendMessage(body); body = ''; }"
                ></textarea>
                <button type="button"
                    @click="if(body.trim()) { $wire.sendMessage(body); body = ''; }"
                    :disabled="!body.trim()"
                    class="w-10 h-10 bg-gray-900 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors disabled:opacity-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
            <p class="text-xs text-gray-400 mt-1.5 px-1">Enter to send · Shift+Enter for new line</p>
        </div>
    @else
        <div class="border-t border-gray-100 px-4 py-3 text-center text-xs text-gray-400">
            This conversation is {{ $this->conversation->status }}.
        </div>
    @endif

</div>

<script>
    // ── Audio beep on new incoming message ──────────────────────────────────
    (function () {
        let lastCount = null;

        function beep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                gain.gain.setValueAtTime(0.18, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.25);
                osc.start(ctx.currentTime);
                osc.stop(ctx.currentTime + 0.25);
            } catch (_) {}
        }

        function checkNewMessages() {
            const msgs = document.querySelectorAll('#chat-messages > div');
            const count = msgs.length;
            if (lastCount !== null && count > lastCount) {
                // Only beep for incoming (not own) messages
                const last = msgs[msgs.length - 1];
                if (last && !last.classList.contains('flex-row-reverse')) {
                    beep();
                    // Browser notification if tab is hidden
                    if (document.hidden && Notification.permission === 'granted') {
                        new Notification('New message', { body: 'You have a new message.', icon: '/favicon.ico' });
                    }
                }
            }
            lastCount = count;
        }

        // Request notification permission once (silent — no alert)
        if (typeof Notification !== 'undefined' && Notification.permission === 'default') {
            Notification.requestPermission();
        }

        document.addEventListener('livewire:update', () => {
            scrollToBottom();
            checkNewMessages();
        });
    })();

    // ── Auto-scroll to bottom on load and after new messages ────────────────
    document.addEventListener('livewire:navigated', scrollToBottom);

    function scrollToBottom() {
        const el = document.getElementById('chat-messages');
        if (el) el.scrollTop = el.scrollHeight;
    }

    scrollToBottom();
</script>
