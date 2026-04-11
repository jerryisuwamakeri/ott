<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number', 'buyer_id', 'seller_id', 'product_id', 'store_id',
        'conversation_ref_id', 'product_name', 'product_price', 'quantity',
        'total_amount', 'platform_fee', 'seller_payout',
        'buyer_btc_wallet', 'seller_btc_wallet', 'delivery_address',
        'status', 'seller_paid', 'seller_paid_at', 'admin_notes',
    ];

    protected $casts = [
        'product_price'  => 'decimal:2',
        'total_amount'   => 'decimal:2',
        'platform_fee'   => 'decimal:2',
        'seller_payout'  => 'decimal:2',
        'seller_paid'    => 'boolean',
        'seller_paid_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Order $o) {
            if (empty($o->order_number)) {
                $o->order_number = 'JX-' . strtoupper(Str::random(8));
            }
            $fee = config('justinex.platform_fee_percent', 10) / 100;
            $o->platform_fee   = $o->total_amount * $fee;
            $o->seller_payout  = $o->total_amount - $o->platform_fee;
        });
    }

    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function bitcoinTransactions() { return $this->hasMany(BitcoinTransaction::class); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'           => 'bg-yellow-100 text-yellow-800',
            'awaiting_payment'  => 'bg-orange-100 text-orange-800',
            'payment_received'  => 'bg-blue-100 text-blue-800',
            'processing'        => 'bg-indigo-100 text-indigo-800',
            'shipped'           => 'bg-purple-100 text-purple-800',
            'delivered'         => 'bg-green-100 text-green-800',
            'completed'         => 'bg-green-200 text-green-900',
            'cancelled'         => 'bg-red-100 text-red-800',
            'refunded'          => 'bg-gray-100 text-gray-800',
            default             => 'bg-gray-100 text-gray-600',
        };
    }
}
