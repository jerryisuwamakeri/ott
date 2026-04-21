@extends('layouts.app')
@section('title', 'Dashboard — OTT')

@section('content')
@php
    $sub = $store->activeSubscription;
@endphp

<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $store->name }}</h1>
            <p class="text-sm text-gray-400 mt-0.5">{{ now()->format('l, F j Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('seller.chat-admin') }}"
               class="inline-flex items-center gap-1.5 btn-secondary text-sm px-4 py-2 rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Chat Admin
            </a>
            <a href="{{ route('stores.show', $store) }}" class="btn-secondary text-sm px-4 py-2 rounded-xl">View store</a>
            <a href="{{ route('seller.analytics') }}" class="inline-flex items-center gap-1.5 btn-secondary text-sm px-4 py-2 rounded-xl">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Analytics
            </a>
            @if($store->is_active)
                <a href="{{ route('products.create') }}" class="btn-primary text-sm px-4 py-2 rounded-xl">+ Add product</a>
            @endif
        </div>
    </div>

    {{-- ════════════════════════════════════════
         STORE SUBSCRIPTION SECTION
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-gray-900">Store Subscription</p>
                <p class="text-xs text-gray-400 mt-0.5">Required to publish your store and receive orders</p>
            </div>
            {{-- Status pill --}}
            @if($store->is_active)
                <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Inactive
                </span>
            @endif
        </div>

        @if($store->is_active && $sub)
            <div class="px-5 py-4 flex items-center gap-4">
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Plan</p>
                        <p class="font-semibold text-gray-900">$2.50 / month</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Renews</p>
                        <p class="font-semibold text-gray-900">{{ $sub->expires_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Days left</p>
                        <p class="font-semibold {{ now()->diffInDays($sub->expires_at) < 7 ? 'text-orange-500' : 'text-gray-900' }}">
                            {{ max(0, now()->diffInDays($sub->expires_at)) }} days
                        </p>
                    </div>
                </div>
                @if(now()->diffInDays($sub->expires_at) < 7)
                    <button onclick="flwPayStore()" class="btn-accent text-xs px-4 py-2 rounded-xl flex-shrink-0">Renew $2.50</button>
                @endif
            </div>
        @else
            <div class="px-5 py-4 flex items-center justify-between gap-4">
                <p class="text-sm text-gray-500">Activate your store to list products and receive orders.</p>
                <a href="#plans" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-500 hover:text-orange-600 transition-colors flex-shrink-0">
                    Activate — $2.50 →
                </a>
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════
         VERIFICATION STATUS CARD
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                @if($store->is_verified)
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Business Verification Badge</p>
                        @php $activeVerifCard = \App\Models\StoreSubscription::where('store_id', $store->id)->where('type','verification')->where('status','active')->latest()->first(); @endphp
                        <p class="text-xs text-gray-400 mt-0.5">Active{{ $activeVerifCard ? ' · expires ' . $activeVerifCard->expires_at->format('M d, Y') : '' }} · Blue ✓ badge visible on your store</p>
                    </div>
                @else
                    <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Business Verification Badge</p>
                        <p class="text-xs text-gray-400 mt-0.5">Not verified · Get a blue ✓ badge and priority in search results</p>
                    </div>
                @endif
            </div>
            @if($store->is_verified)
                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full flex-shrink-0">
                    <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg> Verified
                </span>
            @else
                <a href="#plans" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-500 hover:text-orange-600 transition-colors flex-shrink-0">
                    Get verified →
                </a>
            @endif
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Products</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['in_stock'] }} in stock</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Total Orders</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['completed_orders'] }} completed</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Pending</p>
            <p class="text-3xl font-bold {{ $stats['pending_orders'] > 0 ? 'text-orange-500' : 'text-gray-900' }}">{{ $stats['pending_orders'] }}</p>
            <p class="text-xs text-gray-400 mt-1">awaiting action</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Earnings</p>
            <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['total_earnings'], 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">after platform fee</p>
        </div>
    </div>

    {{-- ── Chart + Store card ── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-1">Orders</h3>
            <p class="text-xs text-gray-400 mb-4">Last 6 months</p>
            <canvas id="ordersChart" height="130"></canvas>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5 flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <img src="{{ $store->logo_url }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100" alt="">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <p class="font-bold text-gray-900 text-sm truncate">{{ $store->name }}</p>
                        @if($store->is_verified)
                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400">{{ $store->category ?: 'No category' }}</p>
                </div>
            </div>
            @if($store->category)
                <span class="self-start text-xs px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full mb-3">{{ $store->category }}</span>
            @endif
            <p class="text-sm text-gray-500 flex-1 line-clamp-3">{{ $store->description ?: 'No description yet.' }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('stores.show', $store) }}" class="text-xs px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors w-full text-center">View Store</a>
            </div>
        </div>
    </div>

    {{-- ── Products ── --}}
    <div class="bg-white rounded-2xl border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900">Products <span class="text-gray-400 font-normal">({{ $store->products->count() }})</span></h3>
            @if($store->is_active)
                <a href="{{ route('products.create') }}" class="btn-primary text-xs px-3 py-2 rounded-lg">+ Add</a>
            @endif
        </div>
        @if($store->products->isEmpty())
            <div class="py-12 text-center text-gray-400">
                @if($store->is_active)
                    <p class="text-sm mb-2">No products yet.</p>
                    <a href="{{ route('products.create') }}" class="text-sm text-orange-500 hover:text-orange-600 font-medium">Add your first product →</a>
                @else
                    <p class="text-sm">Activate your store to list products.</p>
                @endif
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($store->products as $product)
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <img src="{{ $product->first_image }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100 flex-shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full {{ $product->in_stock ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-500' }}">{{ $product->in_stock ? 'In stock' : 'Out of stock' }}</span>
                        <div class="flex gap-3">
                            <a href="{{ route('products.edit', $product) }}" class="text-xs text-gray-500 hover:text-gray-900 font-medium">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 hover:text-red-600" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── Recent Orders ── --}}
    <div class="bg-white rounded-2xl border border-gray-100">
        <div class="px-5 py-4 border-b border-gray-50">
            <h3 class="text-sm font-bold text-gray-900">Recent Orders</h3>
        </div>
        @if($recentOrders->isEmpty())
            <div class="py-12 text-center text-sm text-gray-400">No orders yet.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-50">
                            <th class="text-left text-xs font-semibold text-gray-400 px-5 py-3">Ref</th>
                            <th class="text-left text-xs font-semibold text-gray-400 px-3 py-3">Buyer</th>
                            <th class="text-left text-xs font-semibold text-gray-400 px-3 py-3">Product</th>
                            <th class="text-right text-xs font-semibold text-gray-400 px-3 py-3">Price</th>
                            <th class="text-right text-xs font-semibold text-gray-400 px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-mono text-xs text-gray-400">{{ $order->reference_code }}</td>
                            <td class="px-3 py-3 text-sm text-gray-700">{{ $order->buyer?->name ?? '—' }}</td>
                            <td class="px-3 py-3 text-sm text-gray-600 max-w-[140px] truncate">{{ $order->product?->name ?? 'Unknown product' }}</td>
                            <td class="px-3 py-3 text-right text-sm font-semibold text-gray-900">
                                {{ $order->product ? '$' . number_format($order->product->price, 2) : '—' }}
                            </td>
                            <td class="px-5 py-3 text-right">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-50 text-green-700' :
                                       ($order->status === 'awaiting_payment' ? 'bg-orange-50 text-orange-700' :
                                       ($order->status === 'payment_confirmed' ? 'bg-blue-50 text-blue-700' :
                                       ($order->status === 'cancelled' ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600'))) }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════
         UPGRADE PLANS SECTION
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden" id="plans" x-data="{ verifPlan: '1month' }">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-gray-900">Upgrade Plans</p>
                <p class="text-xs text-gray-400 mt-0.5">Activation required first · Verification is optional but recommended</p>
            </div>
            <a href="{{ route('page.pricing') }}" class="text-xs font-semibold text-orange-500 hover:text-orange-600 transition-colors">
                Full pricing →
            </a>
        </div>

        <div class="p-5 space-y-5">

            {{-- ── Step 1: Store Activation ── --}}
            <div class="border {{ $store->is_active ? 'border-green-200 bg-green-50/40' : 'border-gray-200' }} rounded-2xl p-5">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-bold bg-gray-900 text-white px-2 py-0.5 rounded-full">Step 1</span>
                            @if($store->is_active)
                                <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">Active</span>
                            @else
                                <span class="text-xs font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded-full">Required first step</span>
                            @endif
                        </div>
                        <p class="font-bold text-gray-900">Activate Your Store</p>
                        <p class="text-xs text-gray-500 mt-0.5">Create your store, list products, and receive orders from buyers worldwide. Paid monthly.</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-2xl font-extrabold text-gray-900">$2.50</p>
                        <p class="text-xs text-gray-400">per month</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-4 gap-y-1.5 mb-5 text-sm text-gray-600">
                    <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-gray-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Public storefront on OTT</span>
                    <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-gray-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Unlimited product listings</span>
                    <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-gray-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Order management dashboard</span>
                    <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-gray-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Chat with buyers via admin</span>
                    <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-gray-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> 3% platform fee on orders</span>
                </div>

                @if($store->is_active && $sub)
                    <div class="flex items-center gap-3 text-sm">
                        <span class="flex items-center gap-1.5 text-green-700 font-semibold"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg> Store active · expires {{ $sub->expires_at->format('M d, Y') }}</span>
                        @if($sub->expires_at->diffInDays(now()) < 7)
                            <button onclick="flwPayStore()" class="ml-auto text-xs font-bold bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-xl transition-colors">
                                Renew — $2.50
                            </button>
                        @endif
                    </div>
                @else
                    <div>
                        <button onclick="flwPayStore()"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-xl transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Pay $2.50 — Activate Store
                        </button>
                        <p class="text-xs text-gray-400 mt-2">Instant activation · Card, bank transfer, mobile money · Powered by Flutterwave</p>
                        <div id="store-pay-msg" class="hidden text-sm font-semibold text-green-600 py-2 mt-1"></div>
                    </div>
                @endif
            </div>

            {{-- ── Step 2: Business Verification ── --}}
            <div class="border {{ $store->is_verified ? 'border-blue-200 bg-blue-50/30' : 'border-gray-200' }} rounded-2xl p-5">
                <div class="flex items-start gap-4 mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-bold bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Step 2</span>
                            <span class="text-xs font-medium text-gray-400">Optional</span>
                            @if($store->is_verified)
                                <span class="text-xs font-bold bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">✓ Verified</span>
                            @endif
                        </div>
                        <p class="font-bold text-gray-900">Business Verification</p>
                        <p class="text-xs text-gray-500 mt-0.5">Get a verified badge on your store. Buyers trust verified sellers — it increases conversions significantly. Save more with longer plans.</p>
                    </div>
                </div>

                @if($store->is_verified)
                    @php $activeVerif = \App\Models\StoreSubscription::where('store_id', $store->id)->where('type','verification')->where('status','active')->latest()->first(); @endphp
                    <div class="flex items-center gap-3 text-sm mb-4">
                        <span class="flex items-center gap-1.5 font-semibold text-blue-600"><svg class="w-4 h-4" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg> Verified badge active{{ $activeVerif ? ' · expires ' . $activeVerif->expires_at->format('M d, Y') : '' }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mb-4">Renew early to extend your coverage — the new period adds on top of your current expiry.</p>
                @endif

                {{-- Plan selector --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">

                    {{-- 1 Month --}}
                    <label :class="verifPlan === '1month' ? 'border-gray-900 ring-2 ring-gray-900 bg-gray-50' : 'border-gray-200 hover:border-gray-400 bg-white'"
                           class="relative border rounded-xl p-4 cursor-pointer transition-all block">
                        <input type="radio" value="1month" x-model="verifPlan" class="sr-only">
                        <p class="text-xs font-semibold text-gray-400 mb-1">1 Month</p>
                        <p class="text-xl font-extrabold text-gray-900">$7.50</p>
                        <p class="text-xs text-gray-400 mt-0.5">billed monthly</p>
                        <ul class="text-xs text-gray-500 space-y-1 mt-3">
                            <li>✓ Verified badge on your store</li>
                            <li>✓ Priority in search results</li>
                            <li>✓ 1 month coverage</li>
                        </ul>
                        <div :class="verifPlan==='1month'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-gray-900 rounded-full transition-opacity"></div>
                    </label>

                    {{-- 6 Months --}}
                    <label :class="verifPlan === '6months' ? 'border-orange-400 ring-2 ring-orange-400 bg-orange-50/50' : 'border-orange-200 hover:border-orange-400 bg-white'"
                           class="relative border-2 rounded-xl p-4 cursor-pointer transition-all block">
                        <input type="radio" value="6months" x-model="verifPlan" class="sr-only">
                        <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full whitespace-nowrap">23% OFF · POPULAR</span>
                        <p class="text-xs font-semibold text-orange-500 mb-1">6 Months</p>
                        <p class="text-xl font-extrabold text-gray-900">$34.65</p>
                        <p class="text-xs text-gray-400 mt-0.5">$5.78/mo · <span class="text-orange-600 font-semibold">Save $10.35</span></p>
                        <ul class="text-xs text-gray-500 space-y-1 mt-3">
                            <li>✓ Verified badge on your store</li>
                            <li>✓ Priority in search results</li>
                            <li>✓ 6 months coverage</li>
                            <li>✓ You save $10.35 vs monthly</li>
                        </ul>
                        <div :class="verifPlan==='6months'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-orange-500 rounded-full transition-opacity"></div>
                    </label>

                    {{-- 1 Year --}}
                    <label :class="verifPlan === '1year' ? 'border-gray-800 ring-2 ring-gray-800 bg-gray-900' : 'border-gray-700 hover:border-gray-900 bg-gray-900'"
                           class="relative border-2 rounded-xl p-4 cursor-pointer transition-all block">
                        <input type="radio" value="1year" x-model="verifPlan" class="sr-only">
                        <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-white text-gray-900 text-[10px] font-extrabold px-2 py-0.5 rounded-full whitespace-nowrap">30% OFF · BEST VALUE</span>
                        <p class="text-xs font-semibold text-gray-400 mb-1">1 Year</p>
                        <p class="text-xl font-extrabold text-white">$63.00</p>
                        <p class="text-xs text-gray-400 mt-0.5">$5.25/mo · <span class="text-orange-400 font-semibold">Save $27.00</span></p>
                        <ul class="text-xs text-gray-500 space-y-1 mt-3">
                            <li>✓ Verified badge on your store</li>
                            <li>✓ Priority in search results</li>
                            <li>✓ 12 months coverage</li>
                            <li>✓ You save $27.00 vs monthly</li>
                        </ul>
                        <div :class="verifPlan==='1year'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-white rounded-full transition-opacity"></div>
                    </label>

                </div>

                {{-- Dynamic pay button --}}
                <button @click="flwPayVerif(verifPlan)"
                        :disabled="{{ $store->is_active ? 'false' : 'true' }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 disabled:opacity-40 disabled:cursor-not-allowed text-white font-bold px-6 py-3 rounded-xl transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span x-text="verifPlan === '1month' ? 'Pay $7.50 — 1 Month' : (verifPlan === '6months' ? 'Pay $34.65 — 6 Months' : 'Pay $63.00 — 1 Year')"></span>
                </button>
                @if(!$store->is_active)
                    <p class="text-xs text-amber-600 mt-2">Activate your store first (Step 1) before purchasing a verification badge.</p>
                @else
                    <p class="text-xs text-gray-400 mt-2">Instant badge activation · Card, bank transfer, mobile money · Powered by Flutterwave</p>
                @endif
                <div id="verif-pay-msg" class="hidden text-sm font-semibold text-green-600 py-2 mt-1"></div>
            </div>

        </div>
    </div>

    {{-- ════════════════════════════════════════
         INCOMING ORDERS SECTION (from admin)
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-gray-900">Incoming Orders</p>
                <p class="text-xs text-gray-400 mt-0.5">Admin-linked orders — confirm availability and mark delivered after payment</p>
            </div>
        </div>
        <div style="height: 420px;">
            <livewire:seller-order-portal :store="$store" />
        </div>
    </div>

    {{-- ════════════════════════════════════════
         STORE SETTINGS: HOLIDAY MODE + SLUG
    ════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Holiday Mode --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-gray-900">Holiday Mode</p>
                    <p class="text-xs text-gray-400 mt-0.5">Pause your store with a message</p>
                </div>
                @if($store->holiday_mode)
                    <span class="text-xs font-bold bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full">On Holiday</span>
                @else
                    <span class="text-xs font-bold bg-green-50 text-green-700 px-2.5 py-1 rounded-full">Active</span>
                @endif
            </div>
            <form method="POST" action="{{ route('stores.holiday', $store) }}" class="px-5 py-4 space-y-3">
                @csrf
                <textarea name="holiday_message" rows="2" placeholder="Tell buyers when you'll be back…"
                          class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none">{{ $store->holiday_message }}</textarea>
                <button type="submit"
                        class="w-full text-sm font-semibold py-2 rounded-xl transition-colors {{ $store->holiday_mode ? 'bg-green-500 hover:bg-green-600 text-white' : 'bg-amber-500 hover:bg-amber-600 text-white' }}">
                    {{ $store->holiday_mode ? 'Resume Store' : 'Enable Holiday Mode' }}
                </button>
            </form>
        </div>

        {{-- Custom Store Slug --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <p class="text-sm font-bold text-gray-900">Custom Store URL</p>
                <p class="text-xs text-gray-400 mt-0.5">Set a memorable slug for your store link</p>
            </div>
            <form method="PATCH" action="{{ route('stores.custom-slug', $store) }}" class="px-5 py-4 space-y-3">
                @method('PATCH')
                @csrf
                <div>
                    <label class="text-xs font-semibold text-gray-500 block mb-1">Your store URL</label>
                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-orange-400">
                        <span class="text-xs text-gray-400 bg-gray-50 px-3 py-2.5 border-r border-gray-200 whitespace-nowrap">/stores/</span>
                        <input type="text" name="custom_slug" value="{{ $store->custom_slug }}"
                               placeholder="{{ $store->slug }}"
                               class="flex-1 text-sm px-3 py-2.5 outline-none bg-transparent"
                               pattern="[a-z0-9\-]+" title="Only lowercase letters, numbers, and hyphens">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Lowercase letters, numbers, hyphens only. Leave blank to use default.</p>
                </div>
                <button type="submit" class="w-full text-sm font-semibold py-2 rounded-xl bg-gray-900 hover:bg-gray-700 text-white transition-colors">
                    Save URL
                </button>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         BTC PAYOUT SETTINGS
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <p class="text-sm font-bold text-gray-900">Payout Settings</p>
            <p class="text-xs text-gray-400 mt-0.5">How you receive earnings from completed orders.</p>
        </div>
        <div class="px-5 py-5">
            <div class="flex items-start gap-3 bg-orange-50 border border-orange-100 rounded-xl p-4">
                <svg class="w-5 h-5 text-orange-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                <div>
                    <p class="text-sm font-semibold text-orange-800">Admin will contact you for your BTC address</p>
                    <p class="text-xs text-orange-700 mt-1">After an order is completed, our admin will reach out to you directly to collect your Bitcoin payout address before sending your earnings.</p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: {
        labels: {!! $ordersChart->pluck('month')->toJson() !!},
        datasets: [{
            label: 'Orders',
            data: {!! $ordersChart->pluck('count')->toJson() !!},
            backgroundColor: 'rgba(17,24,39,0.08)',
            borderColor: 'rgb(17,24,39)',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#9ca3af' } },
            y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11 }, color: '#9ca3af', stepSize: 1 } }
        }
    }
});
</script>

{{-- Flutterwave inline checkout --}}
<script src="https://checkout.flutterwave.com/v3.js"></script>
<script>
const FLW_PUBLIC_KEY = "{{ config('justinex.flw_public_key') }}";
const FLW_STORE_ID   = {{ $store->id }};
const FLW_USER_EMAIL = "{{ auth()->user()->email }}";
const FLW_USER_NAME  = "{{ auth()->user()->name }}";
const FLW_CSRF       = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function flwVerify(transactionId, txRef, type, extra) {
    const body = { transaction_id: transactionId, tx_ref: txRef, ...extra };
    return fetch('/flutterwave/verify-' + type, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': FLW_CSRF },
        body: JSON.stringify(body)
    }).then(r => r.json());
}

// ── Store subscription ──────────────────────────────────────────
function flwPayStore() {
    const txRef = 'SUB-' + FLW_STORE_ID + '-store-1month-' + Date.now();
    FlutterwaveCheckout({
        public_key: FLW_PUBLIC_KEY,
        tx_ref: txRef,
        amount: 2.50,
        currency: 'USD',
        payment_options: 'card,banktransfer,ussd',
        customer: { email: FLW_USER_EMAIL, name: FLW_USER_NAME },
        customizations: { title: 'Store Activation', description: 'Activate your OTT store — $2.50/month', logo: '/logo.jpeg' },
        callback: function(data) {
            if (data.status === 'successful') {
                const msgEl = document.getElementById('store-pay-msg');
                if (msgEl) { msgEl.textContent = 'Verifying payment…'; msgEl.classList.remove('hidden'); }
                flwVerify(data.transaction_id, data.tx_ref, 'subscription', {
                    store_id: FLW_STORE_ID, type: 'store', plan: '1month'
                }).then(result => {
                    if (result.success) {
                        if (msgEl) msgEl.textContent = '✅ Store activated! Refreshing…';
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        if (msgEl) msgEl.textContent = '⚠️ ' + (result.message || 'Verification failed. Contact support.');
                    }
                }).catch(() => {
                    if (msgEl) msgEl.textContent = '⚠️ Network error. Contact support with ref: ' + data.tx_ref;
                });
            }
        },
        onclose: function() {}
    });
}

// ── Verification subscription ───────────────────────────────────
const VERIF_PLANS = {
    '1month':  { amount: 7.50,  label: '1 Month Verification' },
    '6months': { amount: 34.65, label: '6 Months Verification (23% off)' },
    '1year':   { amount: 63.00, label: '1 Year Verification (30% off)' },
};

function flwPayVerif(plan) {
    const p     = VERIF_PLANS[plan] || VERIF_PLANS['1month'];
    const txRef = 'SUB-' + FLW_STORE_ID + '-verification-' + plan + '-' + Date.now();
    FlutterwaveCheckout({
        public_key: FLW_PUBLIC_KEY,
        tx_ref: txRef,
        amount: p.amount,
        currency: 'USD',
        payment_options: 'card,banktransfer,ussd',
        customer: { email: FLW_USER_EMAIL, name: FLW_USER_NAME },
        customizations: { title: p.label, description: 'OTT Business Verification Badge', logo: '/logo.jpeg' },
        callback: function(data) {
            if (data.status === 'successful') {
                const msgEl = document.getElementById('verif-pay-msg');
                if (msgEl) { msgEl.textContent = 'Verifying payment…'; msgEl.classList.remove('hidden'); }
                flwVerify(data.transaction_id, data.tx_ref, 'subscription', {
                    store_id: FLW_STORE_ID, type: 'verification', plan: plan
                }).then(result => {
                    if (result.success) {
                        if (msgEl) msgEl.textContent = '✅ Verified! Refreshing…';
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        if (msgEl) msgEl.textContent = '⚠️ ' + (result.message || 'Verification failed. Contact support.');
                    }
                }).catch(() => {
                    if (msgEl) msgEl.textContent = '⚠️ Network error. Contact support with ref: ' + data.tx_ref;
                });
            }
        },
        onclose: function() {}
    });
}
</script>
@endpush
@endsection
