<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public Conversation $conversation;
    public string $messageText = '';
    public $attachment = null;
    public array $messages = [];

    public function mount(Conversation $conversation): void
    {
        $this->conversation = $conversation;
        $this->loadMessages();
    }

    public function loadMessages(): void
    {
        $this->messages = Message::where('conversation_id', $this->conversation->id)
            ->with('sender')
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'body'        => $m->body,
                'sender_id'   => $m->sender_id,
                'sender_name' => $m->sender->name,
                'sender_avatar'=> $m->sender->avatar_url,
                'is_mine'     => $m->sender_id === auth()->id(),
                'time'        => $m->created_at->format('H:i'),
                'date'        => $m->created_at->toDateString(),
                'attachment'  => $m->attachment,
            ])
            ->toArray();
    }

    public function sendMessage(): void
    {
        if (empty(trim($this->messageText))) return;

        $this->validate(['messageText' => 'required|string|max:5000']);

        $message = Message::create([
            'conversation_id' => $this->conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => $this->messageText,
        ]);

        $this->conversation->update(['last_message_at' => now()]);
        app(NotificationService::class)->notifyNewMessage($message, $this->conversation);

        $this->messageText = '';
        $this->loadMessages();
        $this->dispatch('message-sent');
    }

    public function getListeners(): array
    {
        return [
            "echo:conversation.{$this->conversation->id},MessageSent" => 'onNewMessage',
        ];
    }

    public function onNewMessage(): void
    {
        $this->loadMessages();
        $this->dispatch('scroll-to-bottom');
    }
};
?>

<div class="flex flex-col h-full" x-data="{ scrollToBottom() { $nextTick(() => { let el = $refs.messageArea; if(el) el.scrollTop = el.scrollHeight; }) } }" x-init="scrollToBottom()"
     @message-sent.window="scrollToBottom()" @scroll-to-bottom.window="scrollToBottom()">

    {{-- Messages Area --}}
    <div x-ref="messageArea" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50">
        @foreach($messages as $msg)
            <div class="flex {{ $msg['is_mine'] ? 'justify-end' : 'justify-start' }} gap-2">
                @unless($msg['is_mine'])
                    <img src="{{ $msg['sender_avatar'] }}" class="w-8 h-8 rounded-full flex-shrink-0 mt-1" alt="">
                @endunless
                <div class="max-w-xs lg:max-w-md">
                    @unless($msg['is_mine'])
                        <p class="text-xs text-gray-500 mb-1 ml-1">{{ $msg['sender_name'] }}</p>
                    @endunless
                    <div class="px-4 py-2 rounded-2xl text-sm {{ $msg['is_mine'] ? 'bg-orange-500 text-white rounded-br-sm' : 'bg-white text-gray-800 shadow-sm rounded-bl-sm' }}">
                        {{ $msg['body'] }}
                        @if($msg['attachment'])
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $msg['attachment']) }}" class="rounded-lg max-w-full" alt="">
                            </div>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $msg['is_mine'] ? 'text-right' : 'text-left' }} px-1">{{ $msg['time'] }}</p>
                </div>
                @if($msg['is_mine'])
                    <img src="{{ $msg['sender_avatar'] }}" class="w-8 h-8 rounded-full flex-shrink-0 mt-1" alt="">
                @endif
            </div>
        @endforeach

        @if(empty($messages))
            <div class="flex items-center justify-center h-32 text-gray-400 text-sm">
                <span>No messages yet. Say hi!</span>
            </div>
        @endif
    </div>

    {{-- Input Area --}}
    <div class="border-t bg-white p-3">
        <form wire:submit="sendMessage" class="flex items-end gap-2">
            <div class="flex-1">
                <textarea
                    wire:model="messageText"
                    rows="1"
                    placeholder="Type a message..."
                    class="w-full border border-gray-200 rounded-2xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                    @keydown.enter.prevent="if(!$event.shiftKey) { $wire.sendMessage() }"
                ></textarea>
            </div>
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white rounded-full p-2.5 transition-colors flex-shrink-0"
                    wire:loading.attr="disabled">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
        </form>
    </div>
</div>
