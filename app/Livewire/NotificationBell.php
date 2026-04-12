<?php

namespace App\Livewire;

use App\Models\AppNotification;
use Livewire\Component;

class NotificationBell extends Component
{
    public bool $open = false;

    public function toggleOpen(): void
    {
        $this->open = !$this->open;
    }

    public function markRead(int $notifId): void
    {
        AppNotification::where('id', $notifId)
            ->where('user_id', auth()->id())
            ->update(['read_at' => now()]);
    }

    public function markAllRead(): void
    {
        AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        $this->open = false;
    }

    public function render()
    {
        $notifications = AppNotification::where('user_id', auth()->id())
            ->latest()
            ->take(20)
            ->get();

        $unreadCount = AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return view('livewire.notification-bell', compact('notifications', 'unreadCount'));
    }
}
