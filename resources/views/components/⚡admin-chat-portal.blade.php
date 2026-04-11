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

<div class="flex h-full gap-0" x-data="{}">

    {{-- SIDEBAR: Buyer Conversation List --}}
    <div class="w-72 border-r bg-white flex flex-col flex-shrink-0">
        <div class="p-4 border-b bg-gray-900">
            <h2 class="text-white font-bold text-sm tracking-wide">BUYER INQUIRIES</h2>
        </div>
        <div class="flex-1 overflow-y-auto">
            @foreach(\App\Models\Conversation::with(['buyer','latestMessage','product'])->where('type','buyer_admin')->orderByDesc('last_message_at')->get() as $convo)
                <button wire:click="selectBuyerConvo({{ $convo->id }})"
                    class="w-full text-left p-3 border-b hover:bg-blue-50 transition-colors {{ $activeBuyerConvoId === $convo->id ? 'bg-blue-100 border-l-4 border-l-blue-600' : '' }}">
                    <div class="flex items-center gap-2">
                        <img src="{{ $convo->buyer->avatar_url }}" class="w-9 h-9 rounded-full" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $convo->buyer->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $convo->product?->name ?? 'General inquiry' }}</p>
                            @if($convo->latestMessage)
                                <p class="text-xs text-gray-400 truncate">{{ $convo->latestMessage->body }}</p>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="text-xs text-gray-400">{{ $convo->last_message_at?->diffForHumans(short: true) }}</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium
                                {{ $convo->status === 'open' ? 'bg-green-100 text-green-700' :
                                   ($convo->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ ucfirst(str_replace('_',' ',$convo->status)) }}
                            </span>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    {{-- LEFT PANEL: Buyer Chat --}}
    <div class="flex-1 flex flex-col border-r min-w-0">
        <div class="p-3 bg-gray-800 text-white flex items-center gap-3 flex-shrink-0">
            <div class="w-2 h-2 rounded-full bg-green-400"></div>
            <span class="text-sm font-medium">
                @if($activeBuyerConvoId)
                    {{ \App\Models\Conversation::find($activeBuyerConvoId)?->buyer->name ?? 'Buyer' }} — Buyer Side
                @else
                    Select a buyer inquiry →
                @endif
            </span>
        </div>

        @if($activeBuyerConvoId)
            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50" id="buyer-messages">
                @foreach($buyerMessages as $msg)
                    <div class="flex {{ $msg['is_admin'] ? 'justify-end' : 'justify-start' }} gap-2">
                        @unless($msg['is_admin'])
                            <img src="{{ $msg['sender_avatar'] }}" class="w-7 h-7 rounded-full flex-shrink-0 mt-1" alt="">
                        @endunless
                        <div class="max-w-xs">
                            @unless($msg['is_admin'])<p class="text-xs text-gray-500 mb-1">{{ $msg['sender_name'] }}</p>@endunless
                            <div class="px-3 py-2 rounded-2xl text-sm {{ $msg['is_admin'] ? 'bg-orange-500 text-white' : 'bg-white shadow-sm text-gray-800' }}">
                                {{ $msg['body'] }}
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5 {{ $msg['is_admin'] ? 'text-right' : '' }}">{{ $msg['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="p-3 border-t bg-white">
                <div class="flex gap-2">
                    <input wire:model="buyerMessage" type="text" placeholder="Reply to buyer..."
                        class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        wire:keydown.enter="sendToBuyer">
                    <button wire:click="sendToBuyer" class="btn-primary rounded-full px-4 py-2 text-sm">Send</button>
                </div>
            </div>
        @else
            <div class="flex-1 flex items-center justify-center text-gray-400">
                <div class="text-center">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <p class="text-sm">Select a buyer inquiry from the left</p>
                </div>
            </div>
        @endif
    </div>

    {{-- RIGHT PANEL: Seller Search + Chat --}}
    <div class="flex-1 flex flex-col min-w-0">
        <div class="p-3 bg-gray-900 text-white flex items-center gap-3 flex-shrink-0">
            <div class="w-2 h-2 rounded-full {{ $activeSellerConvoId ? 'bg-green-400' : 'bg-yellow-400' }}"></div>
            <span class="text-sm font-medium">
                @if($activeSellerConvoId)
                    {{ \App\Models\Conversation::find($activeSellerConvoId)?->buyer?->name ?? 'Seller' }} — Seller Side
                @else
                    Search & Link Seller Store
                @endif
            </span>
        </div>

        @if(!$activeSellerConvoId)
            {{-- Store Search Panel --}}
            <div class="p-6 bg-gray-50 flex-1">
                @if($activeBuyerConvoId)
                    <p class="text-sm text-gray-600 mb-4">Ask the buyer for their seller's store link, then search below:</p>
                    <div class="flex gap-2 mb-4">
                        <input wire:model="storeSearch" type="text" placeholder="Store name or link (e.g. johns-store-xyz1)"
                            class="flex-1 border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800"
                            wire:keydown.enter="searchStore">
                        <button wire:click="searchStore" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700">Search</button>
                    </div>

                    @if($searchError)
                        <p class="text-red-500 text-sm">{{ $searchError }}</p>
                    @endif

                    @if($foundStore)
                        <div class="bg-white rounded-xl border p-4 flex items-center gap-4">
                            <img src="{{ $foundStore['logo'] }}" class="w-14 h-14 rounded-lg object-cover" alt="">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="font-bold text-gray-900">{{ $foundStore['name'] }}</p>
                                    @if($foundStore['verified'])
                                        <svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                        </svg>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">Owner: {{ $foundStore['owner'] }}</p>
                                <p class="text-xs text-gray-400">@{{ $foundStore['slug'] }}</p>
                            </div>
                            <button wire:click="linkSellerToConvo"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 font-medium"
                                wire:confirm="Link this seller to the buyer's conversation?">
                                {{ isset($foundStore['linked']) ? '✓ Linked' : 'Link Seller' }}
                            </button>
                        </div>
                    @endif
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        <p class="text-sm">First select a buyer conversation on the left</p>
                    </div>
                @endif
            </div>
        @else
            {{-- Seller Chat Panel --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
                @foreach($sellerMessages as $msg)
                    <div class="flex {{ $msg['is_admin'] ? 'justify-end' : 'justify-start' }} gap-2">
                        @unless($msg['is_admin'])
                            <img src="{{ $msg['sender_avatar'] }}" class="w-7 h-7 rounded-full flex-shrink-0 mt-1" alt="">
                        @endunless
                        <div class="max-w-xs">
                            @unless($msg['is_admin'])<p class="text-xs text-gray-500 mb-1">{{ $msg['sender_name'] }}</p>@endunless
                            <div class="px-3 py-2 rounded-2xl text-sm {{ $msg['is_admin'] ? 'bg-gray-800 text-white' : 'bg-white shadow-sm text-gray-800' }}">
                                {{ $msg['body'] }}
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5 {{ $msg['is_admin'] ? 'text-right' : '' }}">{{ $msg['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="p-3 border-t bg-white">
                <div class="flex gap-2">
                    <input wire:model="sellerMessage" type="text" placeholder="Message seller..."
                        class="flex-1 border rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800"
                        wire:keydown.enter="sendToSeller">
                    <button wire:click="sendToSeller" class="bg-gray-900 text-white rounded-full px-4 py-2 text-sm hover:bg-gray-700">Send</button>
                </div>
            </div>
        @endif
    </div>
</div>
