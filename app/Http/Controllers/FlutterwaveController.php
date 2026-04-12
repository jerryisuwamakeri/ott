<?php

namespace App\Http\Controllers;

use App\Models\AdminRevenue;
use App\Models\AppNotification;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\StoreVerification;
use App\Models\User;
use App\Services\FlutterwaveService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FlutterwaveController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────────
    // Subscription payment callback (called from frontend after FLW checkout)
    // ─────────────────────────────────────────────────────────────────────────
    public function verifySubscription(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|integer',
            'tx_ref'         => 'required|string',
            'store_id'       => 'required|integer',
            'type'           => 'required|in:store,verification',
            'plan'           => 'required|string',
        ]);

        $store = Store::where('id', $data['store_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Check for duplicate processing
        if (StoreSubscription::where('flw_tx_id', $data['transaction_id'])->exists()) {
            return response()->json(['success' => true, 'message' => 'Already processed']);
        }

        $flw    = app(FlutterwaveService::class);
        $txData = $flw->verifyTransaction($data['transaction_id']);

        if (!$txData) {
            return response()->json(['success' => false, 'message' => 'Payment could not be verified. Contact support with ref: ' . $data['tx_ref']], 422);
        }

        $plans    = config('justinex.plans');
        $planInfo = $plans[$data['type']][$data['plan']] ?? null;
        if (!$planInfo) {
            return response()->json(['success' => false, 'message' => 'Invalid plan'], 422);
        }

        $months = $planInfo['months'];

        $sub = StoreSubscription::create([
            'store_id'       => $store->id,
            'user_id'        => auth()->id(),
            'type'           => $data['type'],
            'amount'         => $txData['amount'],
            'status'         => 'active',
            'payment_ref'    => $txData['flw_ref'] ?? $data['tx_ref'],
            'payment_method' => 'flutterwave',
            'plan'           => $data['plan'],
            'flw_tx_id'      => (string) $data['transaction_id'],
            'starts_at'      => now(),
            'expires_at'     => now()->addMonths($months),
        ]);

        if ($data['type'] === 'store') {
            $store->update(['is_active' => true]);
        } else {
            StoreVerification::updateOrCreate(
                ['store_id' => $store->id],
                ['granted_by' => null, 'type' => 'paid', 'is_active' => true, 'granted_at' => now()]
            );
            $store->update([
                'is_verified'       => true,
                'verification_type' => 'paid',
                'verified_at'       => now(),
            ]);
        }

        AdminRevenue::create([
            'subscription_id' => $sub->id,
            'source'          => $data['type'] === 'store' ? 'store_subscription' : 'verification_subscription',
            'amount_usd'      => $txData['amount'],
            'description'     => 'Auto-confirmed via Flutterwave for store: ' . $store->name,
        ]);

        $notifTitle = $data['type'] === 'store' ? 'Store activated!' : 'Verification badge activated!';
        $notifBody  = $data['type'] === 'store'
            ? 'Your store is now live. Start adding products and sharing your link!'
            : 'Your verified badge is now active and visible on your store.';

        app(NotificationService::class)->notify(
            auth()->user(), $data['type'] === 'store' ? 'subscription_active' : 'verification_active',
            $notifTitle, $notifBody, route('seller.dashboard')
        );

        return response()->json(['success' => true, 'message' => $notifTitle]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Order payment callback (buyer pays via FLW inline checkout)
    // ─────────────────────────────────────────────────────────────────────────
    public function verifyOrderPayment(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|integer',
            'tx_ref'         => 'required|string',
            'conv_ref'       => 'required|string',
        ]);

        $conv = Conversation::where('reference_code', $data['conv_ref'])
            ->where('type', 'buyer_admin')
            ->where('participant_a_id', auth()->id())
            ->firstOrFail();

        // Idempotency check
        if ($conv->status === 'payment_confirmed' || $conv->flw_tx_id) {
            return response()->json(['success' => true, 'message' => 'Already confirmed']);
        }

        $flw    = app(FlutterwaveService::class);
        $txData = $flw->verifyTransaction($data['transaction_id']);

        if (!$txData) {
            return response()->json(['success' => false, 'message' => 'Payment could not be verified. Contact support with ref: ' . $data['tx_ref']], 422);
        }

        $conv->update([
            'status'          => 'payment_confirmed',
            'flw_tx_ref'      => $data['tx_ref'],
            'flw_tx_id'       => (string) $data['transaction_id'],
            'last_message_at' => now(),
        ]);

        // System message for buyer
        Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => auth()->id(),
            'body'            => '💳 Payment of $' . number_format($txData['amount'], 2) . ' USD confirmed! The seller is being notified to process your order.',
        ]);

        $notif = app(NotificationService::class);

        // Notify buyer
        $notif->notify(
            auth()->user(), 'payment_confirmed',
            'Payment confirmed!',
            'Your payment for ' . ($conv->product?->name ?? 'your order') . ' has been confirmed. Seller will deliver soon.',
            route('chat.show', $conv->id)
        );

        // Notify admins
        $notif->notifyAdmins(
            'order_paid',
            'Order payment confirmed',
            'Payment confirmed for order #' . $conv->reference_code . ' (' . ($conv->buyer?->name ?? '') . ')',
            route('admin.chat.portal')
        );

        // Find linked seller conversation and notify seller
        $sellerConv = Conversation::where('reference_code', $conv->reference_code)
            ->where('type', 'admin_seller')
            ->first();

        if ($sellerConv) {
            $sellerConv->update(['status' => 'payment_confirmed', 'last_message_at' => now()]);
            $adminId = User::where('role', 'admin')->value('id') ?? auth()->id();
            Message::create([
                'conversation_id' => $sellerConv->id,
                'sender_id'       => $adminId,
                'body'            => '💰 Buyer payment confirmed ($' . number_format($txData['amount'], 2) . ' USD). Please proceed to deliver: ' . ($conv->product?->name ?? 'the order'),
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

        return response()->json(['success' => true]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Webhook (backup — handles events Flutterwave sends to your server)
    // ─────────────────────────────────────────────────────────────────────────
    public function webhook(Request $request)
    {
        $hash = $request->header('verif-hash');

        if (!app(FlutterwaveService::class)->verifyWebhookHash($hash)) {
            Log::warning('FLW webhook: invalid hash');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $payload = $request->all();
        Log::info('FLW Webhook received', ['event' => $payload['event'] ?? null, 'tx_ref' => $payload['data']['tx_ref'] ?? null]);

        if (($payload['event'] ?? '') === 'charge.completed' && ($payload['data']['status'] ?? '') === 'successful') {
            $txRef = $payload['data']['tx_ref'] ?? '';

            if (str_starts_with($txRef, 'ORD-')) {
                // e.g. ORD-REFCODE123-1713..
                preg_match('/^ORD-([A-Z0-9]+)-\d+$/', $txRef, $matches);
                $convRef = $matches[1] ?? null;

                if ($convRef) {
                    $conv = Conversation::where('reference_code', $convRef)
                        ->where('type', 'buyer_admin')
                        ->where('status', 'awaiting_payment')
                        ->first();

                    if ($conv && !$conv->flw_tx_id) {
                        $conv->update([
                            'status'          => 'payment_confirmed',
                            'flw_tx_ref'      => $txRef,
                            'flw_tx_id'       => (string) ($payload['data']['id'] ?? ''),
                            'last_message_at' => now(),
                        ]);

                        $notif   = app(NotificationService::class);
                        $adminId = User::where('role', 'admin')->value('id');

                        if ($adminId) {
                            Message::create([
                                'conversation_id' => $conv->id,
                                'sender_id'       => $adminId,
                                'body'            => '💳 Payment confirmed via Flutterwave. Seller has been notified.',
                            ]);
                        }

                        $notif->notifyAdmins('order_paid', 'Order payment confirmed (webhook)',
                            'Payment confirmed for order #' . $conv->reference_code, route('admin.chat.portal'));

                        $sellerConv = Conversation::where('reference_code', $conv->reference_code)
                            ->where('type', 'admin_seller')->first();
                        if ($sellerConv?->store?->user) {
                            $sellerConv->update(['status' => 'payment_confirmed', 'last_message_at' => now()]);
                            $notif->notify($sellerConv->store->user, 'seller_deliver',
                                'Payment received — please deliver!',
                                'Deliver order #' . $conv->reference_code . ': ' . ($conv->product?->name ?? 'order'),
                                route('seller.dashboard'));
                        }
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
