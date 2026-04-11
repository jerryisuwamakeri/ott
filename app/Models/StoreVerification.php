<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreVerification extends Model
{
    protected $fillable = [
        'store_id', 'granted_by', 'type', 'is_active',
        'admin_note', 'granted_at', 'revoked_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'granted_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function store() { return $this->belongsTo(Store::class); }
    public function grantedBy() { return $this->belongsTo(User::class, 'granted_by'); }
}
