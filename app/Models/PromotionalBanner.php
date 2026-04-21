<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionalBanner extends Model
{
    protected $fillable = [
        'store_id', 'image', 'title', 'link_url',
        'is_active', 'active_from', 'active_to',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'active_from' => 'datetime',
        'active_to'   => 'datetime',
    ];

    public function store(): BelongsTo { return $this->belongsTo(Store::class); }

    public function scopeCurrentlyActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn($q) => $q->whereNull('active_from')->orWhere('active_from', '<=', now()))
            ->where(fn($q) => $q->whereNull('active_to')->orWhere('active_to', '>=', now()));
    }
}
