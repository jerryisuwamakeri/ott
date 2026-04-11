@extends('layouts.admin')
@section('title', 'Currency Management')

@section('content')
<div class="p-6 max-w-5xl mx-auto space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-black text-gray-900">Currency Management</h1>
        <p class="text-gray-500 text-sm mt-1">Set accepted currencies for stores and review seller change requests.</p>
    </div>

    {{-- ── Admin: Set Store Currencies ─────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900">Set Store Currencies</h2>
                <p class="text-xs text-gray-400 mt-0.5">Assign accepted payment currencies directly to any active store.</p>
            </div>
        </div>

        @if($stores->isEmpty())
            <div class="px-6 py-10 text-center text-gray-400 text-sm">No active stores found.</div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($stores as $store)
                    @php $current = $store->accepted_currencies ?? ['BTC']; @endphp
                    <div x-data="{ open: false }" class="px-6 py-4">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $store->logo_url }}"
                                     class="w-9 h-9 rounded-xl object-cover border border-gray-100 flex-shrink-0" alt="">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <p class="font-semibold text-gray-900 truncate text-sm">{{ $store->name }}</p>
                                        @if($store->is_verified)
                                            <svg class="w-3.5 h-3.5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-400">{{ $store->user->name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 flex-shrink-0">
                                <div class="flex flex-wrap gap-1 justify-end">
                                    @foreach($current as $c)
                                        <span class="bg-orange-50 text-orange-700 text-xs font-bold px-2 py-0.5 rounded-full border border-orange-100">{{ $c }}</span>
                                    @endforeach
                                </div>
                                <button @click="open = !open"
                                        class="btn-secondary text-xs px-3 py-1.5 flex-shrink-0">
                                    <span x-text="open ? 'Cancel' : 'Edit'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Inline currency editor --}}
                        <div x-show="open" x-transition class="mt-4 pt-4 border-t border-gray-100">
                            <form method="POST" action="{{ route('admin.currencies.set', $store) }}">
                                @csrf
                                <p class="text-xs font-medium text-gray-500 mb-3">Select currencies for this store:</p>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    @foreach($allCurrencies as $code)
                                        <label class="cursor-pointer select-none">
                                            <input type="checkbox" name="currencies[]" value="{{ $code }}"
                                                   class="sr-only peer"
                                                   {{ in_array($code, $current) ? 'checked' : '' }}>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-full border-2 border-gray-200 text-xs font-bold text-gray-500
                                                         peer-checked:border-orange-400 peer-checked:bg-orange-50 peer-checked:text-orange-700 transition-all cursor-pointer">
                                                {{ $code }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit"
                                        class="btn-primary px-5 py-2 text-xs">
                                    Save currencies
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── Pending Seller Requests ──────────────────────────────────────── --}}
    <div>
        <div class="flex items-center gap-3 mb-4">
            <h2 class="font-bold text-gray-900">Seller Change Requests</h2>
            @if($pending->count() > 0)
                <span class="bg-orange-100 text-orange-600 text-xs font-bold px-2 py-0.5 rounded-full">
                    {{ $pending->count() }} pending
                </span>
            @endif
        </div>

        @if($pending->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-gray-200 py-12 text-center">
                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-400 text-sm">No pending requests. You're all caught up.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($pending as $req)
                    <div class="bg-white rounded-2xl border border-orange-100 p-5">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $req->store->logo_url }}"
                                     class="w-10 h-10 rounded-xl object-cover border border-gray-100" alt="">
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $req->store->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $req->store->user->name }} · {{ $req->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="bg-amber-50 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full border border-amber-100 flex-shrink-0">
                                Pending review
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-xs text-gray-400 font-medium mb-2">Current</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($req->current_currencies ?? ['BTC'] as $c)
                                        <span class="bg-white border border-gray-200 text-gray-600 text-xs font-bold px-2 py-0.5 rounded-full">{{ $c }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="bg-orange-50 rounded-xl p-3">
                                <p class="text-xs text-orange-600 font-medium mb-2">Requesting</p>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($req->requested_currencies as $c)
                                        <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $c }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <form method="POST" action="{{ route('admin.currencies.approve', $req) }}" class="flex-1">
                                @csrf @method('PATCH')
                                <div class="flex gap-2">
                                    <input type="text" name="admin_note" placeholder="Optional note…"
                                           class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit"
                                            class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-colors whitespace-nowrap">
                                        Approve
                                    </button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.currencies.reject', $req) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 text-sm font-semibold px-4 py-2 rounded-xl transition-colors">
                                    Reject
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── History ──────────────────────────────────────────────────────── --}}
    @if($history->count() > 0)
    <div>
        <h2 class="font-bold text-gray-900 mb-4">Review History</h2>
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase">
                        <th class="px-5 py-3 text-left font-medium">Store</th>
                        <th class="px-4 py-3 text-left font-medium">Currencies</th>
                        <th class="px-4 py-3 text-left font-medium">Decision</th>
                        <th class="px-4 py-3 text-left font-medium hidden md:table-cell">Note</th>
                        <th class="px-5 py-3 text-left font-medium hidden md:table-cell">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($history as $req)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $req->store->logo_url }}" class="w-7 h-7 rounded-lg object-cover" alt="">
                                    <span class="font-medium text-gray-900 text-sm">{{ $req->store->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($req->requested_currencies as $c)
                                        <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2 py-0.5 rounded-full">{{ $c }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if($req->status === 'approved')
                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full">Approved</span>
                                @else
                                    <span class="bg-red-50 text-red-600 text-xs font-bold px-2.5 py-1 rounded-full">Rejected</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-400 text-xs max-w-[160px] truncate hidden md:table-cell">
                                {{ $req->admin_note ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-gray-400 text-xs whitespace-nowrap hidden md:table-cell">
                                {{ $req->reviewed_at?->format('M j, Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
