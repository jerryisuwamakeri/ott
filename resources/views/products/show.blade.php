@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <button onclick="history.back()" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Go back
    </button>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        {{-- Product Images --}}
        <div>
            <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden mb-3" x-data="{ active: 0 }">
                @if(count($product->images ?? []) > 0)
                    @foreach($product->images as $i => $img)
                        <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover" x-show="active === {{ $i }}" alt="{{ $product->name }}">
                    @endforeach
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>
        </div>

        {{-- Product Info --}}
        <div>
            <a href="{{ route('stores.show', $product->store) }}" class="flex items-center gap-2 mb-4 group">
                <img src="{{ $product->store->logo_url }}" class="w-8 h-8 rounded-lg object-cover" alt="">
                <span class="text-sm text-gray-500 group-hover:text-orange-500">{{ $product->store->name }}</span>
                @if($product->store->is_verified)
                    <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                @endif
            </a>

            <h1 class="text-2xl font-black text-gray-900 mb-2">{{ $product->name }}</h1>

            <div class="flex items-center gap-3 mb-4">
                <p class="text-3xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                <span class="text-sm {{ $product->in_stock ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} px-2 py-1 rounded-full">
                    {{ $product->in_stock ? 'In Stock' : 'Out of Stock' }}
                </span>
            </div>

            @if($product->description)
                <p class="text-gray-600 mb-6 leading-relaxed">{{ $product->description }}</p>
            @endif

            {{-- Order Button --}}
            @if($product->in_stock)
                @auth
                    <a href="{{ route('chat.order', $product) }}"
                        class="w-full block text-center btn-primary font-bold py-4 rounded-2xl text-lg">
                        Order This Product
                    </a>
                    <p class="text-xs text-gray-400 text-center mt-3">Clicking Order opens a chat with OTT admin who will handle your order personally.</p>
                @else
                    <a href="{{ route('login') }}" class="w-full block text-center btn-primary font-bold py-4 rounded-2xl text-lg">
                        Login to Order
                    </a>
                @endauth
            @else
                <div class="w-full text-center bg-gray-200 text-gray-500 font-bold py-4 rounded-2xl cursor-not-allowed">
                    Out of Stock
                </div>
            @endif

            {{-- Bitcoin info --}}
            <div class="mt-6 p-4 bg-orange-50 rounded-xl flex items-start gap-3">
                <svg class="w-6 h-6 text-orange-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                <div>
                    <p class="font-semibold text-orange-800 text-sm">Bitcoin Payment</p>
                    <p class="text-orange-700 text-xs mt-0.5">Payment is made via Bitcoin to the admin's wallet after order confirmation. Globally accessible, no banking required.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->count() > 0)
        <div class="mt-16">
            <h2 class="text-xl font-bold text-gray-900 mb-5">More from this store</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($related as $r)
                    <a href="{{ route('products.show', $r) }}" class="group">
                        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden mb-2">
                            <img src="{{ $r->first_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="{{ $r->name }}">
                        </div>
                        <p class="text-xs font-medium text-gray-900 line-clamp-2">{{ $r->name }}</p>
                        <p class="text-sm font-bold text-gray-900">${{ number_format($r->price, 2) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
