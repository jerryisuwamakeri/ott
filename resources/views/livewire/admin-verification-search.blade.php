<div>
    {{-- Search & Filter --}}
    <div class="flex gap-3 mb-6">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search stores or owners…"
                class="w-full border rounded-lg pl-10 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 {{ $search ? 'pr-9' : 'pr-4' }}">
            @if($search)
                <button wire:click="$set('search','')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            @endif
        </div>
        <select wire:model.live="filter" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">All Stores</option>
            <option value="verified">Verified</option>
            <option value="unverified">Unverified</option>
            <option value="manual">Manual Only</option>
        </select>
        <div wire:loading class="flex items-center text-xs text-orange-500 gap-1">
            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Store</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Owner</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Verification</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Products</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($stores as $store)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $store->logo_url }}" class="w-9 h-9 rounded-lg object-cover" alt="">
                                <div>
                                    <p class="font-medium text-gray-900 flex items-center gap-1">
                                        {{ $store->name }}
                                        @if($store->is_verified)
                                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400">@{{ $store->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $store->user->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $store->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $store->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if($store->is_verified)
                                <span class="px-2 py-1 rounded-full text-xs {{ $store->verification_type === 'manual' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($store->verification_type) }}
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">Not verified</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $store->products_count }}</td>
                        <td class="px-4 py-3">
                            @if(!$store->is_verified)
                                <form method="POST" action="{{ route('admin.verification.grant', $store) }}">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Manually verify {{ addslashes($store->name) }}?')"
                                        class="btn-primary px-3 py-1.5 text-xs">Grant Verification</button>
                                </form>
                            @elseif($store->verification_type === 'manual' && $store->activeVerification)
                                <form method="POST" action="{{ route('admin.verification.revoke', $store->activeVerification) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Revoke manual verification from {{ addslashes($store->name) }}?')"
                                        class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs hover:bg-red-200 font-medium">Revoke</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Paid ✓</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400 text-sm">No stores found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $stores->links() }}</div>
    </div>
</div>
