<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpBan extends Model
{
    protected $fillable = ['ip_address', 'reason', 'banned_by', 'expires_at'];
    protected $casts    = ['expires_at' => 'datetime'];

    public function banner(): BelongsTo { return $this->belongsTo(User::class, 'banned_by'); }

    public function isActive(): bool
    {
        return is_null($this->expires_at) || $this->expires_at->isFuture();
    }
}
