@extends('layouts.app')
@section('title', 'My Wishlist')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Wishlist</h1>
        <span class="text-sm text-gray-400">{{ $items->count() }} item{{ $items->count() !== 1 ? 's' : '' }}</span>
    </div>

    @if($items->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
            <svg class="w-12 h-12 mx-auto text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <p class="text-gray-500 font-medium">Your wishlist is empty</p>
            <a href="{{ route('stores.index') }}" class="mt-4 inline-block text-sm text-orange-500 hover:underline">Browse stores</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($items as $item)
                @php $product = $item->product; @endphp
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden group">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ $product->first_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <form action="{{ route('wishlist.remove', $item) }}" method="POST" class="absolute top-2 right-2">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 bg-white/90 hover:bg-red-50 rounded-full flex items-center justify-center shadow text-red-400 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
                            </button>
                        </form>
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-400 mb-1">{{ $product->store->name }}</p>
                        <h3 class="font-semibold text-gray-900 text-sm line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-orange-500 font-bold mt-2">${{ number_format($product->price, 2) }}</p>
                        <div class="flex gap-2 mt-3">
                            <a href="{{ route('products.show', $product) }}" class="flex-1 text-center text-sm bg-gray-900 text-white rounded-xl py-2 hover:bg-gray-700 transition-colors">View</a>
                            @auth
                            <a href="{{ route('chat.order', $product) }}" class="flex-1 text-center text-sm bg-orange-500 text-white rounded-xl py-2 hover:bg-orange-600 transition-colors">Order</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
