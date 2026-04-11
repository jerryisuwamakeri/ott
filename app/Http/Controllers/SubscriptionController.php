<?php

namespace App\Http\Controllers;

use App\Models\AdminRevenue;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\StoreVerification;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    protected float $storeFee;
    protected float $verificationFee;
    protected string $adminWallet;

    public function __construct()
    {
        $this->storeFee        = (float) config('justinex.store_monthly_fee', 15);
        $this->verificationFee = (float) config('justinex.verification_monthly_fee', 10);
        $this->adminWallet     = config('justinex.admin_btc_wallet', '');
    }

    /**
     * Store subscription payment page.
     */
    public function storeSubscription(Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);
        return view('subscription.store', [
            'store'        => $store,
            'fee'          => $this->storeFee,
            'admin_wallet' => $this->adminWallet,
            'type'         => 'store',
        ]);
    }

    /**
     * Verification badge subscription payment page.
     */
    public function verificationSubscription(Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);
        return view('subscription.verification', [
            'store'        => $store,
            'fee'          => $this->verificationFee,
            'admin_wallet' => $this->adminWallet,
            'type'         => 'verification',
        ]);
    }

    /**
     * Buyer submits BTC transaction hash as proof of payment.
     */
    public function submitPayment(Request $request, Store $store)
    {
        abort_if($store->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'type'       => 'required|in:store,verification',
            'btc_tx_hash'=> 'required|string|max:200',
            'btc_amount' => 'required|numeric|min:0.000001',
        ]);

        $amount = $data['type'] === 'store' ? $this->storeFee : $this->verificationFee;

        $sub = StoreSubscription::create([
            'store_id'    => $store->id,
            'user_id'     => auth()->id(),
            'type'        => $data['type'],
            'amount'      => $amount,
            'status'      => 'pending', // admin confirms manually
            'btc_tx_hash' => $data['btc_tx_hash'],
            'btc_amount'  => $data['btc_amount'],
        ]);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Payment submitted! The admin will verify your transaction and activate your subscription shortly.');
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
            'btc_amount'      => $subscription->btc_amount,
            'description'     => "Subscription confirmed for store: {$store->name}",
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
