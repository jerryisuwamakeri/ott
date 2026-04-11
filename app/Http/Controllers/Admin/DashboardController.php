<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'        => User::where('role', '!=', 'admin')->count(),
            'total_buyers'       => User::where('role', 'buyer')->count(),
            'total_sellers'      => User::where('role', 'seller')->count(),
            'total_stores'       => Store::count(),
            'active_stores'      => Store::where('is_active', true)->count(),
            'verified_stores'    => Store::where('is_verified', true)->count(),
            'open_conversations' => Conversation::whereIn('status', ['open', 'in_progress', 'awaiting_payment'])->count(),
            'pending_orders'     => Order::whereIn('status', ['pending', 'awaiting_payment', 'payment_received'])->count(),
            'total_revenue_usd'  => AdminRevenue::sum('amount_usd'),
            'monthly_revenue'    => AdminRevenue::whereMonth('created_at', now()->month)->sum('amount_usd'),
            'pending_subs'       => StoreSubscription::where('status', 'pending')->count(),
        ];

        // Revenue last 6 months
        $revenueChart = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month'   => $date->format('M'),
                'revenue' => AdminRevenue::whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month)
                                ->sum('amount_usd'),
            ];
        });

        // New users last 6 months
        $usersChart = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month' => $date->format('M'),
                'count' => User::where('role', '!=', 'admin')
                                ->whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month)
                                ->count(),
            ];
        });

        $recentConversations = Conversation::with(['buyer', 'seller', 'product'])
            ->whereIn('status', ['open', 'in_progress', 'awaiting_payment', 'awaiting_seller'])
            ->orderByDesc('last_message_at')
            ->take(8)
            ->get();

        $recentOrders = Order::with(['buyer', 'seller', 'product'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $topStores = Store::withCount('products')
            ->where('is_active', true)
            ->orderByDesc('products_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueChart', 'usersChart',
            'recentConversations', 'recentOrders', 'topStores'
        ));
    }
}
