<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        return back()->with('success', "{$user->name}'s account has been reactivated.");
    }
}
