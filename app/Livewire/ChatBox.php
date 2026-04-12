<?php

namespace App\Livewire;

use App\Models\Conversation;
use App\Models\Message;
use Livewire\Component;

class ChatBox extends Component
{
    public Conversation $conversation;
    public string $body = '';

    public function mount(Conversation $conversation): void
    {
        $this->conversation = $conversation;
    }

    public function sendMessage(): void
    {
        $user = auth()->user();

        // Auth check
        if ($user->id !== $this->conversation->participant_a_id && !$user->isAdmin()) {
            return;
        }

        $this->validate(['body' => 'required|string|max:5000']);

        $message = Message::create([
            'conversation_id' => $this->conversation->id,
            'sender_id'       => $user->id,
            'body'            => trim($this->body),
        ]);

        $this->conversation->update(['last_message_at' => now()]);

        try {
            app(\App\Services\NotificationService::class)->notifyNewMessage($message, $this->conversation);
        } catch (\Throwable $e) {
            \Log::warning('ChatBox notification failed: ' . $e->getMessage());
        }

        $this->body = '';
    }

    public function render()
    {
        // Mark unread messages from the other party as read
        $this->conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = $this->conversation->messages()
            ->with('sender')
            ->oldest()
            ->get();

        return view('livewire.chat-box', compact('messages'));
    }
}
