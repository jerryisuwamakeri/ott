<div class="space-y-4">

    {{-- Filters --}}
    <div class="bg-white border border-gray-100 rounded-xl p-4 space-y-3">
        <div class="relative">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text"
                   placeholder="Search by name, email or @username…"
                   class="w-full border border-gray-200 rounded-xl pl-10 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent transition-shadow {{ $search ? 'pr-9' : 'pr-4' }}">
            @if($search)
                <button wire:click="$set('search','')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="relative flex-1 min-w-[130px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <select wire:model.live="role"
                        class="w-full appearance-none border border-gray-200 rounded-xl pl-8 pr-8 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent text-gray-700 transition-shadow">
                    <option value="">All roles</option>
                    <option value="buyer">Buyers only</option>
                    <option value="seller">Sellers only</option>
                </select>
                <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>

            <div class="relative flex-1 min-w-[130px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <select wire:model.live="status"
                        class="w-full appearance-none border border-gray-200 rounded-xl pl-8 pr-8 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent text-gray-700 transition-shadow">
                    <option value="">All statuses</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                </select>
                <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>

            @if($search || $role || $status)
                <button wire:click="clearFilters"
                        class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-gray-700 font-medium transition-colors flex-shrink-0 px-2 py-2.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Clear
                </button>
            @endif
        </div>

        @if($search || $role || $status)
            <div class="flex flex-wrap gap-2 pt-1">
                @if($search)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-orange-50 text-orange-700 font-medium px-2.5 py-1 rounded-full border border-orange-100">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        "{{ $search }}"
                    </span>
                @endif
                @if($role)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-orange-50 text-orange-700 font-medium px-2.5 py-1 rounded-full border border-orange-100">
                        Role: {{ ucfirst($role) }}
                    </span>
                @endif
                @if($status)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-orange-50 text-orange-700 font-medium px-2.5 py-1 rounded-full border border-orange-100">
                        Status: {{ ucfirst($status) }}
                    </span>
                @endif
            </div>
        @endif
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
        <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
            <p class="text-sm font-bold text-gray-900">
                {{ $users->total() }} {{ Str::plural('user', $users->total()) }}
                @if($search || $role || $status)
                    <span class="text-gray-400 font-normal">matching filters</span>
                @endif
            </p>
            <div wire:loading class="flex items-center gap-1.5 text-xs text-orange-500">
                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                Searching…
            </div>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">User</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide hidden md:table-cell">Store</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide hidden lg:table-cell">Joined</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50/60 transition-colors" x-data="{ suspendOpen: false }">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="relative flex-shrink-0">
                                    <img src="{{ $user->avatar_url }}" class="w-9 h-9 rounded-xl object-cover border border-gray-100" alt="">
                                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 border-2 border-white rounded-full {{ $user->is_active ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.users.show', $user) }}" class="font-semibold text-gray-900 leading-tight hover:text-orange-500 transition-colors">{{ $user->name }}</a>
                                    <p class="text-xs text-gray-400 truncate max-w-[160px]">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-4">
                            <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->role === 'seller' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                                @if($user->role === 'seller')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                @else
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                @endif
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-4 py-4 hidden md:table-cell">
                            @if($user->store)
                                <div class="flex items-center gap-1.5">
                                    @if($user->store->is_verified)
                                        <svg class="w-3.5 h-3.5 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @endif
                                    <span class="text-sm text-gray-700 font-medium truncate max-w-[120px]">{{ $user->store->name }}</span>
                                </div>
                                <p class="text-xs text-gray-400 mt-0.5 ml-5">{{ $user->store->is_active ? 'Active' : 'Inactive' }}</p>
                            @else
                                <span class="text-gray-300 text-sm">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-4 hidden lg:table-cell">
                            <p class="text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                        </td>

                        <td class="px-4 py-4">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Active
                                </span>
                            @else
                                <div>
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Suspended
                                    </span>
                                    @if($user->suspension_reason)
                                        <p class="text-xs text-gray-400 mt-1 max-w-[160px] truncate" title="{{ $user->suspension_reason }}">{{ $user->suspension_reason }}</p>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.message', $user) }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-gray-400 hover:text-orange-600 border border-gray-200 hover:border-orange-300 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    Message
                                </a>

                                @if($user->is_active)
                                    <button @click="suspendOpen = true"
                                            class="inline-flex items-center gap-1 text-xs font-medium text-gray-400 hover:text-red-600 border border-gray-200 hover:border-red-200 px-3 py-1.5 rounded-lg transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        Suspend
                                    </button>

                                    <div x-show="suspendOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                         @click.self="suspendOpen = false"
                                         class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6" @click.stop>
                                            <div class="flex items-start justify-between mb-5">
                                                <div>
                                                    <h3 class="font-bold text-gray-900">Suspend account</h3>
                                                    <p class="text-sm text-gray-500 mt-0.5">{{ $user->name }} · {{ $user->email }}</p>
                                                </div>
                                                <button @click="suspendOpen = false" class="text-gray-300 hover:text-gray-600 transition-colors ml-3">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-3 mb-5 flex gap-3">
                                                <svg class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                <p class="text-sm text-red-700">User will be logged out immediately and cannot log back in until reactivated.</p>
                                            </div>
                                            <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                                @csrf
                                                <div class="mb-4">
                                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Suspension reason <span class="text-red-500">*</span></label>
                                                    <textarea name="reason" rows="3" required placeholder="e.g. Repeated policy violations…"
                                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-400 resize-none"></textarea>
                                                </div>
                                                <div class="flex gap-3">
                                                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2.5 rounded-xl transition-colors">Confirm suspension</button>
                                                    <button type="button" @click="suspendOpen = false" class="flex-1 btn-secondary py-2.5 text-sm">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.users.activate', $user) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" onclick="return confirm('Reactivate {{ addslashes($user->name) }}\'s account?')"
                                                class="inline-flex items-center gap-1 text-xs font-medium text-green-600 hover:text-green-800 border border-green-200 hover:border-green-400 px-3 py-1.5 rounded-lg transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Reactivate
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <svg class="w-8 h-8 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <p class="text-gray-400 text-sm">No users found.</p>
                            @if($search || $role || $status)
                                <button wire:click="clearFilters" class="text-sm text-orange-500 hover:text-orange-600 mt-1 inline-block">Clear filters</button>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">{{ $users->links() }}</div>
        @endif
    </div>
</div>
