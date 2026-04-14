@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    {{-- Back nav --}}
    <a href="{{ route('chat.my-chats') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-4 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to my orders
    </a>

    {{-- Header --}}
    @php
        $statusBadge = match($conversation->status) {
            'open','awaiting_seller','in_progress' => ['bg-green-100 text-green-700', 'In progress'],
            'awaiting_payment'  => ['bg-orange-100 text-orange-700', 'Payment required'],
            'payment_confirmed' => ['bg-blue-100 text-blue-700', 'Payment confirmed'],
            'completed'         => ['bg-gray-100 text-gray-600', 'Completed'],
            'cancelled'         => ['bg-red-100 text-red-600', 'Cancelled'],
            default             => ['bg-gray-100 text-gray-600', ucfirst(str_replace('_',' ',$conversation->status))],
        };
        $canCancel = !in_array($conversation->status, ['payment_confirmed', 'completed', 'cancelled']);
    @endphp
    <div class="bg-white rounded-2xl border mb-4 p-4 flex items-center gap-4">
        <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center text-white font-black text-lg">J</div>
        <div class="flex-1">
            <p class="font-bold text-gray-900">OTT Admin</p>
            <p class="text-xs text-gray-500">Your personal order assistant</p>
        </div>
        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $statusBadge[0] }}">
            {{ $statusBadge[1] }}
        </span>
        @if($canCancel)
            <div x-data="{ open: false, reason: '' }" class="relative">
                <button @click="open = !open"
                        class="text-xs text-red-400 hover:text-red-600 font-medium px-2.5 py-1.5 rounded-lg hover:bg-red-50 transition-colors flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Cancel order
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.away="open = false"
                     style="display:none"
                     class="absolute right-0 top-full mt-2 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 p-4 z-50">

                    <p class="text-sm font-bold text-gray-900 mb-1">Cancel this order?</p>
                    <p class="text-xs text-gray-500 mb-3">Please tell us why — this helps us improve.</p>

                    <p class="text-xs font-semibold text-gray-600 mb-2">Reason</p>
                    <div class="space-y-1.5 mb-4">
                        @foreach([
                            'Changed my mind',
                            'Found a better price elsewhere',
                            'Ordered by mistake',
                            'Taking too long to process',
                            'Product no longer needed',
                            'Other',
                        ] as $r)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="cancel_reason_{{ $conversation->id }}"
                                       value="{{ $r }}"
                                       x-model="reason"
                                       class="accent-red-500 flex-shrink-0">
                                <span class="text-sm text-gray-700 group-hover:text-gray-900">{{ $r }}</span>
                            </label>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('chat.cancel', $conversation) }}" x-ref="cancelForm">
                        @csrf
                        <input type="hidden" name="reason" :value="reason">
                        <div class="flex gap-2">
                            <button type="button" @click="open = false"
                                    class="flex-1 text-xs font-semibold text-gray-500 hover:text-gray-800 border border-gray-200 rounded-xl py-2 transition-colors">
                                Keep order
                            </button>
                            <button type="button"
                                    @click="if(reason) $refs.cancelForm.submit(); else alert('Please select a reason.')"
                                    class="flex-1 text-xs font-bold bg-red-500 hover:bg-red-600 text-white rounded-xl py-2 transition-colors">
                                Confirm cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    {{-- Product Card --}}
    @if($conversation->product)
        <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 mb-4 flex items-center gap-3">
            <img src="{{ $conversation->product->first_image }}" class="w-14 h-14 rounded-lg object-cover" alt="">
            <div class="flex-1">
                <p class="font-semibold text-sm text-gray-900">{{ $conversation->product->name }}</p>
                <p class="text-orange-500 font-bold text-sm">${{ number_format($conversation->product->price, 2) }} USD</p>
            </div>
            @if($conversation->store)
                <div class="text-right">
                    <p class="text-xs font-semibold text-gray-700">{{ $conversation->store->name }}</p>
                    @if($conversation->store->is_verified)
                        <span class="text-xs text-blue-600 font-bold">✓ Verified</span>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- ══ PAYMENT SECTION (shown when admin requests payment) ══ --}}
    @if($conversation->status === 'awaiting_payment' && $conversation->payment_amount)
        <div class="bg-orange-50 border-2 border-orange-200 rounded-2xl p-5 mb-4" id="payment-section">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900 text-sm">Payment Required</p>
                    <p class="text-xs text-gray-600 mt-0.5">Your order is confirmed. Complete payment to proceed.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 mb-4 border border-orange-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Amount due</p>
                        <p class="text-3xl font-extrabold text-gray-900">${{ number_format($conversation->payment_amount, 2) }} <span class="text-base font-normal text-gray-400">USD</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mb-0.5">Order ref</p>
                        <p class="text-xs font-mono text-gray-700">#{{ $conversation->reference_code }}</p>
                    </div>
                </div>
            </div>

            <button onclick="flwPayOrder()"
                    id="pay-btn"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-xl transition-colors text-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Pay ${{ number_format($conversation->payment_amount, 2) }} USD — Secure Checkout
            </button>
            <p class="text-xs text-gray-400 text-center mt-2">Card, bank transfer, mobile money · Powered by Flutterwave</p>
            <div id="pay-msg" class="hidden text-sm font-semibold text-center py-2 mt-2"></div>
        </div>
    @endif

    @if($conversation->status === 'payment_confirmed')
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm">✓</div>
            <div>
                <p class="text-sm font-bold text-green-800">Payment confirmed!</p>
                <p class="text-xs text-green-700 mt-0.5">The seller is processing your order. You'll be notified when it's delivered.</p>
            </div>
        </div>
    @endif

    {{-- Chat Box --}}
    <div class="bg-white rounded-2xl border overflow-hidden" style="height: 460px;">
        <livewire:chat-box :conversation="$conversation" />
    </div>

</div>

@if($conversation->status === 'awaiting_payment' && $conversation->payment_amount)
@push('scripts')
<script src="https://checkout.flutterwave.com/v3.js"></script>
<script>
function flwPayOrder() {
    const btn = document.getElementById('pay-btn');
    const msgEl = document.getElementById('pay-msg');

    FlutterwaveCheckout({
        public_key: "{{ config('justinex.flw_public_key') }}",
        tx_ref: "ORD-{{ $conversation->reference_code }}-" + Date.now(),
        amount: {{ $conversation->payment_amount }},
        currency: "USD",
        payment_options: "card,banktransfer,ussd",
        customer: {
            email: "{{ auth()->user()->email }}",
            name: "{{ auth()->user()->name }}",
        },
        customizations: {
            title: "Order Payment",
            description: "Order #{{ $conversation->reference_code }} — {{ $conversation->product?->name ?? 'OTT Order' }}",
            logo: "/logo.jpeg",
        },
        callback: function(data) {
            if (data.status === 'successful') {
                if (btn) btn.disabled = true;
                if (msgEl) { msgEl.textContent = 'Verifying payment…'; msgEl.classList.remove('hidden'); msgEl.className = 'text-sm font-semibold text-center py-2 mt-2 text-blue-600'; }

                fetch('/flutterwave/verify-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        transaction_id: data.transaction_id,
                        tx_ref: data.tx_ref,
                        conv_ref: "{{ $conversation->reference_code }}"
                    })
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        if (msgEl) { msgEl.textContent = '✅ Payment confirmed! Refreshing…'; msgEl.className = 'text-sm font-semibold text-center py-2 mt-2 text-green-600'; }
                        setTimeout(() => window.location.reload(), 2000);
                    } else {
                        if (msgEl) { msgEl.textContent = '⚠️ ' + (result.message || 'Payment recorded. Contact support if not activated.'); msgEl.className = 'text-sm font-semibold text-center py-2 mt-2 text-orange-600'; }
                        if (btn) btn.disabled = false;
                    }
                })
                .catch(() => {
                    if (msgEl) { msgEl.textContent = '⚠️ Network error. Your payment may have gone through — contact support with ref: ' + data.tx_ref; msgEl.className = 'text-sm text-center py-2 mt-2 text-red-500'; }
                    if (btn) btn.disabled = false;
                });
            }
        },
        onclose: function() {}
    });
}
</script>
@endpush
@endif

@endsection
