@extends('layouts.app')

@section('content')
{{-- Store Banner --}}
<div class="relative">
    @if($store->banner)
        <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $store->banner_url }}')"></div>
    @else
        <div class="h-48 bg-gradient-to-r from-gray-800 to-gray-900"></div>
    @endif
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</div>

<div class="max-w-5xl mx-auto px-4 -mt-12 relative">
    {{-- Store Header --}}
    <div class="flex items-end gap-5 mb-6">
        <img src="{{ $store->logo_url }}" class="w-24 h-24 rounded-2xl border-4 border-white shadow-lg object-cover bg-white" alt="{{ $store->name }}">
        <div class="flex-1 pb-2">
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-black text-gray-900">{{ $store->name }}</h1>
                @if($store->is_verified)
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20" title="Verified Store">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                @endif
            </div>
            <p class="text-gray-500 text-sm">{{ $store->category ?? 'General Store' }} • {{ $store->products->count() }} products</p>
        </div>
    </div>

    @if($store->description)
        <p class="text-gray-600 text-sm mb-8 max-w-2xl">{{ $store->description }}</p>
    @endif

    {{-- Products Grid --}}
    @if($store->products->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <p>No products listed yet.</p>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($store->products as $product)
                <div class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition-shadow group">
                    <a href="{{ route('products.show', $product) }}">
                        <div class="aspect-square overflow-hidden bg-gray-100">
                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $product->name }}">
                        </div>
                    </a>
                    <div class="p-3">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-sm text-gray-900 hover:text-orange-500 line-clamp-2 block">{{ $product->name }}</a>
                        <div class="flex items-center justify-between mt-2">
                            <p class="font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                            @auth
                                <a href="{{ route('chat.order', $product) }}" class="btn-primary text-xs px-3 py-1.5">Order</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary text-xs px-3 py-1.5">Order</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
