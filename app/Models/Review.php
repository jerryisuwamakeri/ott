<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id', 'store_id', 'conversation_id',
        'rating', 'comment', 'is_visible',
    ];

    protected $casts = ['is_visible' => 'boolean'];

    public function user(): BelongsTo         { return $this->belongsTo(User::class); }
    public function store(): BelongsTo        { return $this->belongsTo(Store::class); }
    public function conversation(): BelongsTo { return $this->belongsTo(Conversation::class); }
}
