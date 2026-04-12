@extends('layouts.app')
@section('title', 'OTT — Order Through Trenz')

@section('content')

{{-- ─── Hero ───────────────────────────────────────────────────────────────── --}}
<section class="px-6 pt-16 pb-20">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end gap-12 lg:gap-20">

            {{-- Left: Headline --}}
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 bg-orange-50 border border-orange-100 rounded-full px-3.5 py-1.5 mb-8">
                    <span class="w-1.5 h-1.5 bg-orange-400 rounded-full"></span>
                    <span class="text-xs font-semibold text-orange-700">Every order handled personally</span>
                </div>

                <h1 class="text-[3.5rem] md:text-[4.5rem] lg:text-[5rem] font-black text-gray-950 leading-[0.93] tracking-tight mb-8">
                    Buy & sell<br>anything,<br><em class="not-italic text-orange-500">globally.</em>
                </h1>

                <p class="text-base md:text-lg text-gray-500 leading-relaxed max-w-lg mb-10">
                    OTT connects buyers and verified sellers through a real admin — no bots, no checkout forms.
                    Chat, confirm, and pay in crypto.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('stores.index') }}" class="btn-primary px-6 py-3">
                        Explore stores
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                           class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors flex items-center gap-1.5">
                            Create free account
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endguest
                </div>
            </div>

            {{-- Right: Trust strip --}}
            <div class="lg:max-w-[280px] w-full">
                <div class="bg-stone-50 rounded-2xl p-6 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white rounded-xl border border-gray-200 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Verified sellers only</p>
                            <p class="text-xs text-gray-500 mt-0.5">Every store reviewed by admin</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white rounded-xl border border-gray-200 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Crypto payments</p>
                            <p class="text-xs text-gray-500 mt-0.5">BTC, USDT, ETH & more</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white rounded-xl border border-gray-200 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Admin-protected escrow</p>
                            <p class="text-xs text-gray-500 mt-0.5">Funds held until delivery confirmed</p>
                        </div>
                    </div>
                    <div class="pt-1 border-t border-gray-200">
                        <p class="text-xs text-gray-400">Ships worldwide · No bank account needed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── Category Pills ─────────────────────────────────────────────────────── --}}
@if($categories->count() > 0)
<div class="px-6 pb-10">
    <div class="max-w-6xl mx-auto">
        <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
            <a href="{{ url('/') }}"
               class="flex-shrink-0 bg-gray-900 text-white text-xs font-semibold px-4 py-2 rounded-full">All</a>
            @foreach($categories as $cat)
                <a href="{{ url('/?category='.urlencode($cat)) }}"
                   class="flex-shrink-0 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium px-4 py-2 rounded-full transition-colors whitespace-nowrap">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ─── Featured Stores ────────────────────────────────────────────────────── --}}
@if($featuredStores->count() > 0)
<section class="px-6 py-10 bg-stone-50 border-y border-stone-100">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                <h2 class="font-bold text-gray-900">Verified stores</h2>
            </div>
            <a href="{{ route('stores.index') }}" class="text-sm text-gray-400 hover:text-orange-500 transition-colors font-medium">
                View all
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
            @foreach($featuredStores as $store)
                <a href="{{ route('stores.show', $store) }}"
                   class="bg-white rounded-xl p-4 text-center border border-stone-200 hover:border-orange-200 hover:shadow-sm transition-all group">
                    <img src="{{ $store->logo_url }}"
                         class="w-12 h-12 rounded-xl object-cover mx-auto mb-3 border border-gray-100"
                         alt="{{ $store->name }}">
                    <div class="flex items-center justify-center gap-1 mb-0.5">
                        <p class="font-semibold text-xs text-gray-900 group-hover:text-orange-500 transition-colors truncate">
                            {{ $store->name }}
                        </p>
                        @if($store->is_verified)
                            <svg class="w-3 h-3 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400">{{ $store->category ?? 'General' }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ─── Latest Products ────────────────────────────────────────────────────── --}}
<section class="px-6 py-14">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-end justify-between mb-8">
            <h2 class="text-xl font-bold text-gray-900">Latest listings</h2>
        </div>

        @if($latestProducts->isEmpty())
            <div class="text-center py-24 text-gray-400 border border-dashed border-gray-200 rounded-2xl">
                <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-sm mb-4">No products listed yet. Be the first to sell!</p>
                @guest
                    <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 text-sm">Get started</a>
                @endguest
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($latestProducts as $product)
                    <div class="group rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-lg transition-all duration-300">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="aspect-square overflow-hidden bg-stone-100">
                                <img src="{{ $product->first_image }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500"
                                     alt="{{ $product->name }}">
                            </div>
                        </a>
                        <div class="p-4">
                            <a href="{{ route('stores.show', $product->store) }}"
                               class="inline-flex items-center gap-1 mb-2">
                                <span class="text-xs text-gray-400 hover:text-orange-500 transition-colors">
                                    {{ $product->store->name }}
                                </span>
                                @if($product->store->is_verified)
                                    <svg class="w-3 h-3 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                @endif
                            </a>
                            <a href="{{ route('products.show', $product) }}"
                               class="font-semibold text-sm text-gray-900 hover:text-orange-500 transition-colors line-clamp-2 block leading-snug mb-3">
                                {{ $product->name }}
                            </a>
                            <div class="flex items-center justify-between">
                                <p class="font-bold text-gray-950">${{ number_format($product->price, 2) }}</p>
                                @auth
                                    <a href="{{ route('chat.order', $product) }}"
                                       class="btn-primary px-3.5 py-1.5 text-xs">
                                        Order
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="btn-primary px-3.5 py-1.5 text-xs">
                                        Order
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ─── How it works ───────────────────────────────────────────────────────── --}}
<section class="px-6 py-16 border-t border-gray-100">
    <div class="max-w-5xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 lg:gap-20 items-start">

            {{-- Left: heading --}}
            <div class="md:sticky md:top-24">
                <p class="text-xs font-semibold text-orange-500 uppercase tracking-widest mb-3">The process</p>
                <h2 class="text-3xl font-black text-gray-950 mb-4 leading-tight">
                    How an OTT order works
                </h2>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    No automated checkout. Every order flows through a real admin who coordinates between buyer and seller.
                </p>
                @guest
                    <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5">
                        Start buying
                    </a>
                @endguest
            </div>

            {{-- Right: steps --}}
            <div class="space-y-0">
                <div class="flex gap-5 pb-8 border-b border-gray-100">
                    <span class="text-4xl font-black text-gray-200 leading-none flex-shrink-0 w-10 pt-1">01</span>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-1.5">Find a product, hit Order</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Browse stores, pick what you want. Clicking Order opens a private chat thread with the OTT admin instantly.
                        </p>
                    </div>
                </div>
                <div class="flex gap-5 py-8 border-b border-gray-100">
                    <span class="text-4xl font-black text-gray-200 leading-none flex-shrink-0 w-10 pt-1">02</span>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-1.5">Admin contacts the seller</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Our admin reaches out to the seller's store, confirms availability, and coordinates delivery terms on your behalf.
                        </p>
                    </div>
                </div>
                <div class="flex gap-5 pt-8">
                    <span class="text-4xl font-black text-gray-200 leading-none flex-shrink-0 w-10 pt-1">03</span>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-1.5">Pay in crypto, done</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Send crypto to the admin's wallet. Once both parties confirm delivery, the seller receives their payout minus the platform fee.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── Platform numbers ────────────────────────────────────────────────────── --}}
<section class="px-6 py-16 bg-stone-50 border-y border-stone-100">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-0 md:divide-x md:divide-stone-200">
            <div class="text-center md:px-8">
                <p class="text-4xl font-black text-gray-950 tracking-tight">100%</p>
                <p class="text-sm text-gray-500 mt-2">Admin-handled</p>
            </div>
            <div class="text-center md:px-8">
                <p class="text-4xl font-black text-gray-950 tracking-tight">{{ config('justinex.platform_fee_percent', 10) }}%</p>
                <p class="text-sm text-gray-500 mt-2">Platform fee only</p>
            </div>
            <div class="text-center md:px-8">
                <p class="text-4xl font-black text-orange-500 tracking-tight">₿</p>
                <p class="text-sm text-gray-500 mt-2">Crypto payments</p>
            </div>
            <div class="text-center md:px-8">
                <p class="text-4xl font-black text-gray-950 tracking-tight">24/7</p>
                <p class="text-sm text-gray-500 mt-2">Admin availability</p>
            </div>
        </div>
    </div>
</section>

{{-- ─── For Sellers ─────────────────────────────────────────────────────────── --}}
<section class="px-6 py-20 bg-gray-950">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-xs font-semibold text-orange-400 uppercase tracking-widest mb-4">For sellers</p>
                <h2 class="text-4xl font-black text-white mb-5 leading-tight">
                    Your store.<br>Your products.<br>We handle the rest.
                </h2>
                <p class="text-gray-400 text-sm leading-relaxed mb-8">
                    List your products, set your prices, and let OTT admin connect you with buyers globally.
                    You get paid in crypto — every time.
                </p>
                <ul class="space-y-3 mb-8">
                    @foreach([
                        ['Open a store in minutes', 'No paperwork or approval delays'],
                        ['Unlimited products', 'List as many items as you want'],
                        ['Verified badge', 'Stand out with admin-approved verification'],
                        ['Crypto payouts', 'Receive Bitcoin or other currencies directly'],
                        ['Zero buyer calls', 'Admin handles all buyer communication'],
                    ] as [$title, $sub])
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-orange-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                        <div>
                            <p class="text-sm text-white font-medium">{{ $title }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $sub }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <div class="flex flex-wrap items-center gap-4">
                    @guest
                        <a href="{{ route('register') }}"
                           class="btn-accent px-6 py-3 text-sm">Start selling →</a>
                    @else
                        <a href="{{ route('stores.create') }}"
                           class="btn-accent px-6 py-3 text-sm">Open your store →</a>
                    @endguest
                    <span class="text-gray-600 text-sm">from $2.50/month</span>
                </div>
            </div>

            {{-- Metrics panel --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <p class="text-3xl font-black text-white mb-1">$2.50<span class="text-base font-normal text-gray-500">/mo</span></p>
                    <p class="text-xs text-gray-500 mt-1">Store activation</p>
                </div>
                <div class="bg-orange-500 rounded-2xl p-6">
                    <p class="text-3xl font-black text-white mb-1">{{ 100 - config('justinex.platform_fee_percent', 10) }}<span class="text-base font-normal text-orange-200">%</span></p>
                    <p class="text-xs text-orange-100 mt-1">You keep per sale</p>
                </div>
                <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
                    <p class="text-sm font-semibold text-white mb-0.5">Verification badge</p>
                    <p class="text-2xl font-black text-white">$7.50<span class="text-sm font-normal text-gray-500">/mo</span></p>
                    <p class="text-xs text-gray-600 mt-1">Up to 30% off on yearly</p>
                </div>
                <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
                    <p class="text-sm font-semibold text-white mb-2">Currencies</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach(['BTC', 'USDT', 'ETH', 'SOL'] as $coin)
                            <span class="bg-gray-800 text-gray-300 text-xs font-bold px-2 py-0.5 rounded-full border border-gray-700">{{ $coin }}</span>
                        @endforeach
                        <span class="text-gray-600 text-xs py-0.5">& more</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── Final CTA ───────────────────────────────────────────────────────────── --}}
<section class="px-6 py-20 border-t border-gray-100">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-4xl font-black text-gray-950 mb-4 leading-tight">
            Ready to start?
        </h2>
        <p class="text-gray-500 text-sm leading-relaxed mb-8 max-w-md mx-auto">
            Join OTT free. Browse stores as a buyer, or open your own store for just $2.50/month.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            @guest
                <a href="{{ route('register') }}" class="btn-primary px-7 py-3.5 w-full sm:w-auto">
                    Create free account
                </a>
            @else
                <a href="{{ route('stores.create') }}" class="btn-primary px-7 py-3.5 w-full sm:w-auto">
                    Open your store
                </a>
            @endguest
            <a href="{{ route('stores.index') }}"
               class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors flex items-center gap-1.5">
                Browse stores first
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
