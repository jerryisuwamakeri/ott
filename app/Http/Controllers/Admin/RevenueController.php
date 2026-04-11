<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\BitcoinTransaction;
use App\Models\Order;
use App\Models\StoreSubscription;

class RevenueController extends Controller
{
    public function index()
    {
        $revenues = AdminRevenue::with(['order', 'subscription'])
            ->orderByDesc('created_at')
            ->paginate(30);

        $summary = [
            'total'         => AdminRevenue::sum('amount_usd'),
            'order_fees'    => AdminRevenue::where('source', 'order_fee')->sum('amount_usd'),
            'subscriptions' => AdminRevenue::whereIn('source', ['store_subscription', 'verification_subscription'])->sum('amount_usd'),
            'this_month'    => AdminRevenue::whereMonth('created_at', now()->month)->sum('amount_usd'),
        ];

        $pendingPayouts = Order::where('status', 'completed')
            ->where('seller_paid', false)
            ->with(['seller', 'buyer'])
            ->get();

        return view('admin.revenue.index', compact('revenues', 'summary', 'pendingPayouts'));
    }

    public function markSellerPaid(Order $order)
    {
        $order->update(['seller_paid' => true, 'seller_paid_at' => now()]);
        return back()->with('success', "Seller marked as paid for order {$order->order_number}.");
    }
}
