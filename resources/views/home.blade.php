@extends('layouts.app')
@section('title', 'OTT — Order Through Trenz')

@section('content')

{{-- ─── Hero ───────────────────────────────────────────────────────────────── --}}
<section class="px-4 sm:px-6 pt-10 sm:pt-16 pb-14 sm:pb-20">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end gap-12 lg:gap-20">

            {{-- Left: Headline (buyer-focused) --}}
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 bg-orange-50 border border-orange-100 rounded-full px-3.5 py-1.5 mb-8">
                    <span class="w-1.5 h-1.5 bg-orange-400 rounded-full"></span>
                    <span class="text-xs font-semibold text-orange-700">Every order handled personally</span>
                </div>

                <h1 class="text-[2.6rem] sm:text-[3.5rem] md:text-[4.5rem] lg:text-[5rem] font-black text-gray-950 leading-[0.93] tracking-tight mb-8">
                    Buy & sell<br>anything,<br><em class="not-italic text-orange-500">globally.</em>
                </h1>

                <p class="text-base md:text-lg text-gray-500 leading-relaxed max-w-lg mb-10">
                    OTT connects buyers and verified sellers through a real admin — no bots, no checkout forms.
                    Chat, confirm, and pay in crypto.
                </p>

                <div class="flex flex-wrap items-center gap-3 mb-8">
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

                {{-- Trust strip (moved inline, horizontal on desktop) --}}
                <div class="flex flex-wrap gap-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span class="text-xs text-gray-500 font-medium">Verified sellers</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-orange-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                        <span class="text-xs text-gray-500 font-medium">Bitcoin payments</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span class="text-xs text-gray-500 font-medium">Admin escrow</span>
                    </div>
                </div>
            </div>

            {{-- Right: Seller panel (desktop) --}}
            <div class="lg:max-w-[340px] w-full">
                <div class="relative text-white" style="background: #0d0d0d; border-radius: 21px;">

                    <div class="p-10 sm:p-12 relative">

                        {{-- Live badge --}}
                        <div class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 mb-7 border" style="background: rgba(74,222,128,0.08); border-color: rgba(74,222,128,0.2);">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-400"></span>
                            </span>
                            <span class="text-xs font-semibold" style="color: #4ade80;">Sellers live now</span>
                        </div>

                        {{-- Label + heading --}}
                        <p class="text-[10px] font-bold text-orange-400 uppercase tracking-[0.15em] mb-2">For sellers</p>
                        <h3 class="text-[1.75rem] font-black leading-[1.1] tracking-tight mb-6" style="letter-spacing: -0.02em;">
                            Your store.<br>
                            <span style="color: #f97316;">We handle</span><br>
                            the buyers.
                        </h3>

                        {{-- Perks --}}
                        <ul class="space-y-3 mb-7">
                            @foreach([
                                ['🏪', 'Open a store in minutes'],
                                ['📦', 'Unlimited product listings'],
                                ['₿',  'Bitcoin payouts, every sale'],
                                ['💬', 'Admin handles all buyer comms'],
                            ] as [$icon, $perk])
                            <li class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 text-sm" style="background: rgba(255,255,255,0.06);">{{ $icon }}</span>
                                <span class="text-sm font-medium" style="color: #d1d5db;">{{ $perk }}</span>
                            </li>
                            @endforeach
                        </ul>

                        {{-- Divider --}}
                        <div class="mb-5" style="border-top: 1px solid rgba(255,255,255,0.07);"></div>

                        {{-- CTA --}}
                        @guest
                            <a href="{{ route('register') }}"
                               class="group flex items-center justify-between w-full px-5 py-3.5 rounded-xl font-bold text-sm transition-all duration-200"
                               style="background: #f97316;">
                                <span>Start selling</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('stores.create') }}"
                               class="group flex items-center justify-between w-full px-5 py-3.5 rounded-xl font-bold text-sm transition-all duration-200"
                               style="background: #f97316;">
                                <span>Open your store</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @endguest

                        {{-- Pricing note --}}
                        <div class="flex items-center justify-center gap-2 mt-4">
                            <span class="text-xs" style="color: #4b5563;">from</span>
                            <span class="text-xs font-bold" style="color: #9ca3af;">$2.50/month</span>
                            <span style="color: #374151; font-size: 10px;">·</span>
                            <span class="text-xs" style="color: #4b5563;">cancel anytime</span>
                        </div>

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
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
                            <svg class="w-3 h-3 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($latestProducts as $product)
                    <div class="group rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="aspect-[3/4] overflow-hidden bg-stone-100">
                                <img src="{{ $product->first_image }}"
                                     class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500"
                                     alt="{{ $product->name }}">
                            </div>
                        </a>
                        <div class="p-4 flex flex-col flex-1 gap-2">
                            <a href="{{ route('stores.show', $product->store) }}"
                               class="inline-flex items-center gap-1">
                                <span class="text-xs text-gray-400 hover:text-orange-500 transition-colors">
                                    {{ $product->store->name }}
                                </span>
                                @if($product->store->is_verified)
                                    <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </a>
                            <a href="{{ route('products.show', $product) }}"
                               class="font-semibold text-sm text-gray-900 hover:text-orange-500 transition-colors line-clamp-2 block leading-snug flex-1">
                                {{ $product->name }}
                            </a>
                            <div class="mt-auto pt-2 border-t border-gray-50 flex flex-col gap-1.5">
                                <p class="text-sm font-medium text-gray-500">${{ number_format($product->price, 2) }}</p>
                                @auth
                                    <a href="{{ route('chat.order', $product) }}"
                                       class="btn-primary w-full text-center py-2 text-xs">
                                        Order
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="btn-primary w-full text-center py-2 text-xs">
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
                    <span class="text-4xl font-black text-orange-500 leading-none flex-shrink-0 w-10 pt-1">01</span>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-1.5">Find a product, hit Order</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Browse stores, pick what you want. Clicking Order opens a private chat thread with the OTT admin instantly.
                        </p>
                    </div>
                </div>
                <div class="flex gap-5 py-8 border-b border-gray-100">
                    <span class="text-4xl font-black text-orange-500 leading-none flex-shrink-0 w-10 pt-1">02</span>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-1.5">Admin contacts the seller</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Our admin reaches out to the seller's store, confirms availability, and coordinates delivery terms on your behalf.
                        </p>
                    </div>
                </div>
                <div class="flex gap-5 pt-8">
                    <span class="text-4xl font-black text-orange-500 leading-none flex-shrink-0 w-10 pt-1">03</span>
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
                <p class="text-4xl font-black text-gray-950 tracking-tight">{{ config('justinex.platform_fee_percent', 3) }}%</p>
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
                        ['Bitcoin payouts', 'Receive BTC directly to your wallet'],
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
                    <p class="text-3xl font-black text-white mb-1">{{ 100 - config('justinex.platform_fee_percent', 3) }}<span class="text-base font-normal text-orange-200">%</span></p>
                    <p class="text-xs text-orange-100 mt-1">You keep per sale</p>
                </div>
                <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
                    <p class="text-sm font-semibold text-white mb-0.5">Verification badge</p>
                    <p class="text-2xl font-black text-white">$7.50<span class="text-sm font-normal text-gray-500">/mo</span></p>
                    <p class="text-xs text-gray-600 mt-1">Up to 30% off on yearly</p>
                </div>
                <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
                    <p class="text-sm font-semibold text-white mb-2">Payment</p>
                    <div class="flex items-center gap-2 mt-1">
                        <svg class="w-9 h-9 flex-shrink-0" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="16" r="16" fill="#F7931A"/>
                            <path d="M22.6 13.9c.3-2.1-1.3-3.2-3.5-4l.7-2.8-1.7-.4-.7 2.7c-.5-.1-.9-.2-1.4-.3l.7-2.7-1.7-.4-.7 2.8c-.4-.1-.8-.2-1.1-.2v0l-2.3-.6-.4 1.8s1.3.3 1.2.3c.7.2.8.6.8 1l-.8 3.3c0 .1.1.1.1.2h-.1l-1.2 4.6c-.1.2-.3.6-.9.4.0.0-1.2-.3-1.2-.3l-.8 2 2.2.5c.4.1.8.2 1.2.3l-.7 2.8 1.7.4.7-2.8c.5.1 1 .3 1.5.4l-.7 2.8 1.7.4.7-2.8c2.9.5 5 .3 5.9-2.3.7-2-.0-3.2-1.5-3.9 1.1-.3 1.9-1 2.1-2.6zM19.2 19.9c-.5 2-3.8 1-4.9.7l.9-3.5c1.1.3 4.5.8 4 2.8zm.5-6.1c-.5 1.8-3.3 1-4.2.7l.8-3.2c.9.2 3.8.7 3.4 2.5z" fill="white"/>
                        </svg>
                        <div>
                            <p class="text-sm font-bold text-white">Bitcoin only</p>
                            <p class="text-xs text-gray-500">BTC payments</p>
                        </div>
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
