<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BroadcastMessage;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BroadcastController extends Controller
{
    public function index()
    {
        $messages = BroadcastMessage::with('sender')->orderByDesc('created_at')->paginate(20);
        return view('admin.broadcasts.index', compact('messages'));
    }

    public function create()
    {
        return view('admin.broadcasts.create');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'subject'  => 'required|string|max:200',
            'body'     => 'required|string',
            'audience' => 'required|in:all,buyers,sellers',
        ]);

        $query = User::where('is_active', true)->where('role', '!=', 'admin');
        if ($data['audience'] === 'buyers')  $query->where('role', 'buyer');
        if ($data['audience'] === 'sellers') $query->where('role', 'seller');

        $users = $query->get();

        $broadcast = BroadcastMessage::create([
            ...$data,
            'sent_by'    => auth()->id(),
            'total_sent' => $users->count(),
            'sent_at'    => now(),
        ]);

        // Send emails in chunks
        foreach ($users->chunk(50) as $chunk) {
            foreach ($chunk as $user) {
                try {
                    Mail::html($data['body'], function ($message) use ($user, $data) {
                        $message->to($user->email, $user->name)->subject($data['subject']);
                    });
                } catch (\Throwable) {}
            }
        }

        ActivityLogger::admin('broadcast.sent', "Sent broadcast \"{$data['subject']}\" to {$users->count()} {$data['audience']} users");

        return redirect()->route('admin.broadcasts.index')->with('success', "Broadcast sent to {$users->count()} users.");
    }
}
