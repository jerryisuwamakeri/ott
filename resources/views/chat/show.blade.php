@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    {{-- Back nav --}}
    @if($conversation->type === 'seller_admin')
        <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to dashboard
        </a>
    @else
        <a href="{{ route('chat.my-chats') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to my orders
        </a>
    @endif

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
        $canCancel = $conversation->type === 'buyer_admin'
            && !in_array($conversation->status, ['payment_confirmed', 'completed', 'cancelled']);
    @endphp
    <div class="bg-white rounded-2xl border mb-4 p-4 flex items-center gap-3 flex-wrap sm:flex-nowrap">
        <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center text-white font-black text-lg flex-shrink-0">J</div>
        <div class="flex-1 min-w-0">
            <p class="font-bold text-gray-900">OTT Admin</p>
            <p class="text-xs text-gray-500">{{ $conversation->type === 'seller_admin' ? 'Seller support' : 'Your personal order assistant' }}</p>
        </div>
        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $statusBadge[0] }}">
            {{ $statusBadge[1] }}
        </span>
        @if(in_array($conversation->status, ['payment_confirmed','completed','shipped','delivered']))
            <a href="{{ route('receipt.show', $conversation) }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Receipt
            </a>
        @endif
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
                     class="absolute right-0 top-full mt-2 w-72 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-gray-100 p-4 z-50">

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

    {{-- Product Card (buyer orders only) --}}
    @if($conversation->product && $conversation->type === 'buyer_admin')
        <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 mb-4 flex items-center gap-3">
            <img src="{{ $conversation->product->first_image }}" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" alt="">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-sm text-gray-900 truncate">{{ $conversation->product->name }}</p>
                <p class="text-orange-500 font-bold text-sm">${{ number_format($conversation->product->price, 2) }} USD</p>
            </div>
            @if($conversation->store)
                <div class="text-right flex-shrink-0">
                    <p class="text-xs font-semibold text-gray-700">{{ $conversation->store->name }}</p>
                    @if($conversation->store->is_verified)
                        <span class="text-xs text-blue-600 font-bold">✓ Verified</span>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- ══ PAYMENT SECTION ══ --}}
    @if($conversation->status === 'awaiting_payment' && $conversation->payment_amount)
        @php
            $adminBtcWallet = \App\Models\User::where('role', 'admin')->value('wallet_btc');
            $btcRate = app(\App\Services\BtcRateService::class)->getEffectiveRate();
            $usdEquiv = $btcRate ? number_format($conversation->payment_amount * $btcRate, 2) : null;
        @endphp
        <div class="bg-amber-50 border-2 border-amber-200 rounded-2xl p-4 sm:p-5 mb-4">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#f7931a">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.638 14.904c-1.602 6.43-8.113 10.34-14.542 8.736C2.67 22.05-1.244 15.525.362 9.105 1.962 2.67 8.475-1.243 14.9.358c6.43 1.605 10.342 8.115 8.738 14.546z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900 text-sm">Bitcoin Payment Required</p>
                    <p class="text-xs text-gray-600 mt-0.5">Send the exact BTC amount to the address below, then notify admin in chat.</p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 mb-3 border border-amber-100 space-y-4">
                {{-- Amount + ref: stacked on mobile, side by side on sm+ --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Amount due</p>
                        <p class="text-2xl font-extrabold text-gray-900 leading-none break-all">
                            {{ $conversation->payment_amount }}
                            <span class="text-base font-semibold text-amber-600">BTC</span>
                        </p>
                        @if($usdEquiv)
                            <p class="text-xs text-gray-400 mt-1">≈ ${{ $usdEquiv }} USD</p>
                        @endif
                    </div>
                    <div class="sm:text-right">
                        <p class="text-xs text-gray-500 mb-1">Order reference</p>
                        <p class="text-sm font-mono font-semibold text-gray-700 bg-gray-50 px-2 py-1 rounded-lg inline-block">#{{ $conversation->reference_code }}</p>
                    </div>
                </div>

                @if($adminBtcWallet)
                    <div>
                        <p class="text-xs text-gray-500 mb-1.5">Send BTC to this address</p>
                        <div class="flex items-start gap-2 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5" x-data>
                            <p class="font-mono text-xs text-gray-900 flex-1 break-all leading-relaxed">{{ $adminBtcWallet }}</p>
                            <button @click="navigator.clipboard.writeText('{{ $adminBtcWallet }}').then(() => { $el.textContent = '✓ Copied'; setTimeout(() => $el.textContent = 'Copy', 2000) })"
                                    class="text-xs text-orange-500 hover:text-orange-600 font-semibold flex-shrink-0 mt-0.5 transition-colors">
                                Copy
                            </button>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-amber-700 bg-amber-100 rounded-lg px-3 py-2">Admin will send you the BTC address in chat shortly.</p>
                @endif
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
                <p class="text-xs text-blue-700 font-semibold">After sending payment:</p>
                <p class="text-xs text-blue-600 mt-0.5">Reply in the chat below to notify admin. They will confirm receipt and update your order status.</p>
            </div>
        </div>
    @endif

    @if($conversation->status === 'payment_confirmed')
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-4 flex items-center gap-3">
            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm flex-shrink-0">✓</div>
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
@endsection
