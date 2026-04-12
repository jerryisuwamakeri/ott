<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreCurrencyRequest;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    // ─────────────────────────────────────────────────────────────────────
    // DB Notification helpers
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Create a DB notification for a specific user.
     */
    public function notify(User|int $user, string $type, string $title, string $body, ?string $link = null): AppNotification
    {
        $userId = $user instanceof User ? $user->id : $user;
        return AppNotification::create(compact('userId', 'type', 'title', 'body', 'link') + ['user_id' => $userId]);
    }

    /**
     * Create a DB notification for all admin users.
     */
    public function notifyAdmins(string $type, string $title, string $body, ?string $link = null): void
    {
        User::where('role', 'admin')->each(function (User $admin) use ($type, $title, $body, $link) {
            AppNotification::create([
                'user_id' => $admin->id,
                'type'    => $type,
                'title'   => $title,
                'body'    => $body,
                'link'    => $link,
            ]);
        });
    }

    // ─────────────────────────────────────────────────────────────────────
    // Email + DB notification methods
    // ─────────────────────────────────────────────────────────────────────

    /**
     * Notify all admins when a new order chat is opened.
     */
    public function notifyAdminNewOrder(Conversation $conversation, Product $product): void
    {
        $store = $conversation->store;
        $this->notifyAdmins(
            'new_order',
            'New order: ' . $product->name,
            ($conversation->buyer?->name ?? 'A buyer') . ' ordered ' . $product->name . ($store ? ' from ' . $store->name : ''),
            route('admin.chat.portal')
        );

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->sendMail($admin->email, function ($message) use ($admin, $conversation, $product) {
                $message
                    ->subject('[OTT] New order request from ' . $conversation->buyer->name)
                    ->view('emails.new_order', [
                        'buyerName'   => $conversation->buyer->name,
                        'productName' => $product->name,
                        'price'       => $product->price,
                        'portalUrl'   => route('admin.chat.portal'),
                    ]);
            });
        }
    }

    /**
     * Notify the appropriate recipient when a new message is sent.
     */
    public function notifyNewMessage(Message $message, Conversation $conversation): void
    {
        $recipients = $this->resolveMessageRecipients($message, $conversation);

        foreach ($recipients as $recipient) {
            if (!$recipient || $message->sender_id === $recipient->id) continue;

            $chatUrl = $conversation->type === 'buyer_admin'
                ? route('chat.show', $conversation->id)
                : route('admin.chat.portal');

            $this->sendMail($recipient->email, function ($m) use ($message, $chatUrl) {
                $m->subject('[OTT] New message from ' . $message->sender->name)
                  ->view('emails.new_message', [
                      'senderName'  => $message->sender->name,
                      'messageBody' => $message->body,
                      'chatUrl'     => $chatUrl,
                  ]);
            });
        }
    }

    /**
     * Notify seller when admin links them to a buyer order.
     */
    public function notifySellerLinked(Conversation $conversation, User $seller): void
    {
        $this->notify(
            $seller, 'seller_linked',
            'Admin has an order for you',
            'Admin wants to discuss order for: ' . ($conversation->product?->name ?? 'a product'),
            route('seller.dashboard')
        );

        $this->sendMail($seller->email, function ($m) use ($conversation, $seller) {
            $m->subject('[OTT] Admin wants to discuss an order with you')
              ->view('emails.seller_linked', [
                  'storeName'   => $seller->store?->name ?? $seller->name,
                  'productName' => $conversation->product?->name,
                  'chatUrl'     => route('chat.show', $conversation->id),
              ]);
        });
    }

    /**
     * Notify buyer that their Bitcoin payment has been confirmed.
     */
    public function notifyPaymentConfirmed(User $buyer, string $orderNumber, float $amount = 0, string $productName = '', ?int $conversationId = null): void
    {
        $this->sendMail($buyer->email, function ($m) use ($buyer, $orderNumber, $amount, $productName, $conversationId) {
            $m->subject('[OTT] Payment confirmed for order #' . $orderNumber)
              ->view('emails.payment_confirmed', [
                  'orderNumber' => $orderNumber,
                  'productName' => $productName,
                  'amount'      => $amount,
                  'chatUrl'     => $conversationId ? route('chat.show', $conversationId) : route('chat.my-chats'),
              ]);
        });
    }

    /**
     * Notify seller when their subscription is confirmed.
     */
    public function notifySubscriptionConfirmed(User $seller, StoreSubscription $subscription): void
    {
        $store = $seller->store;
        if (!$store) return;

        $this->sendMail($seller->email, function ($m) use ($seller, $subscription, $store) {
            $m->subject('[OTT] Your ' . $subscription->type . ' subscription is now active')
              ->view('emails.subscription_confirmed', [
                  'storeName'    => $store->name,
                  'type'         => $subscription->type,
                  'amount'       => $subscription->amount_usd ?? config('justinex.' . $subscription->type . '_monthly_fee', 15),
                  'expiresAt'    => $subscription->expires_at->format('F j, Y'),
                  'dashboardUrl' => route('seller.dashboard'),
              ]);
        });
    }

    /**
     * Notify a user that their account has been suspended.
     */
    public function notifyUserSuspended(User $user, string $reason): void
    {
        $this->sendMail($user->email, function ($m) use ($user, $reason) {
            $m->subject('[OTT] Your account has been suspended')
              ->view('emails.account_suspended', [
                  'userName' => $user->name,
                  'reason'   => $reason,
              ]);
        });
    }

    /**
     * Notify a user that their account has been reactivated.
     */
    public function notifyUserActivated(User $user): void
    {
        $this->sendMail($user->email, function ($m) use ($user) {
            $m->subject('[OTT] Your account has been reactivated')
              ->view('emails.account_activated', [
                  'userName'    => $user->name,
                  'dashboardUrl' => url('/dashboard'),
              ]);
        });
    }

    /**
     * Notify all admins when a seller submits a currency change request.
     */
    public function notifyCurrencyRequestSubmitted(Store $store, StoreCurrencyRequest $currencyRequest): void
    {
        $admins = User::where('role', 'admin')->get();
        $adminUrl = route('admin.currencies.index');

        foreach ($admins as $admin) {
            $this->sendMail($admin->email, function ($m) use ($store, $currencyRequest, $adminUrl) {
                $m->subject('[OTT] Currency change request from ' . $store->name)
                  ->view('emails.currency_request_submitted', [
                      'storeName'           => $store->name,
                      'currentCurrencies'   => $currencyRequest->current_currencies ?? ['BTC'],
                      'requestedCurrencies' => $currencyRequest->requested_currencies,
                      'adminUrl'            => $adminUrl,
                  ]);
            });
        }
    }

    /**
     * Notify seller when admin approves or rejects their currency request.
     */
    public function notifyCurrencyRequestReviewed(User $seller, StoreCurrencyRequest $currencyRequest, string $decision): void
    {
        $this->sendMail($seller->email, function ($m) use ($seller, $currencyRequest, $decision) {
            $m->subject('[OTT] Your currency request has been ' . $decision)
              ->view('emails.currency_request_reviewed', [
                  'sellerName'          => $seller->name,
                  'storeName'           => $currencyRequest->store->name,
                  'requestedCurrencies' => $currencyRequest->requested_currencies,
                  'decision'            => $decision,
                  'adminNote'           => $currencyRequest->admin_note,
                  'dashboardUrl'        => route('seller.dashboard'),
              ]);
        });
    }

    /**
     * Core email dispatch — catches and logs any failure.
     */
    protected function sendMail(string $toEmail, callable $builder): void
    {
        try {
            Mail::to($toEmail)->send(new \App\Mail\GenericMail($builder));
        } catch (\Exception $e) {
            Log::error('[NotificationService] Email failed to ' . $toEmail . ': ' . $e->getMessage());
        }
    }

    protected function resolveMessageRecipients(Message $message, Conversation $conversation): array
    {
        if ($conversation->type === 'buyer_admin') {
            if ($message->sender_id === $conversation->participant_a_id) {
                return User::where('role', 'admin')->get()->all();
            }
            return [$conversation->buyer];
        }

        if ($conversation->type === 'admin_seller') {
            $sender = User::find($message->sender_id);
            if ($sender?->isAdmin()) {
                return [$conversation->buyer]; // seller in admin_seller is participant_a
            }
            return User::where('role', 'admin')->get()->all();
        }

        return [];
    }
}
