<div class="flex h-full overflow-hidden" wire:poll.5s="$refresh">

    {{-- Order list --}}
    <div class="w-64 flex-shrink-0 border-r border-gray-100 flex flex-col bg-white">
        <div class="px-4 py-3 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Incoming Orders</p>
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse($orders as $order)
                @php
                    $isActive    = $activeOrderId === $order->id;
                    $statusColor = match($order->status) {
                        'open'              => 'bg-green-400',
                        'awaiting_seller'   => 'bg-amber-400',
                        'awaiting_payment'  => 'bg-orange-400',
                        'payment_confirmed' => 'bg-purple-400',
                        'completed'         => 'bg-gray-300',
                        default             => 'bg-blue-400',
                    };
                    $unread = $order->messages()
                        ->where('sender_id', '!=', auth()->id())
                        ->where('is_read', false)->count();
                @endphp
                <button wire:click="selectOrder({{ $order->id }})"
                        class="w-full text-left px-4 py-3 border-b border-gray-50 hover:bg-gray-50 transition-colors {{ $isActive ? 'bg-orange-50 border-l-2 border-l-orange-500' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $order->product?->name ?? 'Order' }}</p>
                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            @if($unread > 0)
                                <span class="w-4 h-4 bg-orange-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $unread }}</span>
                            @endif
                            <span class="w-2 h-2 rounded-full {{ $statusColor }}"></span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">{{ ucfirst(str_replace('_',' ', $order->status)) }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">#{{ $order->reference_code }}</p>
                    <p class="text-xs text-gray-300 mt-0.5">{{ $order->last_message_at?->diffForHumans() }}</p>
                </button>
            @empty
                <div class="px-4 py-8 text-center text-xs text-gray-400">
                    No orders linked yet
                </div>
            @endforelse
        </div>
    </div>

    {{-- Order conversation --}}
    <div class="flex-1 flex flex-col bg-gray-50 min-w-0">
        @if(!$activeOrder)
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center px-8">
                    <div class="w-12 h-12 bg-white rounded-2xl border border-gray-200 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-500">Select an order</p>
                    <p class="text-xs text-gray-400 mt-1">Choose from the left to respond</p>
                </div>
            </div>
        @else
            {{-- Header --}}
            <div class="bg-white border-b border-gray-100 px-4 py-3 flex items-center gap-3 flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900">{{ $activeOrder->product?->name ?? 'Order' }}</p>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-xs text-gray-500">#{{ $activeOrder->reference_code }}</span>
                        <span class="text-gray-300">·</span>
                        @php
                            $statusLabel = match($activeOrder->status) {
                                'payment_confirmed' => ['label' => 'Payment Confirmed — Deliver Now', 'class' => 'bg-purple-100 text-purple-700'],
                                'completed'         => ['label' => 'Completed', 'class' => 'bg-green-100 text-green-700'],
                                'awaiting_payment'  => ['label' => 'Awaiting Buyer Payment', 'class' => 'bg-orange-100 text-orange-700'],
                                default             => ['label' => ucfirst(str_replace('_', ' ', $activeOrder->status)), 'class' => 'bg-gray-100 text-gray-600'],
                            };
                        @endphp
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $statusLabel['class'] }}">
                            {{ $statusLabel['label'] }}
                        </span>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="flex gap-2 flex-shrink-0">
                    @if(in_array($activeOrder->status, ['open', 'awaiting_seller', 'in_progress']))
                        <button wire:click="confirmOrder"
                                class="text-xs bg-green-600 hover:bg-green-700 text-white font-bold px-3 py-1.5 rounded-lg transition-colors">
                            ✓ Confirm Order
                        </button>
                    @endif
                    @if($activeOrder->status === 'payment_confirmed')
                        <button wire:click="markDelivered"
                                class="text-xs bg-purple-600 hover:bg-purple-700 text-white font-bold px-3 py-1.5 rounded-lg transition-colors">
                            📦 Mark Delivered
                        </button>
                    @endif
                </div>
            </div>

            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="seller-order-messages">
                @forelse($activeOrder->messages as $msg)
                    @php $mine = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex items-end gap-2 {{ $mine ? 'flex-row-reverse' : '' }}">
                        <img src="{{ $msg->sender?->avatar_url }}" class="w-7 h-7 rounded-full object-cover flex-shrink-0 border border-gray-100" alt="">
                        <div class="max-w-[75%]">
                            @if(!$mine)
                                <p class="text-xs text-gray-400 mb-1 ml-1">{{ $msg->sender?->name ?? 'Admin' }}</p>
                            @endif
                            <div class="{{ $mine ? 'bg-gray-900 text-white' : 'bg-white text-gray-800 border border-gray-100' }} rounded-2xl {{ $mine ? 'rounded-br-sm' : 'rounded-bl-sm' }} px-4 py-2.5 text-sm shadow-sm">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1 {{ $mine ? 'text-right mr-1' : 'ml-1' }}">{{ $msg->created_at->format('g:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">No messages yet</p>
                @endforelse
            </div>

            {{-- Reply --}}
            @if($activeOrder->status !== 'completed')
                <div class="bg-white border-t border-gray-100 p-3 flex-shrink-0">
                    <div class="flex gap-2 items-end">
                        <textarea wire:model="newMessage" placeholder="Reply to admin…" rows="1"
                            class="flex-1 border border-gray-200 rounded-xl px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-900"
                            x-data x-on:keydown.enter.prevent="if(!$event.shiftKey) $wire.sendMessage()"></textarea>
                        <button wire:click="sendMessage" wire:loading.attr="disabled"
                            class="w-10 h-10 bg-gray-900 hover:bg-gray-700 text-white rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                            <svg wire:loading.remove wire:target="sendMessage" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <svg wire:loading wire:target="sendMessage" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </button>
                    </div>
                </div>
            @else
                <div class="border-t border-gray-100 px-4 py-3 text-center text-xs text-green-600 font-semibold bg-white">
                    ✓ Order completed
                </div>
            @endif
        @endif
    </div>
</div>

<script>
    document.addEventListener('livewire:update', () => {
        const el = document.getElementById('seller-order-messages');
        if (el) el.scrollTop = el.scrollHeight;
    });
</script>
