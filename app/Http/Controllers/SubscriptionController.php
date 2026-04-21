<?php

namespace App\Http\Controllers;

use App\Models\AdminRevenue;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\StoreVerification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubscriptionController extends Controller
{
    // Flutterwave plan definitions
    const STORE_PLAN = [
        'label'  => 'Store Activation',
        'amount' => 2.50,
        'link'   => 'https://flutterwave.com/pay/h3sawlkfgbpb',
        'plan'   => '1month',
    ];

    const VERIFICATION_PLANS = [
        '1month' => [
            'label'    => '1 Month',
            'amount'   => 7.50,
            'link'     => 'https://flutterwave.com/pay/njislbgjnnh9',
            'discount' => null,
        ],
        '6months' => [
            'label'    => '6 Months',
            'amount'   => 34.65,
            'link'     => 'https://flutterwave.com/pay/qpqtqumc2epa',
            'discount' => 23,
        ],
        '1year' => [
            'label'    => '1 Year',
            'amount'   => 63.00,
            'link'     => 'https://flutterwave.com/pay/ftgwfvmcaul3',
            'discount' => 30,
        ],
    ];

    public function storeSubscription(Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);
        return view('subscription.store', [
            'store' => $store,
            'plan'  => self::STORE_PLAN,
        ]);
    }

    public function verificationSubscription(Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);
        return view('subscription.verification', [
            'store' => $store,
            'plans' => self::VERIFICATION_PLANS,
        ]);
    }

    public function submitPayment(Request $request, Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'type'          => 'required|in:store,verification',
            'plan'          => 'nullable|in:1month,6months,1year',
            'payment_ref'   => 'nullable|string|max:200',
            'payment_proof' => 'required|image|max:15360',
        ]);

        // Determine amount based on type + plan
        if ($data['type'] === 'store') {
            $amount = self::STORE_PLAN['amount'];
            $plan   = '1month';
        } else {
            $planKey = $data['plan'] ?? '1month';
            $amount  = self::VERIFICATION_PLANS[$planKey]['amount'];
            $plan    = $planKey;
        }

        $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');

        StoreSubscription::create([
            'store_id'       => $store->id,
            'user_id'        => auth()->id(),
            'type'           => $data['type'],
            'amount'         => $amount,
            'status'         => 'pending',
            'payment_ref'    => $data['payment_ref'] ?? null,
            'payment_method' => 'flutterwave',
            'plan'           => $plan,
            'payment_proof'  => $proofPath,
        ]);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Payment proof submitted! Admin will verify and activate your subscription shortly.');
    }

    /**
     * Admin confirms a subscription payment.
     */
    public function adminConfirm(Request $request, StoreSubscription $subscription)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $subscription->update([
            'status'     => 'active',
            'starts_at'  => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $store = $subscription->store;

        if ($subscription->type === 'store') {
            $store->update(['is_active' => true]);
        } elseif ($subscription->type === 'verification') {
            // Grant paid verification
            StoreVerification::create([
                'store_id'   => $store->id,
                'granted_by' => auth()->id(),
                'type'       => 'paid',
                'is_active'  => true,
                'granted_at' => now(),
            ]);
            $store->update([
                'is_verified'       => true,
                'verification_type' => 'paid',
                'verified_at'       => now(),
            ]);
        }

        // Log revenue
        AdminRevenue::create([
            'subscription_id' => $subscription->id,
            'source'          => $subscription->type === 'store' ? 'store_subscription' : 'verification_subscription',
            'amount_usd'      => $subscription->amount,
            'description'     => "Subscription confirmed for store: {$store->name}",
        ]);

        ActivityLogger::subscription('confirmed', "Confirmed {$subscription->type} subscription for store \"{$store->name}\" (\${$subscription->amount})", $subscription, [
            'type'   => $subscription->type,
            'amount' => $subscription->amount,
            'store'  => $store->name,
        ]);

        return back()->with('success', 'Subscription activated!');
    }

    /**
     * List pending subscriptions for admin review.
     */
    public function adminPending()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $pending = StoreSubscription::with(['store', 'user'])
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();
        return view('admin.subscriptions.pending', compact('pending'));
    }
}
