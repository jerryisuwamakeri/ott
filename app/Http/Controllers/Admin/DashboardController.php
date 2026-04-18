<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\Conversation;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();

        $stats = [
            'total_users'               => User::where('role', '!=', 'admin')->count(),
            'total_buyers'              => User::where('role', 'buyer')->count(),
            'total_sellers'             => User::where('role', 'seller')->count(),
            'suspended_users'           => User::where('is_active', false)->where('role', '!=', 'admin')->count(),
            'new_users_today'           => User::where('role', '!=', 'admin')->whereDate('created_at', today())->count(),
            'new_users_this_week'       => User::where('role', '!=', 'admin')->whereBetween('created_at', [$now->startOfWeek(), $now->copy()->endOfWeek()])->count(),

            'total_stores'              => Store::count(),
            'active_stores'             => Store::where('is_active', true)->count(),
            'verified_stores'           => Store::where('is_verified', true)->count(),

            'open_conversations'        => Conversation::whereIn('status', ['open', 'in_progress', 'awaiting_payment', 'awaiting_seller'])->count(),

            'total_revenue_usd'         => AdminRevenue::sum('amount_usd'),
            'monthly_revenue'           => AdminRevenue::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->sum('amount_usd'),
            'revenue_store_subs'        => AdminRevenue::where('source', 'store_subscription')->sum('amount_usd'),
            'revenue_verification_subs' => AdminRevenue::where('source', 'verification_subscription')->sum('amount_usd'),
            'revenue_order_fees'        => AdminRevenue::where('source', 'order_fee')->sum('amount_usd'),

            'pending_subs'              => StoreSubscription::where('status', 'pending')->count(),
            'active_store_subs'         => StoreSubscription::where('type', 'store')->where('status', 'active')->where('expires_at', '>', $now)->count(),
            'active_verification_subs'  => StoreSubscription::where('type', 'verification')->where('status', 'active')->where('expires_at', '>', $now)->count(),
            'active_subs'               => StoreSubscription::where('status', 'active')->where('expires_at', '>', $now)->count(),
            'expiring_soon'             => StoreSubscription::where('status', 'active')->whereBetween('expires_at', [$now, $now->copy()->addDays(7)])->count(),
        ];

        // Revenue last 6 months — store subs + verification subs stacked
        $revenueChart = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month'        => $date->format('M y'),
                'store_subs'   => AdminRevenue::where('source', 'store_subscription')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
                'verify_subs'  => AdminRevenue::where('source', 'verification_subscription')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
                'order_fees'   => AdminRevenue::where('source', 'order_fee')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
            ];
        });

        // New users last 6 months — buyers vs sellers
        $usersChart = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month'   => $date->format('M y'),
                'buyers'  => User::where('role', 'buyer')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
                'sellers' => User::where('role', 'seller')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
        });

        $recentConversations = Conversation::with(['buyer', 'product'])
            ->whereIn('status', ['open', 'in_progress', 'awaiting_payment', 'awaiting_seller'])
            ->orderByDesc('last_message_at')
            ->take(7)
            ->get();

        $topStores = Store::withCount('products')
            ->where('is_active', true)
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        $recentRevenue = AdminRevenue::orderByDesc('created_at')->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueChart', 'usersChart',
            'recentConversations', 'topStores', 'recentRevenue'
        ));
    }
}
