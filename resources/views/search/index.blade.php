@extends('layouts.app')
@section('title', 'Search')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <form action="{{ route('search') }}" method="GET" class="mb-8">
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search stores, products, categories…"
                   class="w-full pl-12 pr-4 py-4 text-base border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent shadow-sm" autofocus>
        </div>
    </form>

    @if(isset($q) && strlen($q) >= 2)
        @if($stores->isNotEmpty())
            <h2 class="text-lg font-bold text-gray-900 mb-3">Stores</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @foreach($stores as $store)
                    <a href="{{ route('stores.show', $store->slug) }}" class="flex items-center gap-3 bg-white rounded-2xl border border-gray-100 p-4 hover:border-orange-200 transition-colors">
                        <img src="{{ $store->logo_url }}" class="w-12 h-12 rounded-xl object-cover flex-shrink-0" alt="">
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-900 truncate">{{ $store->name }}</p>
                            <p class="text-xs text-gray-400">{{ $store->category }} · {{ $store->products_count }} products</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if($products->isNotEmpty())
            <h2 class="text-lg font-bold text-gray-900 mb-3">Products</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:border-orange-200 transition-colors group">
                        <div class="aspect-square overflow-hidden bg-gray-50">
                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $product->name }}">
                        </div>
                        <div class="p-3">
                            <p class="text-xs text-gray-400 truncate">{{ $product->store->name }}</p>
                            <p class="text-sm font-semibold text-gray-900 line-clamp-2 mt-0.5">{{ $product->name }}</p>
                            <p class="text-orange-500 font-bold text-sm mt-1">${{ number_format($product->price, 2) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        @endif

        @if($stores->isEmpty() && $products->isEmpty())
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <p class="text-gray-400 font-medium">No results for "<strong>{{ $q }}</strong>"</p>
                <p class="text-sm text-gray-300 mt-1">Try different keywords or browse our stores.</p>
            </div>
        @endif
    @else
        <div class="text-center py-16 text-gray-300">
            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-gray-400">Type at least 2 characters to search</p>
        </div>
    @endif
</div>
@endsection
