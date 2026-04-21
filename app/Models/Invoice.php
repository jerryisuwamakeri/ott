<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'subscription_id', 'invoice_number',
        'amount', 'currency', 'status', 'line_items',
    ];

    protected $casts = ['line_items' => 'array'];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(StoreSubscription::class, 'subscription_id');
    }

    public static function generateNumber(): string
    {
        $year   = now()->year;
        $last   = static::whereYear('created_at', $year)->max('id') ?? 0;
        $seq    = str_pad($last + 1, 5, '0', STR_PAD_LEFT);
        return "INV-{$year}-{$seq}";
    }
}
