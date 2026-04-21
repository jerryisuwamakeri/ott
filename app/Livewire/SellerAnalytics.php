<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Product;
use Livewire\Component;

class SellerAnalytics extends Component
{
    public string $period = '30';

    public function render()
    {
        $store = auth()->user()->store;
        if (!$store) return view('livewire.seller-analytics', ['store' => null]);

        $days  = (int) $this->period;
        $from  = now()->subDays($days);

        // Orders per day
        $ordersChart = collect(range($days - 1, 0))->map(function ($d) use ($store) {
            $date = now()->subDays($d);
            return [
                'date'  => $date->format('M j'),
                'count' => Conversation::where('store_id', $store->id)->where('type', 'buyer_admin')->whereDate('created_at', $date)->count(),
            ];
        });

        $stats = [
            'total_orders'     => Conversation::where('store_id', $store->id)->where('type', 'buyer_admin')->count(),
            'orders_period'    => Conversation::where('store_id', $store->id)->where('type', 'buyer_admin')->where('created_at', '>=', $from)->count(),
            'completed_orders' => Conversation::where('store_id', $store->id)->where('type', 'buyer_admin')->whereIn('status', ['completed', 'released'])->count(),
            'total_products'   => $store->products()->count(),
            'active_products'  => $store->products()->where('is_active', true)->count(),
            'out_of_stock'     => $store->products()->where('in_stock', false)->count(),
            'total_followers'  => $store->followers()->count(),
            'avg_rating'       => $store->average_rating,
            'total_reviews'    => $store->reviews_count,
        ];

        $topProducts = $store->products()
            ->where('is_active', true)
            ->orderByDesc('views')
            ->take(5)
            ->get();

        return view('livewire.seller-analytics', compact('store', 'stats', 'ordersChart', 'topProducts'));
    }
}
