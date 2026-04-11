<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreCurrencyRequest extends Model
{
    protected $fillable = [
        'store_id', 'current_currencies', 'requested_currencies',
        'status', 'admin_note', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'current_currencies'   => 'array',
        'requested_currencies' => 'array',
        'reviewed_at'          => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
