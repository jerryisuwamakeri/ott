<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class RegistrationApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('registration_status', $request->get('status', 'pending'))
            ->where('role', '!=', 'admin')
            ->orderByDesc('created_at');

        if ($request->search) {
            $query->where(fn($q) => $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%'));
        }

        $users  = $query->paginate(20)->withQueryString();
        $counts = [
            'pending'  => User::where('registration_status', 'pending')->where('role', '!=', 'admin')->count(),
            'approved' => User::where('registration_status', 'approved')->where('role', '!=', 'admin')->count(),
            'rejected' => User::where('registration_status', 'rejected')->where('role', '!=', 'admin')->count(),
        ];

        return view('admin.users.approvals', compact('users', 'counts'));
    }

    public function approve(User $user)
    {
        $user->update(['registration_status' => 'approved', 'is_active' => true]);
        ActivityLogger::admin('user.approved', "Approved registration for {$user->name} ({$user->email})", $user);
        return back()->with('success', "{$user->name} approved.");
    }

    public function reject(Request $request, User $user)
    {
        $request->validate(['reason' => 'nullable|string|max:300']);
        $user->update([
            'registration_status' => 'rejected',
            'is_active'           => false,
            'suspension_reason'   => $request->reason ?? 'Registration rejected by admin.',
        ]);
        ActivityLogger::admin('user.rejected', "Rejected registration for {$user->name} ({$user->email})", $user);
        return back()->with('success', "{$user->name} rejected.");
    }
}
