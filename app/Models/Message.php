<?php

namespace App\Models;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model implements ShouldBroadcast
{
    use SoftDeletes;

    protected $fillable = [
        'conversation_id', 'sender_id', 'body',
        'attachment', 'attachment_type', 'is_read', 'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }

    public function broadcastOn(): Channel
    {
        return new Channel('conversation.' . $this->conversation_id);
    }

    public function broadcastWith(): array
    {
        return [
            'id'              => $this->id,
            'body'            => $this->body,
            'sender_id'       => $this->sender_id,
            'sender_name'     => $this->sender->name ?? 'Unknown',
            'sender_avatar'   => $this->sender->avatar_url ?? '',
            'attachment'      => $this->attachment,
            'attachment_type' => $this->attachment_type,
            'created_at'      => $this->created_at->toISOString(),
        ];
    }
}
