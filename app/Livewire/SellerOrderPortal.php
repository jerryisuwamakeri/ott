<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Services\NotificationService;
use Livewire\Component;

class SellerOrderPortal extends Component
{
    public Store $store;
    public ?int $activeOrderId = null;
    public string $newMessage = '';

    public function mount(Store $store): void
    {
        $this->store = $store;
    }

    public function selectOrder(int $convId): void
    {
        $conv = Conversation::where('id', $convId)
            ->where('type', 'admin_seller')
            ->where('store_id', $this->store->id)
            ->first();

        if ($conv) {
            $this->activeOrderId = $convId;
            $this->newMessage    = '';
            // Mark messages read
            $conv->messages()
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }
    }

    public function confirmOrder(): void
    {
        $conv = $this->getActiveOrder();
        if (!$conv) return;

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => '✅ Confirmed — I can fulfill this order. Ready to proceed once payment is received.',
        ]);
        $conv->update(['last_message_at' => now()]);

        app(NotificationService::class)->notifyAdmins(
            'seller_confirmed',
            $this->store->name . ' confirmed the order',
            $this->store->name . ' can fulfill order #' . $conv->reference_code . ' (' . ($conv->product?->name ?? 'item') . ')',
            route('admin.chat.portal')
        );
    }

    public function markDelivered(): void
    {
        $conv = $this->getActiveOrder();
        if (!$conv || $conv->status !== 'payment_confirmed') return;

        $conv->update(['status' => 'completed', 'last_message_at' => now()]);

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => '📦 Order delivered! Thank you for your business. Please confirm receipt.',
        ]);

        // Also mark buyer conv completed
        Conversation::where('reference_code', $conv->reference_code)
            ->where('type', 'buyer_admin')
            ->update(['status' => 'completed', 'last_message_at' => now()]);

        app(NotificationService::class)->notifyAdmins(
            'order_delivered',
            'Order delivered by ' . $this->store->name,
            'Order #' . $conv->reference_code . ' marked delivered. BTC payout due to: ' . ($this->store->payout_btc_address ?: 'no BTC address set'),
            route('admin.chat.portal')
        );
    }

    public function sendMessage(): void
    {
        $this->validate(['newMessage' => 'required|string|max:5000']);

        $conv = $this->getActiveOrder();
        if (!$conv) return;

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => trim($this->newMessage),
        ]);
        $conv->update(['last_message_at' => now()]);
        $this->newMessage = '';
    }

    private function getActiveOrder(): ?Conversation
    {
        if (!$this->activeOrderId) return null;
        return Conversation::where('id', $this->activeOrderId)
            ->where('type', 'admin_seller')
            ->where('store_id', $this->store->id)
            ->first();
    }

    public function render()
    {
        $orders = Conversation::with(['product', 'latestMessage'])
            ->where('type', 'admin_seller')
            ->where('store_id', $this->store->id)
            ->orderByDesc('last_message_at')
            ->get();

        $activeOrder = $this->activeOrderId
            ? Conversation::with(['messages.sender', 'product'])->find($this->activeOrderId)
            : null;

        return view('livewire.seller-order-portal', compact('orders', 'activeOrder'));
    }
}
