<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): ?\Illuminate\Database\Eloquent\Model
    {
        if (!$this->subject_type || !$this->subject_id) return null;
        return $this->subject_type::find($this->subject_id);
    }

    // Action category badge color
    public function getBadgeColorAttribute(): string
    {
        return match(true) {
            str_starts_with($this->action, 'auth.')       => 'blue',
            str_starts_with($this->action, 'user.')       => 'purple',
            str_starts_with($this->action, 'store.')      => 'orange',
            str_starts_with($this->action, 'product.')    => 'yellow',
            str_starts_with($this->action, 'order.')      => 'green',
            str_starts_with($this->action, 'subscription.')=> 'indigo',
            str_starts_with($this->action, 'admin.')      => 'red',
            str_starts_with($this->action, 'verification.')=> 'teal',
            default                                        => 'gray',
        };
    }

    public function getActionLabelAttribute(): string
    {
        return ucwords(str_replace(['.', '_'], ' ', $this->action));
    }

    public function scopeForAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
