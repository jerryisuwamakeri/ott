@extends('layouts.admin')
@section('title', 'Verification Management')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Store Verification</h1>
        <a href="{{ route('admin.verification.manual-log') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700">
            Manual Verification Log
        </a>
    </div>

    {{-- Search & Filter --}}
    <form class="flex gap-3 mb-6">
        <input name="search" value="{{ request('search') }}" type="text" placeholder="Search stores..."
            class="border rounded-lg px-4 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select name="filter" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">All Stores</option>
            <option value="verified" {{ request('filter') === 'verified' ? 'selected' : '' }}>Verified</option>
            <option value="unverified" {{ request('filter') === 'unverified' ? 'selected' : '' }}>Unverified</option>
            <option value="manual" {{ request('filter') === 'manual' ? 'selected' : '' }}>Manual Only</option>
        </select>
        <button type="submit" class="btn-primary px-4 py-2 text-sm">Filter</button>
    </form>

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
                @foreach($stores as $store)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $store->logo_url }}" class="w-9 h-9 rounded-lg object-cover" alt="">
                                <div>
                                    <p class="font-medium text-gray-900 flex items-center gap-1">
                                        {{ $store->name }}
                                        @if($store->is_verified)
                                            <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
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
                                <span class="px-2 py-1 rounded-full text-xs {{ $store->verification_type === 'manual' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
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
                                    <button type="submit"
                                        onclick="return confirm('Manually verify {{ addslashes($store->name) }}?')"
                                        class="btn-primary px-3 py-1.5 text-xs">
                                        Grant Verification
                                    </button>
                                </form>
                            @elseif($store->verification_type === 'manual')
                                @if($store->activeVerification)
                                    <form method="POST" action="{{ route('admin.verification.revoke', $store->activeVerification) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Revoke manual verification from {{ addslashes($store->name) }}?')"
                                            class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs hover:bg-red-200 font-medium">
                                            Revoke
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-xs text-gray-400">Paid ✓</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $stores->links() }}</div>
    </div>
</div>
@endsection
