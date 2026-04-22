<div wire:poll.30s x-data="{}">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-4 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Total Events</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['total']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Today</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">{{ number_format($stats['today']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">This Week</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($stats['this_week']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">Admin Actions</p>
            <p class="text-2xl font-bold text-red-500 mt-1">{{ number_format($stats['admins']) }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-4 mb-4">
        <div class="flex flex-wrap gap-3 items-center">
            {{-- Search --}}
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input wire:model.live.debounce.300ms="search"
                       type="text" placeholder="Search descriptions, actions, users…"
                       class="w-full pl-9 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent {{ $search ? 'pr-9' : 'pr-4' }}"/>
            </div>

            {{-- Action group filter --}}
            <select wire:model.live="filterAction"
                    class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="">All Categories</option>
                @foreach($this->actionGroups as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>

            {{-- Date filter --}}
            <select wire:model.live="filterDate"
                    class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="">All Time</option>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
            </select>

            @if($search || $filterAction || $filterDate)
                <button wire:click="clearFilters"
                        class="text-sm text-gray-400 hover:text-red-500 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Clear
                </button>
            @endif

            {{-- Auto refresh indicator --}}
            <div class="ml-auto flex items-center gap-1.5 text-xs text-gray-400">
                <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>
                Live (30s)
            </div>
        </div>
    </div>

    {{-- Log Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($logs->isEmpty())
            <div class="py-20 text-center text-gray-400">
                <svg class="w-10 h-10 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-sm font-medium">No activity logs found</p>
                <p class="text-xs mt-1">Activity will appear here as users interact with the platform.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider whitespace-nowrap w-32">Time</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider w-36">Actor</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider w-44">Action</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Description</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider w-28 hidden lg:table-cell">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($logs as $log)
                            <tr class="hover:bg-gray-50 transition-colors" x-data="{ open: false }">
                                <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap align-top">
                                    <span title="{{ $log->created_at->format('Y-m-d H:i:s') }}">
                                        {{ $log->created_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if($log->user)
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $log->user->avatar_url }}" class="w-6 h-6 rounded-full object-cover flex-shrink-0" alt="">
                                            <div class="min-w-0">
                                                <p class="font-medium text-gray-800 truncate max-w-[110px]">{{ $log->user->name }}</p>
                                                <p class="text-xs text-gray-400 capitalize">{{ $log->user->role }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">System</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @php
                                        $colors = [
                                            'blue'   => 'bg-blue-50 text-blue-700',
                                            'purple' => 'bg-purple-50 text-purple-700',
                                            'orange' => 'bg-orange-50 text-orange-700',
                                            'yellow' => 'bg-yellow-50 text-yellow-700',
                                            'green'  => 'bg-green-50 text-green-700',
                                            'indigo' => 'bg-indigo-50 text-indigo-700',
                                            'red'    => 'bg-red-50 text-red-700',
                                            'teal'   => 'bg-teal-50 text-teal-700',
                                            'gray'   => 'bg-gray-100 text-gray-600',
                                        ];
                                        $color = $colors[$log->badge_color] ?? $colors['gray'];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $color }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 align-top max-w-xs">
                                    <div class="flex items-start gap-2">
                                        <span class="break-words min-w-0">{{ $log->description }}</span>
                                        @if($log->properties)
                                            <button @click="open = !open"
                                                    class="text-gray-300 hover:text-gray-500 transition-colors flex-shrink-0 mt-0.5">
                                                <svg class="w-3.5 h-3.5" :class="open ? 'rotate-90' : ''" style="transition: transform 0.2s" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                    @if($log->properties)
                                        <div x-show="open" x-collapse class="mt-2">
                                            <pre class="text-xs bg-gray-50 rounded-lg p-2 text-gray-500 overflow-x-auto">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-400 font-mono align-top whitespace-nowrap hidden lg:table-cell">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
