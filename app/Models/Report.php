<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'reporter_id', 'subject_type', 'subject_id',
        'reason', 'description', 'status',
        'resolved_by', 'admin_note', 'resolved_at',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'reporter_id'); }
    public function resolver(): BelongsTo { return $this->belongsTo(User::class, 'resolved_by'); }

    public function subject(): ?\Illuminate\Database\Eloquent\Model
    {
        if (!$this->subject_type || !$this->subject_id) return null;
        return $this->subject_type::find($this->subject_id);
    }
}
