@extends('layouts.admin')
@section('title', 'Registration Approvals')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Registration Approvals</h1>

    {{-- Tabs --}}
    <div class="flex gap-2">
        @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $s => $label)
        <a href="{{ route('admin.approvals.index', ['status' => $s]) }}"
           class="text-sm px-4 py-2 rounded-xl font-medium transition-colors {{ request('status', 'pending') === $s ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            {{ $label }} ({{ $counts[$s] }})
        </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($users->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No {{ request('status', 'pending') }} registrations.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">User</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Role</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Registered</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full object-cover">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 capitalize text-gray-500">{{ $user->role }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            @if($user->registration_status === 'pending')
                            <div class="flex gap-2">
                                <form action="{{ route('admin.approvals.approve', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs bg-green-500 text-white px-3 py-1.5 rounded-lg hover:bg-green-600">Approve</button>
                                </form>
                                <form action="{{ route('admin.approvals.reject', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600">Reject</button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
