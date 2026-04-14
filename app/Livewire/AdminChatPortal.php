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
     * Admin sets a BTC payment amount and sends the BTC wallet address to the buyer.
     * The buyer is expected to send BTC manually and notify admin in chat.
     * Admin then confirms receipt by updating the status to payment_confirmed.
     */
    public function sendPaymentRequest(): void
    {
        $this->validate([
            'paymentAmount' => 'required|numeric|min:0.000001|max:999999',
        ]);

        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $amount    = (float) $this->paymentAmount;
        $adminWallet = auth()->user()->wallet_btc;

        $conv->update([
            'status'          => 'awaiting_payment',
            'payment_amount'  => $amount,
            'last_message_at' => now(),
        ]);

        $walletLine = $adminWallet
            ? "\n\nBTC Address: {$adminWallet}"
            : "\n\n(BTC wallet address not set — please update your admin profile)";

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => "✅ Order confirmed! Please send exactly {$amount} BTC to complete your order.{$walletLine}\n\nOnce you have sent the payment, reply here so I can confirm receipt.",
        ]);

        $this->statusUpdate = 'awaiting_payment';

        app(NotificationService::class)->notify(
            $conv->buyer,
            'checkout_ready',
            'Payment details sent!',
            "Your order for " . ($conv->product?->name ?? 'your item') . " is confirmed. Check the chat for the BTC payment address.",
            route('chat.show', $conv->id)
        );
    }

    /**
     * Admin manually confirms that BTC payment has been received.
     */
    public function confirmPaymentReceived(): void
    {
        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $conv->update(['status' => 'payment_confirmed', 'last_message_at' => now()]);
        $this->statusUpdate = 'payment_confirmed';

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => '💰 BTC payment received and confirmed. The seller is being notified to process your order.',
        ]);

        $notif = app(NotificationService::class);

        $notif->notify(
            $conv->buyer, 'payment_confirmed',
            'Payment confirmed!',
            'Your BTC payment for ' . ($conv->product?->name ?? 'your order') . ' has been confirmed. Seller will deliver soon.',
            route('chat.show', $conv->id)
        );

        $notif->notifyAdmins(
            'order_paid',
            'Order payment confirmed',
            'BTC payment confirmed for order #' . $conv->reference_code,
            route('admin.chat.portal')
        );

        $sellerConv = Conversation::where('reference_code', $conv->reference_code)
            ->where('type', 'admin_seller')
            ->first();

        if ($sellerConv) {
            $sellerConv->update(['status' => 'payment_confirmed', 'last_message_at' => now()]);
            Message::create([
                'conversation_id' => $sellerConv->id,
                'sender_id'       => auth()->id(),
                'body'            => '💰 Buyer payment confirmed. Please proceed to deliver: ' . ($conv->product?->name ?? 'the order'),
            ]);
            if ($sellerConv->store?->user) {
                $notif->notify(
                    $sellerConv->store->user, 'seller_deliver',
                    'Payment received — please deliver!',
                    'Payment confirmed for order #' . $conv->reference_code . '. Deliver: ' . ($conv->product?->name ?? 'the order'),
                    route('seller.dashboard')
                );
            }
        }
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
