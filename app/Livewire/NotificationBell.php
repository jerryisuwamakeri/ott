<?php

namespace App\Livewire;

use App\Models\AppNotification;
use Livewire\Attributes\Renderless;
use Livewire\Component;

class NotificationBell extends Component
{
    #[Renderless]
    public function markRead(int $notifId): void
    {
        AppNotification::where('id', $notifId)
            ->where('user_id', auth()->id())
            ->update(['read_at' => now()]);
    }

    #[Renderless]
    public function markAllRead(): void
    {
        AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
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
