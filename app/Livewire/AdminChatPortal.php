<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\BtcRateService;
use App\Services\NotificationService;
use Livewire\Component;

class AdminChatPortal extends Component
{
    // Tabs (mobile) / active center panel (desktop)
    public string $tab = 'buyers';
    public string $activePanel = 'buyer'; // 'buyer' | 'seller'

    // Buyer side
    public ?int $activeBuyerConvId = null;
    public string $buyerSearch = '';
    public string $newBuyerMessage = '';
    public string $statusUpdate = '';
    public string $paymentAmount = '';
    public string $usdAmount = '';

    // Seller side
    public ?int $activeSellerConvId = null;
    public string $sellerSearch = '';

    public function mount(): void
    {
        // Pre-select conversation when arriving from the "Message" button on users page
        if ($tab = request('tab')) {
            $this->tab = in_array($tab, ['buyers', 'sellers']) ? $tab : 'buyers';
        }

        if ($convId = request()->integer('conv')) {
            $conv = Conversation::find($convId);
            if ($conv) {
                if ($conv->type === 'seller_admin') {
                    $this->tab = 'sellers';
                    $this->selectSellerConversation($convId);
                } else {
                    $this->tab = 'buyers';
                    $this->selectConversation($convId);
                }
            }
        }
    }

    public function switchTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function selectConversation(int $convId): void
    {
        $this->activeBuyerConvId = $convId;
        $this->activePanel       = 'buyer';
        $this->newBuyerMessage   = '';
        $this->paymentAmount     = '';
        $this->usdAmount         = '';

        $conv = Conversation::find($convId);
        if ($conv) {
            $this->statusUpdate  = $conv->status;
            $this->paymentAmount = $conv->payment_amount ? (string) $conv->payment_amount : '';

            $conv->messages()
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }
    }

    public function selectSellerConversation(int $convId): void
    {
        $this->activeSellerConvId = $convId;
        $this->activePanel        = 'seller';

        $conv = Conversation::find($convId);
        if ($conv) {
            $conv->messages()
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }
    }

    public function sendBuyerMessage(string $text): void
    {
        $text = trim($text);
        if ($text === '') return;

        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => $text,
        ]);
        $conv->update(['last_message_at' => now()]);

        try {
            app(NotificationService::class)->notifyNewMessage($msg, $conv);
        } catch (\Throwable $e) {
            \Log::warning('Admin buyer notify failed: ' . $e->getMessage());
        }
    }

    public function sendSellerMessage(string $text): void
    {
        $text = trim($text);
        if ($text === '') return;

        $conv = Conversation::find($this->activeSellerConvId);
        if (!$conv) return;

        $msg = Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => $text,
        ]);
        $conv->update(['last_message_at' => now()]);

        try {
            app(NotificationService::class)->notifyNewMessage($msg, $conv);
        } catch (\Throwable $e) {
            \Log::warning('Admin seller notify failed: ' . $e->getMessage());
        }
    }

    public function sendPaymentRequest(float $usd): void
    {
        if ($usd <= 0 || $usd > 999999) return;

        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;
        $btcService  = app(BtcRateService::class);
        $rate        = $btcService->getEffectiveRate();
        $amount      = $rate ? round($usd / $rate, 8) : null;
        $adminWallet = auth()->user()->wallet_btc;

        if (!$amount) {
            $this->addError('paymentRequest', 'BTC rate unavailable. Set a custom rate in your profile first.');
            return;
        }

        $conv->update([
            'status'          => 'awaiting_payment',
            'payment_amount'  => $amount,
            'last_message_at' => now(),
        ]);

        $walletLine = $adminWallet
            ? "\n\nBTC Address: {$adminWallet}"
            : "\n\n(BTC wallet address not configured — contact admin for address)";

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => "✅ Order confirmed!\n\nAmount: \${$usd} USD = {$amount} BTC\n\nPlease send exactly {$amount} BTC to complete your order.{$walletLine}\n\nOnce sent, reply here and I will confirm receipt.",
        ]);

        $this->statusUpdate = 'awaiting_payment';

        app(NotificationService::class)->notify(
            $conv->buyer,
            'checkout_ready',
            'Payment details sent!',
            'Your order for ' . ($conv->product?->name ?? 'your item') . ' is confirmed. Check the chat for the BTC payment details.',
            route('chat.show', $conv->id)
        );
    }

    public function confirmPaymentReceived(): void
    {
        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $conv->update(['status' => 'payment_confirmed', 'last_message_at' => now()]);
        $this->statusUpdate = 'payment_confirmed';

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => '💰 BTC payment received and confirmed. Your order is now being processed.',
        ]);

        app(NotificationService::class)->notify(
            $conv->buyer,
            'payment_confirmed',
            'Payment confirmed!',
            'Your BTC payment for ' . ($conv->product?->name ?? 'your order') . ' has been confirmed.',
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
                $q->where(function ($sub) {
                    $sub->whereHas('buyer', fn($u) => $u->where('name', 'like', '%' . $this->buyerSearch . '%'))
                        ->orWhereHas('product', fn($p) => $p->where('name', 'like', '%' . $this->buyerSearch . '%'));
                })
            )
            ->orderByDesc('last_message_at')
            ->get();

        $activeBuyerConv = $this->activeBuyerConvId
            ? Conversation::with(['buyer', 'product', 'store', 'messages.sender'])->find($this->activeBuyerConvId)
            : null;

        $sellerConversations = Conversation::with(['buyer', 'latestMessage'])
            ->where('type', 'seller_admin')
            ->when($this->sellerSearch, fn($q) =>
                $q->whereHas('buyer', fn($u) =>
                    $u->where('name', 'like', '%' . $this->sellerSearch . '%')
                      ->orWhere('email', 'like', '%' . $this->sellerSearch . '%')
                      ->orWhere('username', 'like', '%' . $this->sellerSearch . '%')
                )
            )
            ->orderByDesc('last_message_at')
            ->get();

        $activeSellerConv = $this->activeSellerConvId
            ? Conversation::with(['buyer', 'messages.sender'])->find($this->activeSellerConvId)
            : null;

        $btcService  = app(BtcRateService::class);
        $btcRate     = $btcService->getEffectiveRate();
        $isOverride  = $btcService->getOverrideRate() !== null;

        // Unread counts for tab badges
        $buyerUnread  = Conversation::where('type', 'buyer_admin')
            ->whereHas('messages', fn($q) => $q->where('sender_id', '!=', auth()->id())->where('is_read', false))
            ->count();
        $sellerUnread = Conversation::where('type', 'seller_admin')
            ->whereHas('messages', fn($q) => $q->where('sender_id', '!=', auth()->id())->where('is_read', false))
            ->count();

        return view('livewire.admin-chat-portal', compact(
            'buyerConversations', 'activeBuyerConv',
            'sellerConversations', 'activeSellerConv',
            'btcRate', 'isOverride',
            'buyerUnread', 'sellerUnread'
        ));
    }
}
