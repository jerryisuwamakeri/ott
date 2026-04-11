@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<div class="p-6 max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-black text-gray-900">Users</h1>
        <p class="text-gray-500 text-sm mt-1">Manage buyers and sellers on OTT.</p>
    </div>

    {{-- Stat pills --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
            <p class="text-2xl font-black text-gray-900">{{ $counts['total'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Total users</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
            <p class="text-2xl font-black text-emerald-600">{{ $counts['active'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Active</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
            <p class="text-2xl font-black text-red-500">{{ $counts['suspended'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Suspended</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 px-4 py-3">
            <p class="text-2xl font-black text-blue-600">{{ $counts['sellers'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Sellers</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-2 mb-5">
        <input name="search" value="{{ request('search') }}" type="text"
               placeholder="Search name, email or username…"
               class="border border-gray-200 rounded-xl px-4 py-2 text-sm flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-gray-900">
        <select name="role"
                class="border border-gray-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-gray-900">
            <option value="">All roles</option>
            <option value="buyer"  {{ request('role') === 'buyer'  ? 'selected' : '' }}>Buyers</option>
            <option value="seller" {{ request('role') === 'seller' ? 'selected' : '' }}>Sellers</option>
        </select>
        <select name="status"
                class="border border-gray-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-gray-900">
            <option value="">All statuses</option>
            <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
        </select>
        <button type="submit" class="btn-primary px-5 py-2">Filter</button>
        @if(request()->anyFilled(['search','role','status']))
            <a href="{{ route('admin.users.index') }}"
               class="btn-secondary px-4 py-2 text-sm">Clear</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase">
                    <th class="text-left px-5 py-3 font-medium">User</th>
                    <th class="text-left px-4 py-3 font-medium">Role</th>
                    <th class="text-left px-4 py-3 font-medium hidden md:table-cell">Store</th>
                    <th class="text-left px-4 py-3 font-medium hidden md:table-cell">Joined</th>
                    <th class="text-left px-4 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors" x-data="{ suspendOpen: false }">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="relative flex-shrink-0">
                                    <img src="{{ $user->avatar_url }}"
                                         class="w-9 h-9 rounded-full object-cover border border-gray-100" alt="">
                                    @if(!$user->is_active)
                                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
                                    @else
                                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-400 border-2 border-white rounded-full"></span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                {{ $user->role === 'seller' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-sm text-gray-500 hidden md:table-cell">
                            {{ $user->store?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-400 hidden md:table-cell whitespace-nowrap">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3.5">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                    Active
                                </span>
                            @else
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-700 bg-red-50 px-2.5 py-1 rounded-full">
                                        Suspended
                                    </span>
                                    @if($user->suspension_reason)
                                        <p class="text-xs text-gray-400 mt-1 max-w-[180px] truncate" title="{{ $user->suspension_reason }}">
                                            "{{ $user->suspension_reason }}"
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($user->is_active)
                                {{-- Suspend button --}}
                                <button @click="suspendOpen = true"
                                        class="text-xs font-medium text-gray-400 hover:text-red-600 transition-colors">
                                    Suspend
                                </button>

                                {{-- Suspend modal --}}
                                <div x-show="suspendOpen"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     @click.self="suspendOpen = false"
                                     class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6"
                                         @click.stop>
                                        <div class="flex items-center justify-between mb-5">
                                            <div>
                                                <h3 class="font-bold text-gray-900">Suspend account</h3>
                                                <p class="text-sm text-gray-500 mt-0.5">{{ $user->name }}</p>
                                            </div>
                                            <button @click="suspendOpen = false"
                                                    class="text-gray-400 hover:text-gray-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>

                                        <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-3 mb-5 flex gap-3">
                                            <svg class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            <p class="text-sm text-red-700">
                                                This user will be logged out immediately and notified by email. They will not be able to log back in until reactivated.
                                            </p>
                                        </div>

                                        <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                            @csrf
                                            <div class="mb-4">
                                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                                    Reason for suspension <span class="text-red-500">*</span>
                                                </label>
                                                <textarea name="reason" rows="3" required
                                                    placeholder="e.g. Repeated policy violations, fraudulent activity…"
                                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 resize-none"></textarea>
                                                <p class="text-xs text-gray-400 mt-1">This reason will be included in the email sent to the user.</p>
                                            </div>
                                            <div class="flex gap-3">
                                                <button type="submit"
                                                        class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">
                                                    Confirm suspension
                                                </button>
                                                <button type="button" @click="suspendOpen = false"
                                                        class="flex-1 btn-secondary py-2.5 text-sm">
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                {{-- Reactivate --}}
                                <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="text-xs font-medium text-emerald-600 hover:text-emerald-800 transition-colors"
                                            onclick="return confirm('Reactivate {{ addslashes($user->name) }}\'s account?')">
                                        Reactivate
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-14 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
