<div class="flex h-full overflow-hidden" wire:poll.4s="$refresh">

    {{-- ══════════════════════════════════════════
         LEFT — Buyer inquiry list
    ══════════════════════════════════════════ --}}
    <div class="w-72 flex-shrink-0 bg-white border-r border-gray-100 flex flex-col">
        <div class="px-4 py-3 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Buyer Inquiries</p>
            <input wire:model.live.debounce.300ms="buyerSearch" type="text"
                   placeholder="Search buyer, product, store…"
                   class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-gray-900">
        </div>

        <div class="flex-1 overflow-y-auto">
            @forelse($buyerConversations as $conv)
                @php
                    $isActive    = $activeBuyerConvId === $conv->id;
                    $statusColor = match($conv->status) {
                        'open'              => 'bg-green-400',
                        'awaiting_seller'   => 'bg-amber-400',
                        'in_progress'       => 'bg-blue-400',
                        'awaiting_payment'  => 'bg-orange-400',
                        'payment_confirmed' => 'bg-purple-400',
                        'completed'         => 'bg-gray-300',
                        default             => 'bg-red-400',
                    };
                    $unread = $conv->messages()
                        ->where('sender_id', '!=', auth()->id())
                        ->where('is_read', false)->count();
                @endphp
                <button wire:click="selectConversation({{ $conv->id }})"
                        class="w-full text-left px-4 py-3.5 border-b border-gray-50 hover:bg-gray-50 transition-colors {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                    <div class="flex items-start gap-2.5">
                        <img src="{{ $conv->buyer?->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 mt-0.5" alt="">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $conv->buyer?->name ?? 'Unknown' }}</p>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    @if($unread > 0)
                                        <span class="w-4 h-4 bg-orange-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $unread }}</span>
                                    @endif
                                    <span class="w-2 h-2 rounded-full {{ $statusColor }}"></span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $conv->product?->name ?? 'No product' }}</p>
                            {{-- Store slug — clickable --}}
                            @if($conv->store)
                                <p class="text-xs text-orange-500 font-medium truncate">{{ $conv->store->name }}</p>
                            @endif
                            <p class="text-xs text-gray-300 mt-0.5">{{ $conv->last_message_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                </button>
            @empty
                <div class="px-4 py-8 text-center text-xs text-gray-400">No conversations yet</div>
            @endforelse
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         MIDDLE — Active buyer conversation
    ══════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col bg-gray-50 border-r border-gray-100 min-w-0">
        @if(!$activeBuyerConv)
            <div class="flex-1 flex flex-col items-center justify-center text-center px-8 gap-4">
                <div class="w-14 h-14 bg-white rounded-2xl border border-gray-200 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-500">Select a buyer inquiry</p>
                    <p class="text-xs text-gray-400 mt-1">Choose from the left to start managing</p>
                </div>
            </div>
        @else
            {{-- Header --}}
            <div class="bg-white border-b border-gray-100 px-4 py-3 flex items-center gap-3 flex-shrink-0">
                <img src="{{ $activeBuyerConv->buyer?->avatar_url }}" class="w-9 h-9 rounded-full object-cover" alt="">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900">{{ $activeBuyerConv->buyer?->name }}</p>
                    <div class="flex items-center gap-2 mt-0.5">
                        <p class="text-xs text-gray-500 truncate">{{ $activeBuyerConv->product?->name }}</p>
                        @if($activeBuyerConv->store)
                            <span class="text-gray-300">·</span>
                            <a href="{{ route('stores.show', $activeBuyerConv->store) }}" target="_blank"
                               class="text-xs text-orange-500 hover:text-orange-600 font-medium whitespace-nowrap">
                                {{ $activeBuyerConv->store->name }} ↗
                            </a>
                        @endif
                    </div>
                </div>
                <select wire:model="statusUpdate" wire:change="updateStatus"
                        class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-gray-900 bg-white">
                    <option value="open">Open</option>
                    <option value="awaiting_seller">Awaiting Seller</option>
                    <option value="in_progress">In Progress</option>
                    <option value="awaiting_payment">Awaiting Payment</option>
                    <option value="payment_confirmed">Payment Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            {{-- Product strip --}}
            @if($activeBuyerConv->product)
                <div class="bg-white border-b border-gray-100 px-4 py-2.5 flex items-center gap-3">
                    <img src="{{ $activeBuyerConv->product->first_image }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100" alt="">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-900">{{ $activeBuyerConv->product->name }}</p>
                        <p class="text-xs text-orange-500 font-bold">${{ number_format($activeBuyerConv->product->price, 2) }} USD</p>
                    </div>
                    @if($activeBuyerConv->store)
                        <a href="{{ route('stores.show', $activeBuyerConv->store) }}" target="_blank"
                           class="text-xs bg-gray-100 hover:bg-orange-50 hover:text-orange-600 text-gray-600 font-medium px-2.5 py-1 rounded-lg transition-colors">
                            View store ↗
                        </a>
                    @endif
                </div>
            @endif

            {{-- Send BTC payment details to buyer --}}
            @if(in_array($activeBuyerConv->status, ['in_progress', 'awaiting_seller', 'open']) && $linkedSellerConvId)
                <div class="bg-amber-50 border-b border-amber-100 px-4 py-3 flex-shrink-0">
                    <p class="text-xs font-bold text-amber-800 mb-1">Send BTC Payment Request</p>
                    <p class="text-xs text-amber-600 mb-2">Enter the BTC amount. Your saved BTC wallet address will be sent to the buyer automatically.</p>
                    <div class="flex gap-2 items-center">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-amber-600">₿</span>
                            <input wire:model="paymentAmount" type="number" step="0.000001" min="0.000001"
                                   placeholder="BTC amount"
                                   class="w-full pl-7 pr-3 py-2 text-sm border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        </div>
                        <button wire:click="sendPaymentRequest"
                                wire:loading.attr="disabled"
                                class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                            <span wire:loading.remove wire:target="sendPaymentRequest">Send to Buyer</span>
                            <span wire:loading wire:target="sendPaymentRequest">Sending…</span>
                        </button>
                    </div>
                    @error('paymentAmount') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            @endif

            @if($activeBuyerConv->status === 'awaiting_payment')
                <div class="bg-orange-50 border-b border-orange-100 px-4 py-3 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></span>
                            <p class="text-xs text-orange-700 font-semibold">
                                Awaiting BTC payment of {{ $activeBuyerConv->payment_amount }} BTC from buyer
                            </p>
                        </div>
                        <button wire:click="confirmPaymentReceived"
                                wire:loading.attr="disabled"
                                wire:confirm="Confirm you have received the BTC payment?"
                                class="text-xs font-bold bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap">
                            <span wire:loading.remove wire:target="confirmPaymentReceived">Confirm Receipt</span>
                            <span wire:loading wire:target="confirmPaymentReceived">Confirming…</span>
                        </button>
                    </div>
                </div>
            @endif

            @if($activeBuyerConv->status === 'payment_confirmed')
                <div class="bg-green-50 border-b border-green-100 px-4 py-2.5 flex items-center gap-2 flex-shrink-0">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    <p class="text-xs text-green-700 font-semibold">BTC payment confirmed. Seller notified to deliver.</p>
                </div>
            @endif

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="buyer-messages">
                @foreach($activeBuyerConv->messages as $msg)
                    @php $mine = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex items-end gap-2 {{ $mine ? 'flex-row-reverse' : '' }}">
                        <img src="{{ $msg->sender?->avatar_url }}" class="w-7 h-7 rounded-full object-cover flex-shrink-0 border border-gray-100" alt="">
                        <div class="max-w-[75%]">
                            @if(!$mine)
                                <p class="text-xs text-gray-400 mb-1 ml-1">{{ $msg->sender?->name }}</p>
                            @endif
                            <div class="{{ $mine ? 'bg-gray-900 text-white' : 'bg-white text-gray-800 border border-gray-100' }} rounded-2xl {{ $mine ? 'rounded-br-sm' : 'rounded-bl-sm' }} px-4 py-2.5 text-sm shadow-sm">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">{{ $msg->created_at->format('g:i A') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Send message to buyer --}}
            @if(!in_array($activeBuyerConv->status, ['completed', 'cancelled']))
                <div class="bg-white border-t border-gray-100 p-3 flex-shrink-0">
                    <div class="flex gap-2 items-end" x-data>
                        <textarea wire:model="newBuyerMessage" placeholder="Reply to buyer…" rows="1"
                            class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-900"
                            @keydown.enter.prevent="if(!$event.shiftKey) $wire.sendBuyerMessage()"></textarea>
                        <button wire:click="sendBuyerMessage" wire:loading.attr="disabled"
                            class="w-10 h-10 bg-gray-900 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg wire:loading.remove wire:target="sendBuyerMessage" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <svg wire:loading wire:target="sendBuyerMessage" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        @endif
    </div>

    {{-- ══════════════════════════════════════════
         RIGHT — Seller panel
    ══════════════════════════════════════════ --}}
    <div class="w-80 flex-shrink-0 bg-white flex flex-col">
        @if(!$activeBuyerConv)
            <div class="flex-1 flex items-center justify-center px-6">
                <p class="text-xs text-gray-400 text-center">Select a buyer conversation to search &amp; link a seller</p>
            </div>
        @else
            <div class="px-4 py-3 border-b border-gray-100">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">
                    {{ $activeSellerConv ? 'Seller Conversation' : 'Search & Link Seller' }}
                </p>

                @if(!$activeSellerConv)
                    <div class="relative">
                        <input wire:model.live.debounce.300ms="sellerSearch" wire:keyup="searchSellers"
                               type="text" placeholder="Search store name or slug…"
                               class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-gray-900">
                        <svg wire:loading wire:target="searchSellers" class="absolute right-2.5 top-2 w-3.5 h-3.5 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    </div>
                    @if(count($sellerResults) > 0)
                        <div class="mt-2 border border-gray-200 rounded-xl overflow-hidden">
                            @foreach($sellerResults as $store)
                                <button wire:click="linkSeller({{ $store['id'] }})"
                                        class="w-full text-left px-3 py-2.5 hover:bg-gray-50 border-b border-gray-50 last:border-b-0 transition-colors">
                                    <p class="text-sm font-semibold text-gray-900">{{ $store['name'] }}</p>
                                    <p class="text-xs text-gray-400">{{ $store['user'] }} · @{{ $store['slug'] }}</p>
                                </button>
                            @endforeach
                        </div>
                    @elseif(strlen($sellerSearch) >= 2)
                        <p class="text-xs text-gray-400 mt-2 px-1">No stores found for "{{ $sellerSearch }}"</p>
                    @endif
                @else
                    <div class="flex items-center gap-2 bg-green-50 border border-green-100 rounded-xl px-3 py-2.5">
                        <svg class="w-4 h-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-green-800 truncate">{{ $activeSellerConv->store?->name ?? 'Seller linked' }}</p>
                            <p class="text-xs text-green-600">{{ $activeSellerConv->store?->user?->name }}</p>
                        </div>
                        @if($activeSellerConv->store)
                            <a href="{{ route('stores.show', $activeSellerConv->store) }}" target="_blank"
                               class="text-xs text-orange-500 hover:text-orange-600 font-bold flex-shrink-0">↗</a>
                        @endif
                    </div>

                    {{-- Seller payout info --}}
                    @if($activeSellerConv->store?->payout_btc_address)
                        <div class="mt-2 bg-amber-50 border border-amber-100 rounded-xl px-3 py-2">
                            <p class="text-[10px] font-bold text-amber-700 uppercase tracking-wide mb-0.5">BTC Payout Address</p>
                            <p class="text-xs text-gray-700 font-mono break-all">{{ $activeSellerConv->store->payout_btc_address }}</p>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 mt-2 px-1">No BTC payout address set by seller.</p>
                    @endif
                @endif
            </div>

            @if($activeSellerConv)
                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50" id="seller-messages">
                    @forelse($activeSellerConv->messages as $msg)
                        @php $mine = $msg->sender_id === auth()->id(); @endphp
                        <div class="flex items-end gap-2 {{ $mine ? 'flex-row-reverse' : '' }}">
                            <img src="{{ $msg->sender?->avatar_url }}" class="w-6 h-6 rounded-full object-cover flex-shrink-0 border border-gray-100" alt="">
                            <div class="max-w-[80%]">
                                @if(!$mine)
                                    <p class="text-xs text-gray-400 mb-0.5 ml-1">{{ $msg->sender?->name }}</p>
                                @endif
                                <div class="{{ $mine ? 'bg-gray-900 text-white' : 'bg-white text-gray-800 border border-gray-100' }} rounded-2xl {{ $mine ? 'rounded-br-sm' : 'rounded-bl-sm' }} px-3 py-2 text-xs shadow-sm">
                                    {{ $msg->body }}
                                </div>
                                <p class="text-xs text-gray-300 mt-0.5 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">{{ $msg->created_at->format('g:i A') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 text-center py-4">No messages yet. Send the seller an intro.</p>
                    @endforelse
                </div>

                <div class="border-t border-gray-100 p-3 flex-shrink-0">
                    <div class="flex gap-2 items-end" x-data>
                        <textarea wire:model="newSellerMessage" placeholder="Message seller…" rows="1"
                            class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-xs resize-none focus:outline-none focus:ring-2 focus:ring-gray-900"
                            @keydown.enter.prevent="if(!$event.shiftKey) $wire.sendSellerMessage()"></textarea>
                        <button wire:click="sendSellerMessage" wire:loading.attr="disabled"
                            class="w-9 h-9 bg-gray-900 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg wire:loading.remove wire:target="sendSellerMessage" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <svg wire:loading wire:target="sendSellerMessage" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </button>
                    </div>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center px-6">
                    <div class="text-center">
                        <svg class="w-8 h-8 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        <p class="text-xs text-gray-400">Search and link a seller store above</p>
                    </div>
                </div>
            @endif
        @endif
    </div>

</div>

<script>
    function scrollChats() {
        ['buyer-messages','seller-messages'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.scrollTop = el.scrollHeight;
        });
    }
    document.addEventListener('livewire:navigated', scrollChats);
    document.addEventListener('livewire:update', scrollChats);
    scrollChats();
</script>
