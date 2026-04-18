@extends('layouts.app')
@section('title', 'All Stores')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-black text-gray-900 mb-2">All Stores</h1>
    <p class="text-gray-500 mb-8">Discover verified and active stores on OTT.</p>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($stores as $store)
            <a href="{{ route('stores.show', $store) }}" class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition-shadow group">
                @if($store->banner)
                    <div class="h-24 bg-cover bg-center" style="background-image: url('{{ $store->banner_url }}')"></div>
                @else
                    <div class="h-24 bg-gradient-to-br from-blue-600 to-gray-900"></div>
                @endif
                <div class="p-4 -mt-8">
                    <img src="{{ $store->logo_url }}" class="w-14 h-14 rounded-xl border-2 border-white shadow-sm object-cover bg-white mb-3" alt="{{ $store->name }}">
                    <div class="flex items-center gap-1">
                        <p class="font-bold text-sm text-gray-900 group-hover:text-orange-500 truncate">{{ $store->name }}</p>
                        @if($store->is_verified)
                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $store->products_count }} products</p>
                </div>
            </a>
        @empty
            <div class="col-span-4 text-center py-16 text-gray-400">No stores yet.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $stores->links() }}</div>
</div>
@endsection
