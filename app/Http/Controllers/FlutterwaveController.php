<?php

namespace App\Http\Controllers;

use App\Models\AdminRevenue;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\StoreVerification;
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
    // Webhook — handles subscription events Flutterwave sends to the server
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

        // Webhook only handles subscription-related events.
        // Order payments are confirmed manually by the admin after receiving BTC.

        return response()->json(['status' => 'ok']);
    }
}
