<div class="flex h-full overflow-hidden" wire:poll.4s="$refresh">

    {{-- ══════════════════════════════════════════════════════════════
         LEFT PANEL — Buyer conversations
    ══════════════════════════════════════════════════════════════ --}}
    <div class="w-64 flex-shrink-0 bg-white border-r border-gray-100 flex flex-col hidden lg:flex"
         x-data="{ show: true }">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
            <p class="text-xs font-bold text-gray-700 uppercase tracking-widest">Buyers</p>
            @if($buyerUnread > 0)
                <span class="w-5 h-5 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $buyerUnread }}</span>
            @endif
        </div>
        <div class="px-3 py-2 border-b border-gray-50 flex-shrink-0">
            <input wire:model.live.debounce.300ms="buyerSearch" type="text"
                   placeholder="Search buyer or product…"
                   class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-orange-400">
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse($buyerConversations as $conv)
                @php
                    $isActive    = $activeBuyerConvId === $conv->id && $activePanel === 'buyer';
                    $statusColor = match($conv->status) {
                        'open'              => 'bg-green-400',
                        'in_progress'       => 'bg-orange-400',
                        'awaiting_payment'  => 'bg-yellow-400',
                        'payment_confirmed' => 'bg-blue-500',
                        'completed'         => 'bg-gray-300',
                        default             => 'bg-red-400',
                    };
                    $unread = $conv->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count();
                @endphp
                <button wire:click="selectConversation({{ $conv->id }})"
                        class="w-full text-left px-4 py-3.5 border-b border-gray-50 hover:bg-gray-50 transition-colors
                               {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                    <div class="flex items-start gap-2.5">
                        <img src="{{ $conv->buyer?->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 mt-0.5" alt="">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <p class="text-xs font-semibold text-gray-900 truncate">{{ $conv->buyer?->name ?? 'Unknown' }}</p>
                                <div class="flex items-center gap-1.5 flex-shrink-0">
                                    @if($unread > 0)
                                        <span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unread }}</span>
                                    @endif
                                    <span class="w-2 h-2 rounded-full {{ $statusColor }}"></span>
                                </div>
                            </div>
                            <p class="text-[11px] text-gray-400 truncate mt-0.5">{{ $conv->product?->name ?? 'Inquiry' }}</p>
                            <p class="text-[10px] text-gray-300 mt-0.5">{{ $conv->last_message_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                </button>
            @empty
                <div class="px-4 py-8 text-center text-xs text-gray-400">No buyer conversations yet</div>
            @endforelse
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         MOBILE — Tab + list (hidden on lg+)
    ══════════════════════════════════════════════════════════════ --}}
    <div class="w-full sm:w-72 flex-shrink-0 bg-white border-r border-gray-100 flex flex-col lg:hidden"
         x-data="{ mobileShow: true }"
         :class="mobileShow ? 'flex' : 'hidden sm:flex'">
        <div class="flex border-b border-gray-100">
            <button wire:click="switchTab('buyers')"
                    class="flex-1 py-3 text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors
                           {{ $tab === 'buyers' ? 'text-gray-900 border-b-2 border-gray-900 -mb-px' : 'text-gray-400 hover:text-gray-700' }}">
                Buyers
                @if($buyerUnread > 0)
                    <span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $buyerUnread }}</span>
                @endif
            </button>
            <button wire:click="switchTab('sellers')"
                    class="flex-1 py-3 text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors
                           {{ $tab === 'sellers' ? 'text-gray-900 border-b-2 border-gray-900 -mb-px' : 'text-gray-400 hover:text-gray-700' }}">
                Sellers
                @if($sellerUnread > 0)
                    <span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $sellerUnread }}</span>
                @endif
            </button>
        </div>
        <div class="px-3 py-2 border-b border-gray-50">
            @if($tab === 'buyers')
                <input wire:model.live.debounce.300ms="buyerSearch" type="text" placeholder="Search buyer or product…"
                       class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-orange-400">
            @else
                <input wire:model.live.debounce.300ms="sellerSearch" type="text" placeholder="Search seller…"
                       class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-orange-400">
            @endif
        </div>
        <div class="flex-1 overflow-y-auto">
            @if($tab === 'buyers')
                @forelse($buyerConversations as $conv)
                    @php
                        $isActive    = $activeBuyerConvId === $conv->id;
                        $statusColor = match($conv->status) { 'open'=>'bg-green-400','in_progress'=>'bg-orange-400','awaiting_payment'=>'bg-yellow-400','payment_confirmed'=>'bg-blue-500','completed'=>'bg-gray-300',default=>'bg-red-400' };
                        $unread = $conv->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count();
                    @endphp
                    <button wire:click="selectConversation({{ $conv->id }})" @click="mobileShow = false"
                            class="w-full text-left px-4 py-3.5 border-b border-gray-50 hover:bg-gray-50 transition-colors {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                        <div class="flex items-start gap-2.5">
                            <img src="{{ $conv->buyer?->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 mt-0.5" alt="">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $conv->buyer?->name ?? 'Unknown' }}</p>
                                    <div class="flex items-center gap-1.5 flex-shrink-0">
                                        @if($unread > 0)<span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unread }}</span>@endif
                                        <span class="w-2 h-2 rounded-full {{ $statusColor }}"></span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 truncate mt-0.5">{{ $conv->product?->name ?? 'No product' }}</p>
                                <p class="text-xs text-gray-300 mt-0.5">{{ $conv->last_message_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="px-4 py-8 text-center text-xs text-gray-400">No buyer conversations yet</div>
                @endforelse
            @else
                @forelse($sellerConversations as $conv)
                    @php
                        $isActive = $activeSellerConvId === $conv->id;
                        $unread   = $conv->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count();
                    @endphp
                    <button wire:click="selectSellerConversation({{ $conv->id }})" @click="mobileShow = false"
                            class="w-full text-left px-4 py-3.5 border-b border-gray-50 hover:bg-gray-50 transition-colors {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                        <div class="flex items-start gap-2.5">
                            <img src="{{ $conv->buyer?->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 mt-0.5" alt="">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $conv->buyer?->name ?? 'Unknown' }}</p>
                                    @if($unread > 0)<span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unread }}</span>@endif
                                </div>
                                <p class="text-xs text-gray-400 truncate mt-0.5">@{{ $conv->buyer?->username }}</p>
                                <p class="text-xs text-gray-300 mt-0.5">{{ $conv->last_message_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="px-4 py-8 text-center text-xs text-gray-400">No seller chats yet</div>
                @endforelse
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         CENTER — Active conversation
    ══════════════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col bg-gray-50 min-w-0 overflow-hidden">
        @php
            $activeConv  = $activePanel === 'seller' ? $activeSellerConv : $activeBuyerConv;
            $activePanelType = $activePanel ?? $tab;
        @endphp

        @if(!$activeConv)
            <div class="flex-1 flex flex-col items-center justify-center text-center px-8 gap-4">
                <div class="w-14 h-14 bg-white rounded-2xl border border-gray-200 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-500">Select a conversation</p>
                    <p class="text-xs text-gray-400 mt-1">Choose a buyer or seller from the side panels</p>
                </div>
            </div>
        @else
            {{-- Header --}}
            <div class="bg-white border-b border-gray-100 px-4 py-3 flex items-center gap-3 flex-shrink-0">
                <img src="{{ $activeConv->buyer?->avatar_url }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="text-sm font-bold text-gray-900">{{ $activeConv->buyer?->name }}</p>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full
                            {{ $activePanelType === 'seller' ? 'bg-blue-50 text-blue-600' : 'bg-orange-50 text-orange-600' }}">
                            {{ $activePanelType === 'seller' ? 'Seller' : 'Buyer' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 truncate mt-0.5">
                        @if($activePanelType === 'buyer')
                            {{ $activeConv->product?->name ?? 'Inquiry' }}
                        @else
                            @{{ $activeConv->buyer?->username }} · Seller Support
                        @endif
                    </p>
                </div>
                @if($activePanelType === 'buyer')
                    <select wire:model="statusUpdate" wire:change="updateStatus"
                            class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-gray-900 bg-white">
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="awaiting_payment">Awaiting Payment</option>
                        <option value="payment_confirmed">Payment Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                @endif
            </div>

            {{-- Product strip --}}
            @if($activePanelType === 'buyer' && $activeConv->product)
                <div class="bg-white border-b border-gray-100 px-4 py-2.5 flex items-center gap-3">
                    <img src="{{ $activeConv->product->first_image }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100" alt="">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-900">{{ $activeConv->product->name }}</p>
                        <p class="text-xs text-orange-500 font-bold">${{ number_format($activeConv->product->price, 2) }} USD</p>
                    </div>
                    @if($activeConv->store)
                        <a href="{{ route('stores.show', $activeConv->store) }}" target="_blank"
                           class="text-xs bg-gray-100 hover:bg-orange-50 hover:text-orange-600 text-gray-600 font-medium px-2.5 py-1 rounded-lg transition-colors">
                            View store ↗
                        </a>
                    @endif
                </div>
            @endif

            {{-- Payment request panel --}}
            @if($activePanelType === 'buyer' && in_array($activeConv->status, ['open', 'in_progress']))
                <div class="bg-amber-50 border-b border-amber-100 px-4 py-3 flex-shrink-0"
                     x-data="{ usd: '', rate: {{ $btcRate ?? 0 }}, get btc() { const v = parseFloat(this.usd); return v > 0 && this.rate > 0 ? (v / this.rate).toFixed(8) : null; } }">
                    <div class="flex items-center justify-between mb-1.5">
                        <p class="text-xs font-bold text-amber-800">Send Payment Request</p>
                        @if($btcRate)
                            <span class="text-xs text-gray-500">1 BTC = <span class="font-semibold text-gray-700">${{ number_format($btcRate, 2) }}</span>
                                @if($isOverride)<span class="text-amber-600 ml-1">(custom)</span>@else<span class="text-gray-400 ml-1">(live)</span>@endif
                            </span>
                        @else
                            <a href="{{ route('admin.profile') }}" class="text-xs text-red-500 font-semibold">⚠ Set rate in profile</a>
                        @endif
                    </div>
                    <div class="flex gap-2 items-center">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">$</span>
                            <input x-model="usd" type="number" step="0.01" min="0.01" placeholder="USD amount"
                                   class="w-full pl-6 pr-3 py-2 text-sm border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        </div>
                        <div class="flex-1 bg-white border border-amber-100 rounded-lg px-3 py-2 min-w-0">
                            <p class="text-[10px] text-gray-400 leading-none mb-0.5">BTC equivalent</p>
                            <p class="text-sm font-bold text-gray-800">
                                <span x-show="btc" x-text="btc + ' BTC'"></span>
                                <span x-show="!btc" class="text-gray-300">— BTC</span>
                            </p>
                        </div>
                        <button @click="const v = parseFloat(usd); if(v > 0) { $wire.sendPaymentRequest(v); usd = ''; }"
                                :disabled="!usd || parseFloat(usd) <= 0"
                                class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3 py-2 rounded-lg transition-colors whitespace-nowrap disabled:opacity-50 disabled:cursor-not-allowed">
                            Send
                        </button>
                    </div>
                    @error('paymentRequest')<p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>@enderror
                </div>
            @endif

            @if($activePanelType === 'buyer' && $activeConv->status === 'awaiting_payment')
                <div class="bg-orange-50 border-b border-orange-100 px-4 py-3 flex-shrink-0">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></span>
                            <p class="text-xs text-orange-700 font-semibold">Awaiting {{ $activeConv->payment_amount }} BTC from buyer</p>
                        </div>
                        <button wire:click="confirmPaymentReceived" wire:loading.attr="disabled"
                                wire:confirm="Confirm you have received the BTC payment?"
                                class="text-xs font-bold bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg transition-colors whitespace-nowrap">
                            <span wire:loading.remove wire:target="confirmPaymentReceived">Confirm Receipt</span>
                            <span wire:loading wire:target="confirmPaymentReceived">Confirming…</span>
                        </button>
                    </div>
                </div>
            @endif

            @if($activePanelType === 'buyer' && $activeConv->status === 'payment_confirmed')
                <div class="bg-green-50 border-b border-green-100 px-4 py-2.5 flex items-center justify-between gap-2 flex-shrink-0">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        <p class="text-xs text-green-700 font-semibold">BTC payment confirmed. Coordinate delivery with the seller.</p>
                    </div>
                    <a href="{{ route('receipt.show', $activeConv) }}" target="_blank"
                       class="inline-flex items-center gap-1 text-xs font-semibold text-orange-600 bg-white border border-orange-200 hover:bg-orange-50 px-2.5 py-1 rounded-lg transition-colors flex-shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Receipt
                    </a>
                </div>
            @endif

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="buyer-messages">
                @foreach($activeConv->messages as $msg)
                    @php $mine = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex items-end gap-2 {{ $mine ? 'flex-row-reverse' : '' }}">
                        <img src="{{ $msg->sender?->avatar_url }}" class="w-7 h-7 rounded-full object-cover flex-shrink-0 border border-gray-100" alt="">
                        <div class="max-w-[75%]">
                            @if(!$mine)<p class="text-xs text-gray-400 mb-1 ml-1">{{ $msg->sender?->name }}</p>@endif
                            <div class="{{ $mine ? 'bg-gray-900 text-white' : 'bg-white text-gray-800 border border-gray-100' }} rounded-2xl {{ $mine ? 'rounded-br-sm' : 'rounded-bl-sm' }} px-4 py-2.5 text-sm shadow-sm whitespace-pre-line">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">{{ $msg->created_at->format('g:i A') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Send --}}
            @php $canSend = $activePanelType === 'seller' || !in_array($activeConv->status, ['completed','cancelled']); @endphp
            @if($canSend)
                <div class="bg-white border-t border-gray-100 p-3 flex-shrink-0" x-data="{ msg: '' }">
                    <div class="flex gap-2 items-end">
                        <textarea x-model="msg" rows="1"
                            placeholder="{{ $activePanelType === 'buyer' ? 'Reply to buyer…' : 'Reply to seller…' }}"
                            class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-900"
                            @keydown.enter.prevent="if(!$event.shiftKey && msg.trim()) {
                                @if($activePanelType === 'buyer') $wire.sendBuyerMessage(msg);
                                @else $wire.sendSellerMessage(msg);
                                @endif
                                msg = '';
                            }"></textarea>
                        <button type="button"
                            @click="if(msg.trim()) {
                                @if($activePanelType === 'buyer') $wire.sendBuyerMessage(msg);
                                @else $wire.sendSellerMessage(msg);
                                @endif
                                msg = '';
                            }"
                            :disabled="!msg.trim()"
                            class="w-10 h-10 bg-gray-900 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors disabled:opacity-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </div>
                </div>
            @else
                <div class="bg-gray-50 border-t border-gray-100 px-4 py-3 text-center flex-shrink-0">
                    <p class="text-xs text-gray-400">This conversation is {{ $activeConv->status }}.</p>
                </div>
            @endif
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════════════
         RIGHT PANEL — Seller conversations (desktop only, at "Live" position)
    ══════════════════════════════════════════════════════════════ --}}
    <div class="w-64 flex-shrink-0 bg-white border-l border-gray-100 flex-col hidden lg:flex">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
            <p class="text-xs font-bold text-gray-700 uppercase tracking-widest">Sellers</p>
            <div class="flex items-center gap-2">
                @if($sellerUnread > 0)
                    <span class="w-5 h-5 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $sellerUnread }}</span>
                @endif
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-xs text-gray-500 font-medium">Live</span>
            </div>
        </div>
        <div class="px-3 py-2 border-b border-gray-50 flex-shrink-0">
            <input wire:model.live.debounce.300ms="sellerSearch" type="text"
                   placeholder="Search seller…"
                   class="w-full text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-orange-400">
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse($sellerConversations as $conv)
                @php
                    $isActive = $activeSellerConvId === $conv->id && $activePanel === 'seller';
                    $unread   = $conv->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count();
                @endphp
                <button wire:click="selectSellerConversation({{ $conv->id }})"
                        class="w-full text-left px-4 py-3.5 border-b border-gray-50 hover:bg-gray-50 transition-colors
                               {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                    <div class="flex items-start gap-2.5">
                        <img src="{{ $conv->buyer?->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 mt-0.5" alt="">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-1">
                                <p class="text-xs font-semibold text-gray-900 truncate">{{ $conv->buyer?->name ?? 'Unknown' }}</p>
                                @if($unread > 0)
                                    <span class="w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center animate-pulse">{{ $unread }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-gray-400 truncate mt-0.5">@{{ $conv->buyer?->username }}</p>
                            <p class="text-[10px] text-gray-300 mt-0.5">{{ $conv->last_message_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                </button>
            @empty
                <div class="px-4 py-8 text-center text-xs text-gray-400">No seller support chats yet</div>
            @endforelse
        </div>
    </div>

</div>

<script>
    function scrollChat() {
        const el = document.getElementById('buyer-messages');
        if (el) el.scrollTop = el.scrollHeight;
    }
    document.addEventListener('livewire:navigated', scrollChat);
    document.addEventListener('livewire:update', scrollChat);
    scrollChat();
</script>
