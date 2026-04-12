@extends('layouts.app')
@section('title', 'Dashboard — OTT')

@section('content')
@php
    $sub         = $store->activeSubscription;
    $pendingSub  = \App\Models\StoreSubscription::where('store_id', $store->id)->where('type','store')->where('status','pending')->latest()->first();
    $pendingVerif= \App\Models\StoreSubscription::where('store_id', $store->id)->where('type','verification')->where('status','pending')->latest()->first();
    $storePlans  = [
        'link'   => 'https://flutterwave.com/pay/h3sawlkfgbpb',
        'amount' => 2.50,
    ];
    $verifPlans  = [
        '1month'  => ['label'=>'1 Month',   'amount'=>7.50,  'link'=>'https://flutterwave.com/pay/njislbgjnnh9', 'discount'=>null, 'saving'=>null,  'months'=>1],
        '6months' => ['label'=>'6 Months',  'amount'=>34.65, 'link'=>'https://flutterwave.com/pay/qpqtqumc2epa', 'discount'=>23,   'saving'=>10.35, 'months'=>6],
        '1year'   => ['label'=>'1 Year',    'amount'=>63.00, 'link'=>'https://flutterwave.com/pay/ftgwfvmcaul3', 'discount'=>30,   'saving'=>27.00, 'months'=>12],
    ];
@endphp

<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- ── Header ── --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">{{ $store->name }}</h1>
            <p class="text-sm text-gray-400 mt-0.5">{{ now()->format('l, F j Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('stores.show', $store) }}" class="btn-secondary text-sm px-4 py-2 rounded-xl">View store</a>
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
            @elseif($pendingSub)
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-amber-400 rounded-full"></span> Pending review
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Inactive
                </span>
            @endif
        </div>

        @if($store->is_active && $sub)
            {{-- Active state --}}
            <div class="px-5 py-4 flex items-center gap-4">
                <div class="flex-1 grid grid-cols-3 gap-4 text-sm">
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
                        <p class="font-semibold {{ $sub->expires_at->diffInDays(now()) < 7 ? 'text-orange-500' : 'text-gray-900' }}">
                            {{ max(0, now()->diffInDays($sub->expires_at)) }} days
                        </p>
                    </div>
                </div>
                @if($sub->expires_at->diffInDays(now()) < 7)
                    <a href="{{ $storePlans['link'] }}" target="_blank" class="btn-accent text-xs px-4 py-2 rounded-xl flex-shrink-0">Renew now</a>
                @endif
            </div>

        @elseif($pendingSub)
            {{-- Pending proof review --}}
            <div class="px-5 py-5 flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Payment proof submitted</p>
                    <p class="text-xs text-gray-500 mt-0.5">Submitted {{ $pendingSub->created_at->diffForHumans() }} · Admin is reviewing your proof. You'll be notified when activated.</p>
                    @if($pendingSub->payment_proof)
                        <a href="{{ asset('storage/'.$pendingSub->payment_proof) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-gray-900 mt-2 underline underline-offset-2">
                            View uploaded proof
                        </a>
                    @endif
                </div>
            </div>

        @else
            {{-- Subscribe form inline --}}
            <div class="p-5" x-data="{ showForm: false, fileName: '' }">
                <div class="flex items-start gap-5 mb-5">
                    <div class="flex-1">
                        <div class="flex items-baseline gap-1.5 mb-1">
                            <span class="text-2xl font-bold text-gray-900">$2.50</span>
                            <span class="text-sm text-gray-400">/ month</span>
                        </div>
                        <ul class="space-y-1.5 text-sm text-gray-500">
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Unlimited product listings</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Public store &amp; shareable link</li>
                            <li class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Admin-mediated order chat</li>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-2 flex-shrink-0">
                        <button onclick="flwPayStore()"
                           class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Pay $2.50 — Activate Now
                        </button>
                        <p class="text-xs text-gray-400 text-center">Instant activation after payment</p>
                    </div>
                </div>
                <div id="store-pay-msg" class="hidden text-sm font-semibold text-green-600 text-center py-2"></div>
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════
         VERIFICATION SECTION
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden" x-data="{ selectedPlan: '1month', showVerifForm: false, verifFile: '' }">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-gray-900">Business Verification Badge</p>
                <p class="text-xs text-gray-400 mt-0.5">Blue ✓ badge · featured in verified stores · more buyer trust</p>
            </div>
            @if($store->is_verified)
                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Verified
                </span>
            @elseif($pendingVerif)
                <span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 text-xs font-bold px-3 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 bg-purple-400 rounded-full"></span> Pending review
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full">
                    Not verified
                </span>
            @endif
        </div>

        @if($store->is_verified)
            <div class="px-5 py-4">
                <p class="text-sm text-gray-600">Your verification badge is active and visible on your store page.</p>
            </div>

        @elseif($pendingVerif)
            <div class="px-5 py-5 flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Verification proof under review</p>
                    <p class="text-xs text-gray-500 mt-0.5">Submitted {{ $pendingVerif->created_at->diffForHumans() }} · {{ $pendingVerif->plan }} plan · ${{ number_format($pendingVerif->amount, 2) }}</p>
                </div>
            </div>

        @else
            <div class="p-5">
                {{-- Plan cards --}}
                <div class="grid grid-cols-3 gap-3 mb-5">
                    {{-- 1 Month --}}
                    <label :class="selectedPlan === '1month' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
                           class="relative bg-white border rounded-xl p-3.5 cursor-pointer transition-all block">
                        <input type="radio" value="1month" x-model="selectedPlan" class="sr-only">
                        <p class="text-xs font-semibold text-gray-400 mb-1">1 Month</p>
                        <p class="text-lg font-bold text-gray-900">$7.50</p>
                        <p class="text-xs text-gray-400 mt-0.5">billed once</p>
                        <div :class="selectedPlan==='1month'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-gray-900 rounded-full transition-opacity"></div>
                    </label>

                    {{-- 6 Months --}}
                    <label :class="selectedPlan === '6months' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
                           class="relative bg-white border rounded-xl p-3.5 cursor-pointer transition-all block">
                        <input type="radio" value="6months" x-model="selectedPlan" class="sr-only">
                        <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full whitespace-nowrap">23% OFF</span>
                        <p class="text-xs font-semibold text-gray-400 mb-1">6 Months</p>
                        <p class="text-lg font-bold text-gray-900">$34.65</p>
                        <p class="text-xs text-gray-400 line-through mt-0.5">$45.00</p>
                        <div :class="selectedPlan==='6months'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-gray-900 rounded-full transition-opacity"></div>
                    </label>

                    {{-- 1 Year --}}
                    <label :class="selectedPlan === '1year' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
                           class="relative bg-white border rounded-xl p-3.5 cursor-pointer transition-all block">
                        <input type="radio" value="1year" x-model="selectedPlan" class="sr-only">
                        <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs font-bold px-2 py-0.5 rounded-full whitespace-nowrap">30% OFF</span>
                        <p class="text-xs font-semibold text-gray-400 mb-1">1 Year</p>
                        <p class="text-lg font-bold text-gray-900">$63.00</p>
                        <p class="text-xs text-gray-400 line-through mt-0.5">$90.00</p>
                        <div :class="selectedPlan==='1year'?'opacity-100':'opacity-0'"
                             class="absolute top-3 right-3 w-2.5 h-2.5 bg-gray-900 rounded-full transition-opacity"></div>
                    </label>
                </div>

                {{-- Savings callout for multi-month plans --}}
                <div x-show="selectedPlan === '6months'" x-cloak class="mb-2 flex items-center gap-2 px-1">
                    <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-md">23% OFF</span>
                    <span class="text-sm text-gray-600">You save <strong class="text-gray-900">$10.35</strong> vs monthly</span>
                </div>
                <div x-show="selectedPlan === '1year'" x-cloak class="mb-2 flex items-center gap-2 px-1">
                    <span class="bg-gray-900 text-white text-xs font-bold px-2 py-0.5 rounded-md">30% OFF</span>
                    <span class="text-sm text-gray-600">You save <strong class="text-gray-900">$27.00</strong> vs monthly</span>
                </div>

                {{-- FLW inline pay button --}}
                <button @click="flwPayVerif(selectedPlan)"
                        class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition-colors text-sm mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span x-text="selectedPlan === '1month' ? 'Pay $7.50 — 1 Month' : (selectedPlan === '6months' ? 'Pay $34.65 — 6 Months' : 'Pay $63.00 — 1 Year')"></span>
                </button>
                <p class="text-xs text-gray-400 text-center">Instant verification badge after payment · Card, bank &amp; mobile money</p>
                <div id="verif-pay-msg" class="hidden text-sm font-semibold text-green-600 text-center py-2 mt-2"></div>
            </div>
        @endif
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
                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400">@{{ $store->slug }}</p>
                </div>
            </div>
            @if($store->category)
                <span class="self-start text-xs px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full mb-3">{{ $store->category }}</span>
            @endif
            <p class="text-sm text-gray-500 flex-1 line-clamp-3">{{ $store->description ?: 'No description yet.' }}</p>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('stores.edit', $store) }}" class="btn-secondary text-xs px-3 py-2 rounded-lg flex-1 text-center">Edit</a>
                <a href="{{ route('stores.show', $store) }}" class="text-xs px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors flex-1 text-center">View</a>
            </div>
        </div>
    </div>

    {{-- ── Currencies ── --}}
    @php
        $allCurrencies = ['BTC'=>'Bitcoin','USDT'=>'Tether','ETH'=>'Ethereum','LTC'=>'Litecoin','BNB'=>'BNB','XRP'=>'XRP','SOL'=>'Solana','DOGE'=>'Dogecoin'];
        $currentCurrencies = $store->accepted_currencies ?? ['BTC'];
    @endphp
    <div class="bg-white rounded-2xl border border-gray-100 p-5" x-data="{ open: false }">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Accepted Currencies</h3>
                <p class="text-xs text-gray-400 mt-0.5">What your buyers pay with</p>
            </div>
            <button @click="open = !open" class="btn-secondary text-xs px-3 py-2 rounded-lg"><span x-text="open ? 'Cancel' : 'Change'"></span></button>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach($currentCurrencies as $code)
                <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                    {{ $code }} <span class="text-gray-400">{{ $allCurrencies[$code] ?? '' }}</span>
                </span>
            @endforeach
        </div>
        @if($pendingCurrencyRequest)
            <div class="mt-3 bg-amber-50 border border-amber-100 rounded-xl px-4 py-2.5 flex items-center gap-2 text-xs">
                <svg class="w-3.5 h-3.5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-amber-700 font-semibold">Pending: {{ implode(', ', $pendingCurrencyRequest->requested_currencies) }}</span>
                <span class="text-amber-500">· {{ $pendingCurrencyRequest->created_at->diffForHumans() }}</span>
            </div>
        @endif
        <div x-show="open" x-transition class="mt-4 border-t border-gray-50 pt-4">
            @if(!$pendingCurrencyRequest)
                <form method="POST" action="{{ route('stores.currency-request', $store) }}">
                    @csrf
                    <div class="grid grid-cols-4 gap-2 mb-4">
                        @foreach($allCurrencies as $code => $name)
                            <label class="cursor-pointer">
                                <input type="checkbox" name="currencies[]" value="{{ $code }}" class="sr-only peer" {{ in_array($code, $currentCurrencies) ? 'checked' : '' }}>
                                <div class="border-2 border-gray-200 peer-checked:border-gray-900 peer-checked:bg-gray-50 rounded-xl p-2.5 text-center transition-all">
                                    <p class="text-sm font-bold text-gray-700">{{ $code }}</p>
                                    <p class="text-xs text-gray-400">{{ $name }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="btn-primary text-sm px-5 py-2.5 rounded-xl">Submit Change Request</button>
                </form>
            @else
                <p class="text-sm text-amber-600 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">A change request is already pending. You can submit a new one after it's reviewed.</p>
            @endif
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
                            <th class="text-left text-xs font-semibold text-gray-400 px-5 py-3">Order</th>
                            <th class="text-left text-xs font-semibold text-gray-400 px-3 py-3">Buyer</th>
                            <th class="text-left text-xs font-semibold text-gray-400 px-3 py-3">Product</th>
                            <th class="text-right text-xs font-semibold text-gray-400 px-3 py-3">Total</th>
                            <th class="text-right text-xs font-semibold text-gray-400 px-3 py-3">Your cut</th>
                            <th class="text-right text-xs font-semibold text-gray-400 px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-mono text-xs text-gray-400">#{{ $order->order_number }}</td>
                            <td class="px-3 py-3 text-sm text-gray-700">{{ $order->buyer->name }}</td>
                            <td class="px-3 py-3 text-sm text-gray-600 max-w-[140px] truncate">{{ $order->product_name }}</td>
                            <td class="px-3 py-3 text-right text-sm font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-3 py-3 text-right text-sm font-semibold text-green-600">${{ number_format($order->seller_payout, 2) }}</td>
                            <td class="px-5 py-3 text-right">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-50 text-green-700' :
                                       ($order->status === 'awaiting_payment' ? 'bg-orange-50 text-orange-700' :
                                       ($order->status === 'cancelled' ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600')) }}">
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
         PLANS OVERVIEW SECTION
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-gray-900">All Plans</p>
                <p class="text-xs text-gray-400 mt-0.5">Pay on Flutterwave, upload proof — we activate within 24 hrs</p>
            </div>
            <a href="{{ route('page.pricing') }}" class="text-xs font-semibold text-orange-500 hover:text-orange-600 transition-colors">
                Full pricing page →
            </a>
        </div>

        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Store Activation --}}
            <div class="border border-gray-100 rounded-xl p-4 flex flex-col gap-3">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-1">Store Activation</p>
                    <p class="text-2xl font-extrabold text-gray-900">$2.50<span class="text-sm font-normal text-gray-400">/mo</span></p>
                </div>
                <ul class="text-xs text-gray-500 space-y-1 flex-1">
                    <li>✓ Public storefront</li>
                    <li>✓ Unlimited products</li>
                    <li>✓ Order dashboard</li>
                </ul>
                <a href="https://flutterwave.com/pay/h3sawlkfgbpb" target="_blank" rel="noopener noreferrer"
                   class="block text-center text-xs font-bold border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white px-3 py-2 rounded-lg transition-colors">
                    Pay $2.50
                </a>
            </div>

            {{-- Verification 1 Month --}}
            <div class="border border-gray-100 rounded-xl p-4 flex flex-col gap-3">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-1">Verification · 1 Month</p>
                    <p class="text-2xl font-extrabold text-gray-900">$7.50</p>
                </div>
                <ul class="text-xs text-gray-500 space-y-1 flex-1">
                    <li>✓ Verified badge</li>
                    <li>✓ Priority search</li>
                    <li>✓ 30 days coverage</li>
                </ul>
                <a href="https://flutterwave.com/pay/njislbgjnnh9" target="_blank" rel="noopener noreferrer"
                   class="block text-center text-xs font-bold border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white px-3 py-2 rounded-lg transition-colors">
                    Pay $7.50
                </a>
            </div>

            {{-- Verification 6 Months --}}
            <div class="border-2 border-orange-300 rounded-xl p-4 flex flex-col gap-3 relative">
                <div class="absolute -top-2.5 left-3">
                    <span class="bg-orange-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full">23% OFF</span>
                </div>
                <div class="mt-1">
                    <p class="text-xs font-bold text-orange-500 uppercase tracking-wide mb-1">Verification · 6 Months</p>
                    <p class="text-2xl font-extrabold text-gray-900">$34.65</p>
                    <p class="text-xs text-orange-600 font-semibold">Save $10.35</p>
                </div>
                <ul class="text-xs text-gray-500 space-y-1 flex-1">
                    <li>✓ Verified badge</li>
                    <li>✓ Priority search</li>
                    <li>✓ 6 months coverage</li>
                </ul>
                <a href="https://flutterwave.com/pay/qpqtqumc2epa" target="_blank" rel="noopener noreferrer"
                   class="block text-center text-xs font-bold bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg transition-colors">
                    Pay $34.65 · Save 23%
                </a>
            </div>

            {{-- Verification 1 Year --}}
            <div class="bg-gray-900 rounded-xl p-4 flex flex-col gap-3 relative">
                <div class="absolute -top-2.5 left-3">
                    <span class="bg-white text-gray-900 text-[10px] font-extrabold px-2 py-0.5 rounded-full">30% OFF</span>
                </div>
                <div class="mt-1">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-1">Verification · 1 Year</p>
                    <p class="text-2xl font-extrabold text-white">$63.00</p>
                    <p class="text-xs text-orange-400 font-semibold">Save $27.00</p>
                </div>
                <ul class="text-xs text-gray-500 space-y-1 flex-1">
                    <li class="text-gray-400">✓ Verified badge</li>
                    <li class="text-gray-400">✓ Priority search</li>
                    <li class="text-gray-400">✓ 12 months coverage</li>
                </ul>
                <a href="https://flutterwave.com/pay/ftgwfvmcaul3" target="_blank" rel="noopener noreferrer"
                   class="block text-center text-xs font-bold bg-white hover:bg-gray-100 text-gray-900 px-3 py-2 rounded-lg transition-colors">
                    Pay $63.00 · Save 30%
                </a>
            </div>

        </div>

        <div class="px-5 pb-4 text-xs text-gray-400 text-center">
            Payments are processed instantly via Flutterwave. Your plan activates automatically after payment.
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
         BTC PAYOUT SETTINGS
    ════════════════════════════════════════ --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <p class="text-sm font-bold text-gray-900">Payout Settings</p>
            <p class="text-xs text-gray-400 mt-0.5">Your Bitcoin address for receiving order payouts. Admin sends BTC after each completed delivery.</p>
        </div>
        <div class="px-5 py-5">
            @if(session('payout_success'))
                <div class="bg-green-50 border border-green-100 text-green-700 text-sm rounded-xl px-4 py-3 mb-4">{{ session('payout_success') }}</div>
            @endif
            <form method="POST" action="{{ route('seller.payout.save') }}" class="flex gap-3 items-end">
                @csrf
                <input type="hidden" name="store_id" value="{{ $store->id }}">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bitcoin (BTC) Wallet Address</label>
                    <input type="text" name="payout_btc_address"
                           value="{{ old('payout_btc_address', $store->payout_btc_address) }}"
                           placeholder="bc1q… or 1A… or 3J…"
                           class="input-base font-mono text-sm">
                    <p class="text-xs text-gray-400 mt-1">Admin will send your earnings here after buyer confirms receipt. Double-check this address.</p>
                </div>
                <button type="submit" class="btn-primary px-5 py-3 text-sm flex-shrink-0 rounded-xl">Save Address</button>
            </form>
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
