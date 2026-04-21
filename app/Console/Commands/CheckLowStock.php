<?php

namespace App\Console\Commands;

use App\Models\AppSetting;
use App\Models\AppNotification;
use App\Models\Product;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    protected $signature   = 'products:check-low-stock';
    protected $description = 'Notify sellers about products with low stock';

    public function handle(): void
    {
        $threshold = (int) AppSetting::get('low_stock_threshold', 5);

        $lowStock = Product::with('store.user')
            ->where('is_active', true)
            ->where('in_stock', true)
            ->where('stock', '<=', $threshold)
            ->where('stock', '>', 0)
            ->get();

        $notified = 0;
        foreach ($lowStock as $product) {
            $seller = $product->store?->user;
            if (!$seller) continue;

            // Avoid duplicate notifications (check last 24h)
            $alreadyNotified = AppNotification::where('user_id', $seller->id)
                ->where('type', 'low_stock')
                ->where('data', 'like', "%\"product_id\":{$product->id}%")
                ->where('created_at', '>=', now()->subHours(24))
                ->exists();

            if ($alreadyNotified) continue;

            AppNotification::create([
                'user_id' => $seller->id,
                'type'    => 'low_stock',
                'title'   => 'Low Stock Alert',
                'body'    => "Your product \"{$product->name}\" has only {$product->stock} unit(s) left.",
                'data'    => json_encode(['product_id' => $product->id, 'product_slug' => $product->slug]),
            ]);

            $notified++;
        }

        $this->info("Sent {$notified} low-stock notifications.");
    }
}
