<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BitcoinTransaction extends Model
{
    protected $fillable = [
        'order_id', 'subscription_id', 'user_id', 'purpose',
        'tx_hash', 'from_wallet', 'to_wallet',
        'btc_amount', 'usd_equivalent', 'status',
        'confirmations', 'notes', 'confirmed_at',
    ];

    protected $casts = [
        'btc_amount'     => 'decimal:8',
        'usd_equivalent' => 'decimal:2',
        'confirmed_at'   => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function subscription() { return $this->belongsTo(StoreSubscription::class); }
    public function user() { return $this->belongsTo(User::class); }
}
