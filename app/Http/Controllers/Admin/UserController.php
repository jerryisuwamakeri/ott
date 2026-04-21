<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('store')->where('role', '!=', 'admin');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        if ($request->status === 'suspended') {
            $query->where('is_active', false);
        } elseif ($request->status === 'active') {
            $query->where('is_active', true);
        }

        $users  = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $counts = [
            'total'     => User::where('role', '!=', 'admin')->count(),
            'active'    => User::where('role', '!=', 'admin')->where('is_active', true)->count(),
            'suspended' => User::where('role', '!=', 'admin')->where('is_active', false)->count(),
            'sellers'   => User::where('role', 'seller')->count(),
        ];

        return view('admin.users.index', compact('users', 'counts'));
    }

    public function export(Request $request)
    {
        $query = User::with('store')->where('role', '!=', 'admin');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->role)   $query->where('role', $request->role);
        if ($request->status === 'suspended') $query->where('is_active', false);
        elseif ($request->status === 'active') $query->where('is_active', true);

        $users  = $query->orderByDesc('created_at')->get();
        $format = $request->query('format', 'csv');

        if ($format === 'csv') {
            $filename = 'OTT_Users_' . now()->format('Ymd') . '.csv';
            $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"{$filename}\""];

            $callback = function () use ($users) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['ID', 'Name', 'Username', 'Email', 'Role', 'Status', 'Store', 'Joined']);
                foreach ($users as $u) {
                    fputcsv($out, [
                        $u->id,
                        $u->name,
                        $u->username ?? '—',
                        $u->email,
                        ucfirst($u->role),
                        $u->is_active ? 'Active' : 'Suspended',
                        $u->store->name ?? '—',
                        $u->created_at->format('Y-m-d'),
                    ]);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        // PDF — print-optimised HTML
        return view('admin.exports.users-pdf', compact('users', 'request'));
    }

    public function show(User $user)
    {
        $user->load(['store.products', 'orders', 'sales']);
        return view('admin.users.show', compact('user'));
    }

    public function suspend(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot suspend an admin account.');
        }

        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $user->update([
            'is_active'          => false,
            'suspension_reason'  => $request->reason,
            'suspended_at'       => now(),
        ]);

        app(NotificationService::class)->notifyUserSuspended($user, $request->reason);

        ActivityLogger::admin('user.suspended', "Suspended user {$user->name} ({$user->email})", $user, [
            'reason' => $request->reason,
        ]);

        return back()->with('success', "{$user->name} has been suspended.");
    }

    public function activate(User $user)
    {
        $user->update([
            'is_active'         => true,
            'suspension_reason' => null,
            'suspended_at'      => null,
        ]);

        app(NotificationService::class)->notifyUserActivated($user);

        ActivityLogger::admin('user.activated', "Reactivated account for {$user->name} ({$user->email})", $user);

        return back()->with('success', "{$user->name}'s account has been reactivated.");
    }

    /**
     * Admin initiates or resumes a direct support conversation with any user.
     */
    public function messageUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot message another admin account.');
        }

        $type = $user->isSeller() ? 'seller_admin' : 'buyer_admin';

        // Find an existing open general (no product) conversation with this user
        $conversation = Conversation::where('participant_a_id', $user->id)
            ->where('type', $type)
            ->whereNull('product_id')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->latest('last_message_at')
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'participant_a_id' => $user->id,
                'type'             => $type,
                'status'           => 'open',
                'last_message_at'  => now(),
            ]);

            // Admin sends an opening message
            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => auth()->id(),
                'body'            => "Hello {$user->name}, this is the OTT admin reaching out to you directly.",
            ]);

            $conversation->update(['last_message_at' => now()]);

            // Notify the user
            try {
                app(NotificationService::class)->notify(
                    $user,
                    'admin_message',
                    'Message from OTT Admin',
                    'Admin has sent you a direct message. Tap to read.',
                    $type === 'seller_admin' ? route('seller.chat-admin') : route('chat.contact-admin')
                );
            } catch (\Throwable $e) {
                \Log::warning('Admin messageUser notify failed: ' . $e->getMessage());
            }
        }

        $tab = $user->isSeller() ? 'sellers' : 'buyers';

        return redirect()->route('admin.chat.portal', [
            'tab'  => $tab,
            'conv' => $conversation->id,
        ]);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action'   => 'required|in:suspend,activate,export',
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        $users = User::whereIn('id', $request->user_ids)->where('role', '!=', 'admin')->get();

        if ($request->action === 'suspend') {
            foreach ($users as $u) {
                $u->update(['is_active' => false, 'suspension_reason' => 'Bulk suspended by admin', 'suspended_at' => now()]);
            }
            ActivityLogger::admin('users.bulk_suspended', "Bulk suspended {$users->count()} users");
            return back()->with('success', "{$users->count()} users suspended.");
        }

        if ($request->action === 'activate') {
            foreach ($users as $u) {
                $u->update(['is_active' => true, 'suspension_reason' => null, 'suspended_at' => null]);
            }
            ActivityLogger::admin('users.bulk_activated', "Bulk activated {$users->count()} users");
            return back()->with('success', "{$users->count()} users activated.");
        }

        if ($request->action === 'export') {
            $filename = 'bulk-users-' . now()->format('Ymd') . '.csv';
            $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"{$filename}\""];
            $callback = function () use ($users) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['ID', 'Name', 'Email', 'Role', 'Status', 'Joined']);
                foreach ($users as $u) {
                    fputcsv($out, [$u->id, $u->name, $u->email, $u->role, $u->is_active ? 'Active' : 'Suspended', $u->created_at->format('Y-m-d')]);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }
    }
}
