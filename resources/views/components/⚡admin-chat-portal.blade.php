<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Services\NotificationService;
use Livewire\Component;

new class extends Component
{
    // Left panel — active buyer conversation
    public ?int $activeBuyerConvoId = null;
    public array $buyerMessages = [];
    public string $buyerMessage = '';

    // Right panel — linked seller conversation
    public ?int $activeSellerConvoId = null;
    public array $sellerMessages = [];
    public string $sellerMessage = '';
    public string $storeSearch = '';
    public ?array $foundStore = null;
    public string $searchError = '';

    public function mount(): void {}

    public function selectBuyerConvo(int $id): void
    {
        $this->activeBuyerConvoId = $id;
        $this->loadBuyerMessages();

        // Auto-load paired seller convo if exists
        $buyerConvo = Conversation::find($id);
        if ($buyerConvo) {
            $sellerConvo = Conversation::where('reference_code', $buyerConvo->reference_code)
                ->where('type', 'admin_seller')
                ->first();
            if ($sellerConvo) {
                $this->activeSellerConvoId = $sellerConvo->id;
                $this->loadSellerMessages();
            } else {
                $this->activeSellerConvoId = null;
                $this->sellerMessages = [];
                $this->foundStore = null;
            }
        }
    }

    public function loadBuyerMessages(): void
    {
        if (!$this->activeBuyerConvoId) return;
        $this->buyerMessages = $this->fetchMessages($this->activeBuyerConvoId);
        Message::where('conversation_id', $this->activeBuyerConvoId)
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    public function loadSellerMessages(): void
    {
        if (!$this->activeSellerConvoId) return;
        $this->sellerMessages = $this->fetchMessages($this->activeSellerConvoId);
    }

    protected function fetchMessages(int $convoId): array
    {
        return Message::where('conversation_id', $convoId)
            ->with('sender')
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id'           => $m->id,
                'body'         => $m->body,
                'sender_id'    => $m->sender_id,
                'sender_name'  => $m->sender->name,
                'sender_avatar'=> $m->sender->avatar_url,
                'is_admin'     => $m->sender->isAdmin(),
                'time'         => $m->created_at->format('H:i'),
            ])
            ->toArray();
    }

    public function sendToBuyer(): void
    {
        if (!$this->activeBuyerConvoId || empty(trim($this->buyerMessage))) return;
        $convo = Conversation::findOrFail($this->activeBuyerConvoId);
        $msg = Message::create([
            'conversation_id' => $convo->id,
            'sender_id'       => auth()->id(),
            'body'            => $this->buyerMessage,
        ]);
        $convo->update(['last_message_at' => now()]);
        app(NotificationService::class)->notifyNewMessage($msg, $convo);
        $this->buyerMessage = '';
        $this->loadBuyerMessages();
    }

    public function sendToSeller(): void
    {
        if (!$this->activeSellerConvoId || empty(trim($this->sellerMessage))) return;
        $convo = Conversation::findOrFail($this->activeSellerConvoId);
        $msg = Message::create([
            'conversation_id' => $convo->id,
            'sender_id'       => auth()->id(),
            'body'            => $this->sellerMessage,
        ]);
        $convo->update(['last_message_at' => now()]);
        app(NotificationService::class)->notifyNewMessage($msg, $convo);
        $this->sellerMessage = '';
        $this->loadSellerMessages();
    }

    public function searchStore(): void
    {
        $this->searchError = '';
        $this->foundStore = null;
        if (empty(trim($this->storeSearch))) return;

        $store = Store::where('slug', trim($this->storeSearch))
            ->orWhere('name', 'like', '%' . trim($this->storeSearch) . '%')
            ->with('user')
            ->first();

        if (!$store) {
            $this->searchError = 'No store found. Try the exact store name or link.';
            return;
        }
        $this->foundStore = [
            'id'       => $store->id,
            'name'     => $store->name,
            'slug'     => $store->slug,
            'logo'     => $store->logo_url,
            'owner'    => $store->user->name,
            'verified' => $store->is_verified,
        ];
    }

    public function linkSellerToConvo(): void
    {
        if (!$this->foundStore || !$this->activeBuyerConvoId) return;

        $buyerConvo = Conversation::findOrFail($this->activeBuyerConvoId);
        $store = Store::findOrFail($this->foundStore['id']);

        $sellerConvo = Conversation::firstOrCreate(
            [
                'reference_code' => $buyerConvo->reference_code,
                'type'           => 'admin_seller',
            ],
            [
                'participant_a_id' => $store->user_id,
                'product_id'       => $buyerConvo->product_id,
                'store_id'         => $store->id,
                'status'           => 'open',
            ]
        );

        $buyerConvo->update(['store_id' => $store->id, 'status' => 'awaiting_seller']);

        app(NotificationService::class)->notifySellerLinked($sellerConvo, $store->user);

        $this->activeSellerConvoId = $sellerConvo->id;
        $this->loadSellerMessages();
        $this->foundStore['linked'] = true;
    }

    public function getListeners(): array
    {
        $listeners = [];
        if ($this->activeBuyerConvoId) {
            $listeners["echo:conversation.{$this->activeBuyerConvoId},MessageSent"] = 'loadBuyerMessages';
        }
        if ($this->activeSellerConvoId) {
            $listeners["echo:conversation.{$this->activeSellerConvoId},MessageSent"] = 'loadSellerMessages';
        }
        return $listeners;
    }
};
?>

<div class="flex h-full gap-0">

    {{-- ══ FAR LEFT SIDEBAR: Conversation List ══ --}}
    <div class="w-64 border-r bg-white flex flex-col flex-shrink-0">
        <div class="p-4 border-b bg-gray-900">
            <h2 class="text-white font-bold text-xs tracking-widest uppercase">Buyer Inquiries</h2>
        </div>
        <div class="flex-1 overflow-y-auto">
            @forelse(\App\Models\Conversation::with(['buyer','latestMessage','product'])->where('type','buyer_admin')->orderByDesc('last_message_at')->get() as $convo)
                <button wire:click="selectBuyerConvo({{ $convo->id }})"
                    class="w-full text-left p-3 border-b hover:bg-blue-50 transition-colors {{ $activeBuyerConvoId === $convo->id ? 'bg-blue-50 border-l-4 border-l-blue-600' : 'border-l-4 border-l-transparent' }}">
                    <div class="flex items-center gap-2">
                        <img src="{{ $convo->buyer->avatar_url }}" class="w-8 h-8 rounded-full flex-shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-xs text-gray-900 truncate">{{ $convo->buyer->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $convo->product?->name ?? 'General inquiry' }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1 flex-shrink-0">
                            <span class="text-[10px] text-gray-400">{{ $convo->last_message_at?->diffForHumans(short: true) }}</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold
                                {{ $convo->status === 'open' ? 'bg-green-100 text-green-700' :
                                   ($convo->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-500') }}">
                                {{ ucfirst(str_replace('_',' ',$convo->status)) }}
                            </span>
                        </div>
                    </div>
                </button>
            @empty
                <p class="text-xs text-gray-400 text-center py-8">No inquiries yet</p>
            @endforelse
        </div>
    </div>

    {{-- ══ LEFT CHAT: Buyer ↔ Admin ══ --}}
    <div class="flex-1 flex flex-col border-r min-w-0">

        {{-- Header --}}
        <div class="px-4 py-2.5 bg-blue-600 text-white flex items-center gap-2 flex-shrink-0">
            <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="text-xs font-bold tracking-wide uppercase">Buyer</span>
            <span class="mx-1 opacity-40">·</span>
            <span class="text-xs truncate opacity-90">
                {{ $activeBuyerConvoId ? (\App\Models\Conversation::find($activeBuyerConvoId)?->buyer->name ?? '—') : 'No conversation selected' }}
            </span>
        </div>

        @if($activeBuyerConvoId)
            {{-- Messages --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-2.5 bg-gray-50" id="buyer-messages">
                @foreach($buyerMessages as $msg)
                    <div class="flex {{ $msg['is_admin'] ? 'justify-end' : 'justify-start' }} gap-2">
                        @unless($msg['is_admin'])
                            <img src="{{ $msg['sender_avatar'] }}" class="w-6 h-6 rounded-full flex-shrink-0 mt-1" alt="">
                        @endunless
                        <div class="max-w-[75%]">
                            @unless($msg['is_admin'])<p class="text-[10px] text-gray-400 mb-0.5 ml-1">{{ $msg['sender_name'] }}</p>@endunless
                            <div class="px-3 py-2 rounded-2xl text-sm leading-snug
                                {{ $msg['is_admin'] ? 'bg-blue-600 text-white rounded-br-sm' : 'bg-white shadow-sm text-gray-800 rounded-bl-sm' }}">
                                {{ $msg['body'] }}
                            </div>
                            <p class="text-[10px] text-gray-400 mt-0.5 {{ $msg['is_admin'] ? 'text-right mr-1' : 'ml-1' }}">{{ $msg['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- Input --}}
            <div class="p-2.5 border-t bg-white flex gap-2">
                <input wire:model="buyerMessage" type="text" placeholder="Reply to buyer…"
                    class="flex-1 border border-gray-200 rounded-full px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    wire:keydown.enter="sendToBuyer">
                <button wire:click="sendToBuyer"
                    class="w-9 h-9 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-gray-300 gap-3">
                <svg class="w-10 h-10 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="text-sm text-gray-400">Select an inquiry from the list</p>
            </div>
        @endif
    </div>

    {{-- ══ CENTRE: Admin Hub ══ --}}
    <div class="w-56 border-r bg-gray-950 flex flex-col flex-shrink-0">

        {{-- Header --}}
        <div class="px-4 py-2.5 bg-gray-900 border-b border-gray-800 flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-orange-500 flex items-center justify-center flex-shrink-0">
                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z"/></svg>
            </div>
            <span class="text-xs font-bold text-white tracking-wide uppercase">Admin</span>
        </div>

        <div class="flex-1 overflow-y-auto p-3 space-y-3">

            @if($activeBuyerConvoId)
                @php $buyerConvo = \App\Models\Conversation::with(['buyer','product'])->find($activeBuyerConvoId); @endphp

                {{-- Order info --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-3">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Active Order</p>
                    @if($buyerConvo?->product)
                        <p class="text-xs font-semibold text-white truncate">{{ $buyerConvo->product->name }}</p>
                        <p class="text-orange-400 text-xs font-bold mt-0.5">${{ number_format($buyerConvo->product->price, 2) }}</p>
                    @endif
                    <p class="text-[10px] text-gray-500 mt-1.5">Buyer: <span class="text-gray-300">{{ $buyerConvo?->buyer->name }}</span></p>
                    @if($buyerConvo?->reference_code)
                        <p class="text-[10px] text-gray-500 mt-0.5">Ref: <span class="text-gray-300 font-mono">#{{ $buyerConvo->reference_code }}</span></p>
                    @endif
                    <span class="inline-flex mt-2 items-center px-2 py-0.5 rounded text-[10px] font-semibold
                        {{ $buyerConvo?->status === 'open' ? 'bg-green-900 text-green-400' :
                           ($buyerConvo?->status === 'awaiting_payment' ? 'bg-orange-900 text-orange-400' :
                           ($buyerConvo?->status === 'payment_confirmed' ? 'bg-blue-900 text-blue-400' : 'bg-gray-800 text-gray-400')) }}">
                        {{ ucfirst(str_replace('_',' ', $buyerConvo?->status ?? '—')) }}
                    </span>
                </div>

                {{-- Seller link --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-3">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Linked Seller</p>
                    @if($activeSellerConvoId)
                        @php $sellerConvo = \App\Models\Conversation::with('store')->find($activeSellerConvoId); @endphp
                        <div class="flex items-center gap-2">
                            <img src="{{ $sellerConvo?->store?->logo_url }}" class="w-7 h-7 rounded-lg object-cover" alt="">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white truncate">{{ $sellerConvo?->store?->name ?? 'Store' }}</p>
                                @if($sellerConvo?->store?->is_verified)
                                    <p class="text-[10px] text-blue-400">✓ Verified</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-600">No seller linked yet</p>
                        <div class="mt-2 space-y-1.5">
                            <input wire:model="storeSearch" type="text" placeholder="Store name or slug…"
                                class="w-full bg-gray-800 border border-gray-700 text-white text-xs rounded-lg px-2.5 py-2 focus:outline-none focus:ring-1 focus:ring-orange-500 placeholder-gray-600"
                                wire:keydown.enter="searchStore">
                            <button wire:click="searchStore"
                                class="w-full bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold py-1.5 rounded-lg transition-colors">
                                Search Store
                            </button>
                            @if($searchError)
                                <p class="text-[10px] text-red-400">{{ $searchError }}</p>
                            @endif
                            @if($foundStore)
                                <div class="bg-gray-800 rounded-lg p-2.5 border border-gray-700">
                                    <div class="flex items-center gap-2 mb-2">
                                        <img src="{{ $foundStore['logo'] }}" class="w-8 h-8 rounded-lg object-cover" alt="">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-white truncate">{{ $foundStore['name'] }}</p>
                                            <p class="text-[10px] text-gray-400">{{ $foundStore['owner'] }}</p>
                                        </div>
                                        @if($foundStore['verified'])
                                            <x-verified-badge class="w-3.5 h-3.5 ml-auto flex-shrink-0" />
                                        @endif
                                    </div>
                                    <button wire:click="linkSellerToConvo"
                                        wire:confirm="Link this seller to the buyer's conversation?"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1.5 rounded-lg transition-colors">
                                        {{ isset($foundStore['linked']) ? '✓ Linked' : 'Link Seller →' }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Flow indicator --}}
                <div class="flex flex-col items-center gap-1 py-2">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div class="w-px h-5 bg-gray-700"></div>
                    <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z"/></svg>
                    </div>
                    <div class="w-px h-5 bg-gray-700"></div>
                    <div class="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <p class="text-[9px] text-gray-600 uppercase tracking-widest mt-1">Buyer · Admin · Seller</p>
                </div>

            @else
                <div class="flex flex-col items-center justify-center h-full text-center gap-3 py-10">
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z"/></svg>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed">Select a buyer inquiry to manage the order</p>
                </div>
            @endif
        </div>
    </div>

    {{-- ══ RIGHT CHAT: Admin ↔ Seller ══ --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Header --}}
        <div class="px-4 py-2.5 bg-green-700 text-white flex items-center gap-2 flex-shrink-0">
            <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="text-xs font-bold tracking-wide uppercase">Seller</span>
            <span class="mx-1 opacity-40">·</span>
            <span class="text-xs truncate opacity-90">
                @if($activeSellerConvoId)
                    {{ \App\Models\Conversation::with('store')->find($activeSellerConvoId)?->store?->name ?? 'Store' }}
                @else
                    Not linked yet
                @endif
            </span>
            @if($activeSellerConvoId)
                <span class="ml-auto w-2 h-2 rounded-full bg-green-300 flex-shrink-0"></span>
            @else
                <span class="ml-auto w-2 h-2 rounded-full bg-yellow-400 flex-shrink-0"></span>
            @endif
        </div>

        @if($activeSellerConvoId)
            {{-- Seller messages --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-2.5 bg-gray-50" id="seller-messages">
                @foreach($sellerMessages as $msg)
                    <div class="flex {{ $msg['is_admin'] ? 'justify-end' : 'justify-start' }} gap-2">
                        @unless($msg['is_admin'])
                            <img src="{{ $msg['sender_avatar'] }}" class="w-6 h-6 rounded-full flex-shrink-0 mt-1" alt="">
                        @endunless
                        <div class="max-w-[75%]">
                            @unless($msg['is_admin'])<p class="text-[10px] text-gray-400 mb-0.5 ml-1">{{ $msg['sender_name'] }}</p>@endunless
                            <div class="px-3 py-2 rounded-2xl text-sm leading-snug
                                {{ $msg['is_admin'] ? 'bg-green-700 text-white rounded-br-sm' : 'bg-white shadow-sm text-gray-800 rounded-bl-sm' }}">
                                {{ $msg['body'] }}
                            </div>
                            <p class="text-[10px] text-gray-400 mt-0.5 {{ $msg['is_admin'] ? 'text-right mr-1' : 'ml-1' }}">{{ $msg['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- Input --}}
            <div class="p-2.5 border-t bg-white flex gap-2">
                <input wire:model="sellerMessage" type="text" placeholder="Message seller…"
                    class="flex-1 border border-gray-200 rounded-full px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-600"
                    wire:keydown.enter="sendToSeller">
                <button wire:click="sendToSeller"
                    class="w-9 h-9 bg-green-700 hover:bg-green-800 text-white rounded-full flex items-center justify-center flex-shrink-0 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-gray-300 gap-3">
                <svg class="w-10 h-10 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <p class="text-sm text-gray-400 text-center leading-relaxed px-4">Link a seller store<br>using the Admin panel</p>
            </div>
        @endif
    </div>

</div>
