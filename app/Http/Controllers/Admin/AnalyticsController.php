<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\Store;
use App\Models\StoreSubscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Revenue last 12 months
        $revenueChart = collect(range(11, 0))->map(function ($mo) {
            $date = now()->subMonths($mo);
            return [
                'month'       => $date->format('M y'),
                'store_subs'  => AdminRevenue::where('source', 'store_subscription')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
                'verify_subs' => AdminRevenue::where('source', 'verification_subscription')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
                'order_fees'  => AdminRevenue::where('source', 'order_fee')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->sum('amount_usd'),
            ];
        });

        // Users last 12 months
        $usersChart = collect(range(11, 0))->map(function ($mo) {
            $date = now()->subMonths($mo);
            return [
                'month'   => $date->format('M y'),
                'buyers'  => User::where('role', 'buyer')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
                'sellers' => User::where('role', 'seller')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
        });

        // Revenue forecasting — linear regression on last 3 months
        $lastThree  = collect(range(2, 0))->map(fn($mo) => AdminRevenue::whereYear('created_at', now()->subMonths($mo)->year)->whereMonth('created_at', now()->subMonths($mo)->month)->sum('amount_usd'))->values();
        $avgGrowth  = $lastThree->count() > 1 ? ($lastThree->last() - $lastThree->first()) / max($lastThree->count() - 1, 1) : 0;
        $forecast   = collect(range(1, 3))->map(fn($i) => [
            'month'  => now()->addMonths($i)->format('M y'),
            'amount' => max(0, round($lastThree->last() + ($avgGrowth * $i), 2)),
        ]);

        // Top stores by activity
        $topStores = Store::with('user')
            ->withCount(['products', 'followers', 'reviews'])
            ->where('is_active', true)
            ->orderByDesc('products_count')
            ->take(10)
            ->get();

        // Subscription breakdown
        $subBreakdown = [
            'active_store'   => StoreSubscription::where('type', 'store')->where('status', 'active')->where('expires_at', '>', now())->count(),
            'active_verify'  => StoreSubscription::where('type', 'verification')->where('status', 'active')->where('expires_at', '>', now())->count(),
            'expiring_7d'    => StoreSubscription::where('status', 'active')->whereBetween('expires_at', [now(), now()->addDays(7)])->count(),
            'expiring_30d'   => StoreSubscription::where('status', 'active')->whereBetween('expires_at', [now(), now()->addDays(30)])->count(),
        ];

        return view('admin.analytics.index', compact('revenueChart', 'usersChart', 'forecast', 'topStores', 'subBreakdown'));
    }
}
