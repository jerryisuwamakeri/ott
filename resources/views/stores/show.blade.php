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
    <div class="flex items-end gap-4 mb-6">
        <img src="{{ $store->logo_url }}" class="w-16 h-16 sm:w-24 sm:h-24 rounded-2xl border-4 border-white shadow-lg object-cover bg-white flex-shrink-0" alt="{{ $store->name }}">
        <div class="flex-1 pb-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-black text-gray-900">{{ $store->name }}</h1>
                @if($store->is_verified)
                    <x-verified-badge class="w-6 h-6" />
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
                        <div class="aspect-[4/5] overflow-hidden bg-gray-100">
                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $product->name }}">
                        </div>
                    </a>
                    <div class="p-3">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-sm text-gray-900 hover:text-orange-500 line-clamp-2 block">{{ $product->name }}</a>
                        <div class="flex items-center justify-between mt-2">
                            <p class="font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                            @auth
                                @if(!auth()->user()->isAdmin())
                                    <a href="{{ route('chat.order', $product) }}" class="btn-primary text-xs px-3 py-1.5">Order</a>
                                @endif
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
