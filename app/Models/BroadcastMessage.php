<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BroadcastMessage extends Model
{
    protected $fillable = ['sent_by', 'subject', 'body', 'audience', 'total_sent', 'sent_at'];
    protected $casts    = ['sent_at' => 'datetime'];

    public function sender(): BelongsTo { return $this->belongsTo(User::class, 'sent_by'); }

    public function isDraft(): bool { return is_null($this->sent_at); }
}
