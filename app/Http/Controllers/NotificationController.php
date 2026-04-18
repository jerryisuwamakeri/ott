<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function poll(Request $request)
    {
        $after = max(0, (int) $request->query('after', 0));

        $items = AppNotification::where('user_id', auth()->id())
            ->where('id', '>', $after)
            ->orderBy('id')
            ->take(10)
            ->get(['id', 'title', 'body', 'link', 'read_at']);

        return response()->json([
            'items'        => $items,
            'unread_count' => AppNotification::where('user_id', auth()->id())
                                ->whereNull('read_at')
                                ->count(),
        ]);
    }

    public function markRead(Request $request)
    {
        AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
