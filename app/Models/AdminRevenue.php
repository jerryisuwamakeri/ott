<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminRevenue extends Model
{
    protected $fillable = [
        'order_id', 'subscription_id', 'source',
        'amount_usd', 'btc_amount', 'description',
    ];

    protected $casts = [
        'amount_usd' => 'decimal:2',
        'btc_amount' => 'decimal:8',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function subscription() { return $this->belongsTo(StoreSubscription::class); }
}
