<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Conversation extends Model
{
    protected $fillable = [
        'participant_a_id', 'participant_b_id', 'product_id', 'store_id',
        'type', 'reference_code', 'status', 'last_message_at',
        'payment_amount', 'flw_tx_ref', 'flw_tx_id',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Conversation $c) {
            if (empty($c->reference_code)) {
                $c->reference_code = strtoupper(Str::random(10));
            }
        });
    }

    public function buyer() { return $this->belongsTo(User::class, 'participant_a_id'); }
    public function seller() { return $this->belongsTo(User::class, 'participant_b_id'); }
    public function product() { return $this->belongsTo(Product::class); }
    public function store() { return $this->belongsTo(Store::class); }
    public function messages() { return $this->hasMany(Message::class)->orderBy('created_at'); }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latest('created_at');
    }

    public function unreadCount(int $userId): int
    {
        return $this->messages()->where('sender_id', '!=', $userId)->where('is_read', false)->count();
    }
}
