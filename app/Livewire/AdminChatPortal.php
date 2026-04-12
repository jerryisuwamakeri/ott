<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Services\NotificationService;
use Livewire\Component;

class AdminChatPortal extends Component
{
    // Left panel
    public ?int $activeBuyerConvId = null;
    public string $buyerSearch = '';
    public string $newBuyerMessage = '';

    // Right panel — seller linking
    public string $sellerSearch = '';
    public array $sellerResults = [];
    public ?int $linkedSellerConvId = null;
    public string $newSellerMessage = '';

    // Status + payment
    public string $statusUpdate = '';
    public string $paymentAmount = '';

    public function selectConversation(int $convId): void
    {
        $this->activeBuyerConvId = $convId;
        $this->sellerSearch      = '';
        $this->sellerResults     = [];
        $this->newBuyerMessage   = '';
        $this->newSellerMessage  = '';
        $this->paymentAmount     = '';

        $buyerConv = Conversation::find($convId);
        if ($buyerConv) {
            $seller = Conversation::where('reference_code', $buyerConv->reference_code)
                ->where('type', 'admin_seller')
                ->first();
            $this->linkedSellerConvId = $seller?->id;
            $this->statusUpdate       = $buyerConv->status;
            $this->paymentAmount      = $buyerConv->payment_amount ? (string) $buyerConv->payment_amount : '';

            $buyerConv->messages()
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }
    }

    public function sendBuyerMessage(): void
    {
        $this->validate(['newBuyerMessage' => 'required|string|max:5000']);
        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => trim($this->newBuyerMessage),
        ]);
        $conv->update(['last_message_at' => now()]);
        $this->newBuyerMessage = '';

        try {
            app(NotificationService::class)->notifyNewMessage($msg, $conv);
        } catch (\Throwable $e) {
            \Log::warning('Admin buyer notify failed: ' . $e->getMessage());
        }
    }

    public function sendSellerMessage(): void
    {
        $this->validate(['newSellerMessage' => 'required|string|max:5000']);
        $conv = Conversation::find($this->linkedSellerConvId);
        if (!$conv) return;

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => trim($this->newSellerMessage),
        ]);
        $conv->update(['last_message_at' => now()]);
        $this->newSellerMessage = '';
    }

    public function searchSellers(): void
    {
        if (strlen(trim($this->sellerSearch)) < 2) {
            $this->sellerResults = [];
            return;
        }

        $this->sellerResults = Store::where('name', 'like', '%' . $this->sellerSearch . '%')
            ->orWhere('slug', 'like', '%' . $this->sellerSearch . '%')
            ->with('user')
            ->take(8)
            ->get()
            ->map(fn($s) => [
                'id'   => $s->id,
                'name' => $s->name,
                'slug' => $s->slug,
                'user' => $s->user?->name ?? '—',
            ])
            ->toArray();
    }

    public function linkSeller(int $storeId): void
    {
        $buyerConv = Conversation::find($this->activeBuyerConvId);
        if (!$buyerConv) return;

        $store = Store::with('user')->findOrFail($storeId);

        $sellerConv = Conversation::firstOrCreate(
            ['reference_code' => $buyerConv->reference_code, 'type' => 'admin_seller'],
            [
                'participant_a_id' => $store->user_id,
                'store_id'         => $store->id,
                'product_id'       => $buyerConv->product_id,
                'status'           => 'open',
                'last_message_at'  => now(),
            ]
        );

        $buyerConv->update(['store_id' => $store->id, 'status' => 'awaiting_seller']);
        $this->statusUpdate = 'awaiting_seller';
        $this->linkedSellerConvId = $sellerConv->id;
        $this->sellerSearch       = '';
        $this->sellerResults      = [];

        try {
            app(NotificationService::class)->notifySellerLinked($sellerConv, $store->user);
        } catch (\Throwable $e) {
            \Log::warning('Seller link notify failed: ' . $e->getMessage());
        }
    }

    /**
     * Admin sets the payment amount and notifies buyer to pay.
     * This moves the conversation to awaiting_payment status.
     */
    public function sendPaymentRequest(): void
    {
        $this->validate([
            'paymentAmount' => 'required|numeric|min:0.01|max:999999',
        ]);

        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $amount = (float) $this->paymentAmount;

        $conv->update([
            'status'          => 'awaiting_payment',
            'payment_amount'  => $amount,
            'last_message_at' => now(),
        ]);

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => "✅ Your order has been confirmed! Please pay \${$amount} USD to complete your order. Use the Pay Now button below.",
        ]);

        $this->statusUpdate  = 'awaiting_payment';

        app(NotificationService::class)->notify(
            $conv->buyer,
            'checkout_ready',
            'Order confirmed — please pay!',
            "Your order for " . ($conv->product?->name ?? 'your item') . " is ready. Please pay \${$amount} USD to proceed.",
            route('chat.show', $conv->id)
        );
    }

    public function updateStatus(): void
    {
        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv || !$this->statusUpdate) return;
        $conv->update(['status' => $this->statusUpdate]);
    }

    public function render()
    {
        $buyerConversations = Conversation::with(['buyer', 'product', 'store', 'latestMessage'])
            ->where('type', 'buyer_admin')
            ->when($this->buyerSearch, fn($q) =>
                $q->where(function($sub) {
                    $sub->whereHas('buyer', fn($u) => $u->where('name', 'like', '%'.$this->buyerSearch.'%'))
                        ->orWhereHas('product', fn($p) => $p->where('name', 'like', '%'.$this->buyerSearch.'%'))
                        ->orWhereHas('store', fn($s) => $s->where('name', 'like', '%'.$this->buyerSearch.'%'));
                })
            )
            ->orderByDesc('last_message_at')
            ->get();

        $activeBuyerConv  = $this->activeBuyerConvId
            ? Conversation::with(['buyer', 'product', 'store', 'messages.sender'])->find($this->activeBuyerConvId)
            : null;

        $activeSellerConv = $this->linkedSellerConvId
            ? Conversation::with(['store.user', 'messages.sender'])->find($this->linkedSellerConvId)
            : null;

        return view('livewire.admin-chat-portal', compact(
            'buyerConversations', 'activeBuyerConv', 'activeSellerConv'
        ));
    }
}
