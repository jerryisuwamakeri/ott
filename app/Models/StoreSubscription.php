<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSubscription extends Model
{
    protected $fillable = [
        'store_id', 'user_id', 'type', 'amount', 'currency',
        'status', 'payment_ref', 'payment_method', 'plan', 'payment_proof',
        'btc_tx_hash', 'btc_amount', 'starts_at', 'expires_at', 'flw_tx_id',
    ];

    protected $casts = [
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
        'amount'     => 'decimal:2',
        'btc_amount' => 'decimal:8',
    ];

    public function store() { return $this->belongsTo(Store::class); }
    public function user() { return $this->belongsTo(User::class); }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->expires_at && $this->expires_at->isFuture();
    }
}
