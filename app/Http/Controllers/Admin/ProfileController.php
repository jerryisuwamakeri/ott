<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\Order;
use App\Models\StoreSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $admin = auth()->user();

        // Money summary
        $money = [
            'total_revenue'     => AdminRevenue::sum('amount_usd'),
            'this_month'        => AdminRevenue::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->sum('amount_usd'),
            'last_month'        => AdminRevenue::whereMonth('created_at', now()->subMonth()->month)
                                    ->whereYear('created_at', now()->subMonth()->year)
                                    ->sum('amount_usd'),
            'order_fees'        => AdminRevenue::where('source', 'order_fee')->sum('amount_usd'),
            'subscription_fees' => AdminRevenue::whereIn('source', ['store_subscription', 'verification_subscription'])->sum('amount_usd'),
            'pending_payouts'   => Order::where('status', 'completed')->where('seller_paid', false)->sum('seller_payout'),
            'completed_orders'  => Order::where('status', 'completed')->count(),
            'total_orders'      => Order::count(),
        ];

        // Revenue by month (last 12)
        $revenueChart = collect(range(11, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month'   => $date->format('M'),
                'revenue' => (float) AdminRevenue::whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month)
                                ->sum('amount_usd'),
            ];
        });

        // Revenue breakdown by source
        $breakdown = [
            ['label' => 'Order Fees',      'color' => '#f97316', 'amount' => (float) AdminRevenue::where('source', 'order_fee')->sum('amount_usd')],
            ['label' => 'Store Subs',      'color' => '#3b82f6', 'amount' => (float) AdminRevenue::where('source', 'store_subscription')->sum('amount_usd')],
            ['label' => 'Verification',    'color' => '#8b5cf6', 'amount' => (float) AdminRevenue::where('source', 'verification_subscription')->sum('amount_usd')],
        ];

        // Pending seller payouts
        $pendingPayouts = Order::where('status', 'completed')
            ->where('seller_paid', false)
            ->with(['seller.store', 'buyer'])
            ->orderByDesc('created_at')
            ->get();

        // Recent revenue entries
        $recentRevenue = AdminRevenue::with(['order', 'subscription'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Wallet addresses config
        $wallets = [
            'BTC'  => ['field' => 'wallet_btc',  'color' => '#f7931a', 'label' => 'Bitcoin'],
            'USDT' => ['field' => 'wallet_usdt', 'color' => '#26a17b', 'label' => 'Tether USDT'],
            'ETH'  => ['field' => 'wallet_eth',  'color' => '#627eea', 'label' => 'Ethereum'],
            'LTC'  => ['field' => 'wallet_ltc',  'color' => '#b8b8b8', 'label' => 'Litecoin'],
            'BNB'  => ['field' => 'wallet_bnb',  'color' => '#f0b90b', 'label' => 'BNB'],
            'SOL'  => ['field' => 'wallet_sol',  'color' => '#9945ff', 'label' => 'Solana'],
        ];

        return view('admin.profile', compact(
            'admin', 'money', 'revenueChart', 'breakdown',
            'pendingPayouts', 'recentRevenue', 'wallets'
        ));
    }

    public function updateProfile(Request $request)
    {
        $admin = auth()->user();

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', Rule::unique('users')->ignore($admin->id)],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($admin->avatar) Storage::disk('public')->delete($admin->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $admin->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function updateWallets(Request $request)
    {
        $data = $request->validate([
            'wallet_btc'  => ['nullable', 'string', 'max:200'],
            'wallet_usdt' => ['nullable', 'string', 'max:200'],
            'wallet_eth'  => ['nullable', 'string', 'max:200'],
            'wallet_ltc'  => ['nullable', 'string', 'max:200'],
            'wallet_bnb'  => ['nullable', 'string', 'max:200'],
            'wallet_sol'  => ['nullable', 'string', 'max:200'],
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'Wallet addresses saved.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function markSellerPaid(Order $order)
    {
        $order->update(['seller_paid' => true, 'seller_paid_at' => now()]);
        return back()->with('success', "Payout marked as sent for order #{$order->order_number}.");
    }
}
