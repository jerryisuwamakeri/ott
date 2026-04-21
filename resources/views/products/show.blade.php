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
            <div class="aspect-[4/5] bg-gray-100 rounded-2xl overflow-hidden mb-3" x-data="{ active: 0 }">
                @if(count($product->images ?? []) > 0)
                    @foreach($product->images as $i => $img)
                        @php $imgUrl = str_starts_with($img, 'http') ? $img : asset('storage/' . $img); @endphp
                        <img src="{{ $imgUrl }}" class="w-full h-full object-cover" x-show="active === {{ $i }}" alt="{{ $product->name }}">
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
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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

            {{-- Tags --}}
            @if($product->tags && count($product->tags) > 0)
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($product->tags as $tag)
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">#{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            {{-- Order Button --}}
            @if($product->in_stock)
                @auth
                    @if(!auth()->user()->isAdmin())
                        <div class="flex gap-3">
                            <a href="{{ route('chat.order', $product) }}"
                                class="flex-1 block text-center btn-primary font-bold py-4 rounded-2xl text-lg">
                                Order This Product
                            </a>
                            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="flex-shrink-0">
                                @csrf
                                <button type="submit" title="{{ $product->isWishlisted() ? 'Remove from wishlist' : 'Save to wishlist' }}"
                                        class="h-full px-4 rounded-2xl border {{ $product->isWishlisted() ? 'bg-red-50 border-red-200 text-red-500' : 'border-gray-200 text-gray-400 hover:text-red-500 hover:border-red-200' }} transition-colors">
                                    <svg class="w-6 h-6" fill="{{ $product->isWishlisted() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                        <p class="text-xs text-gray-400 text-center mt-3">Clicking Order opens a chat with OTT admin who will handle your order personally.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="w-full block text-center btn-primary font-bold py-4 rounded-2xl text-lg">
                        Login to Order
                    </a>
                @endauth
            @else
                <div class="flex gap-3">
                    <div class="flex-1 text-center bg-gray-200 text-gray-500 font-bold py-4 rounded-2xl cursor-not-allowed">
                        Out of Stock
                    </div>
                    @auth
                        @if(!auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="flex-shrink-0">
                                @csrf
                                <button type="submit" title="{{ $product->isWishlisted() ? 'Remove from wishlist' : 'Save to wishlist' }}"
                                        class="h-full px-4 rounded-2xl border {{ $product->isWishlisted() ? 'bg-red-50 border-red-200 text-red-500' : 'border-gray-200 text-gray-400 hover:text-red-500 hover:border-red-200' }} transition-colors">
                                    <svg class="w-6 h-6" fill="{{ $product->isWishlisted() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            @endif

            {{-- Bitcoin info --}}
            <div class="mt-6 p-4 bg-gray-50 border border-gray-100 rounded-xl flex items-center gap-3">
                <svg class="w-8 h-8 flex-shrink-0" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="16" r="16" fill="#F7931A"/>
                    <path d="M22.6 13.9c.3-2.1-1.3-3.2-3.5-4l.7-2.8-1.7-.4-.7 2.7c-.5-.1-.9-.2-1.4-.3l.7-2.7-1.7-.4-.7 2.8c-.4-.1-.8-.2-1.1-.2v0l-2.3-.6-.4 1.8s1.3.3 1.2.3c.7.2.8.6.8 1l-.8 3.3c0 .1.1.1.1.2h-.1l-1.2 4.6c-.1.2-.3.6-.9.4.0.0-1.2-.3-1.2-.3l-.8 2 2.2.5c.4.1.8.2 1.2.3l-.7 2.8 1.7.4.7-2.8c.5.1 1 .3 1.5.4l-.7 2.8 1.7.4.7-2.8c2.9.5 5 .3 5.9-2.3.7-2-.0-3.2-1.5-3.9 1.1-.3 1.9-1 2.1-2.6zM19.2 19.9c-.5 2-3.8 1-4.9.7l.9-3.5c1.1.3 4.5.8 4 2.8zm.5-6.1c-.5 1.8-3.3 1-4.2.7l.8-3.2c.9.2 3.8.7 3.4 2.5z" fill="white"/>
                </svg>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">Paid via Bitcoin</p>
                    <p class="text-gray-500 text-xs mt-0.5">Payment is sent to the admin's Bitcoin wallet after order confirmation. Globally accessible, no banking required.</p>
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
