<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\BtcRateService;
use App\Services\NotificationService;
use Livewire\Component;

class AdminChatPortal extends Component
{
    public ?int $activeBuyerConvId = null;
    public string $buyerSearch = '';
    public string $newBuyerMessage = '';
    public string $statusUpdate = '';
    public string $usdAmount = '';    // admin enters USD
    public string $paymentAmount = ''; // BTC amount sent to buyer (calculated)

    public function selectConversation(int $convId): void
    {
        $this->activeBuyerConvId = $convId;
        $this->newBuyerMessage   = '';
        $this->paymentAmount     = '';

        $conv = Conversation::find($convId);
        if ($conv) {
            $this->statusUpdate  = $conv->status;
            $this->usdAmount     = '';
            $this->paymentAmount = $conv->payment_amount ? (string) $conv->payment_amount : '';

            $conv->messages()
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

    /**
     * Admin enters a BTC amount and sends their BTC wallet address to the buyer in chat.
     * The buyer sends BTC manually, then notifies admin. Admin confirms receipt manually.
     */
    public function sendPaymentRequest(): void
    {
        $this->validate([
            'usdAmount' => 'required|numeric|min:0.01|max:999999',
        ]);

        $conv = Conversation::find($this->activeBuyerConvId);
        if (!$conv) return;

        $usd         = (float) $this->usdAmount;
        $btcService  = app(BtcRateService::class);
        $rate        = $btcService->getEffectiveRate();
        $amount      = $rate ? round($usd / $rate, 8) : null;
        $adminWallet = auth()->user()->wallet_btc;

        if (!$amount) {
            $this->addError('usdAmount', 'BTC rate unavailable. Set a custom rate in your profile first.');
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
        $this->usdAmount    = '';

        app(NotificationService::class)->notify(
            $conv->buyer,
            'checkout_ready',
            'Payment details sent!',
            'Your order for ' . ($conv->product?->name ?? 'your item') . ' is confirmed. Check the chat for the BTC payment details.',
            route('chat.show', $conv->id)
        );
    }

    /**
     * Admin manually confirms BTC payment has been received from the buyer.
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

        $btcService  = app(BtcRateService::class);
        $btcRate     = $btcService->getEffectiveRate();
        $isOverride  = $btcService->getOverrideRate() !== null;

        return view('livewire.admin-chat-portal', compact(
            'buyerConversations', 'activeBuyerConv', 'btcRate', 'isOverride'
        ));
    }
}
