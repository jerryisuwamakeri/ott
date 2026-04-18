@extends('layouts.app')
@section('title', 'Pricing — OTT')
@section('meta_description', 'Simple, transparent pricing. Start selling for $2.50/month. Get verified for $7.50/month, or save up to 30% with multi-month plans.')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-16">

    {{-- Header --}}
    <div class="text-center mb-14">
        <p class="text-xs font-bold tracking-widest text-orange-500 uppercase mb-3">Transparent Pricing</p>
        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Simple plans, no surprises</h1>
        <p class="text-gray-500 text-lg max-w-xl mx-auto">
            Sign up, pay on Flutterwave — card, bank transfer, mobile money, or crypto.
            Upload your proof and go live within 24 hours.
        </p>
    </div>

    {{-- ── Section 1: Store Activation ── --}}
    <div class="mb-16">
        <h2 class="text-xs font-bold tracking-widest text-gray-400 uppercase mb-6">Step 1 — Activate Your Store</h2>

        <div class="bg-white border-2 border-gray-900 rounded-2xl p-8 flex flex-col md:flex-row md:items-center gap-8">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <span class="bg-gray-900 text-white text-xs font-bold px-2.5 py-1 rounded-full">Required first step</span>
                </div>
                <h3 class="text-2xl font-extrabold text-gray-900 mb-1">Store Activation</h3>
                <p class="text-gray-500 text-sm mb-5">
                    Create your store, list products, and receive orders from buyers worldwide. Paid monthly.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Public storefront on OTT</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Unlimited product listings</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Order management dashboard</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Chat with buyers via admin</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>{{ config('justinex.platform_fee_percent', 10) }}% platform fee on completed orders</li>
                </ul>
            </div>

            <div class="md:w-64 flex-shrink-0 bg-gray-50 rounded-2xl p-6 text-center border border-gray-100">
                <p class="text-4xl font-extrabold text-gray-900 mb-1">$2.50</p>
                <p class="text-sm text-gray-400 mb-6">per month</p>
                @auth
                <a href="{{ route('seller.dashboard') }}"
                   class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-6 py-3 rounded-xl transition-colors text-center mb-3">
                    Go to Dashboard → Pay $2.50
                </a>
                @else
                <a href="{{ route('register') }}"
                   class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-6 py-3 rounded-xl transition-colors text-center mb-3">
                    Get started — $2.50/mo
                </a>
                @endauth
                <p class="text-xs text-gray-400">Pay on Flutterwave after signing up</p>
            </div>
        </div>
    </div>

    {{-- ── Section 2: Business Verification ── --}}
    <div>
        <h2 class="text-xs font-bold tracking-widest text-gray-400 uppercase mb-2">Step 2 — Business Verification (Optional)</h2>
        <p class="text-sm text-gray-500 mb-8">
            Get a verified badge on your store. Buyers trust verified sellers — it increases conversions significantly.
            Save more with longer plans.
        </p>

        <div class="grid md:grid-cols-3 gap-6">

            {{-- 1 Month --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
                <div class="mb-5">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">1 Month</p>
                    <p class="text-3xl font-extrabold text-gray-900 mb-0.5">$7.50</p>
                    <p class="text-sm text-gray-400">billed monthly</p>
                </div>
                <ul class="space-y-2 text-sm text-gray-600 mb-6 flex-1">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Verified badge on your store</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Priority in search results</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>1 month coverage</li>
                </ul>
                @auth
                <a href="{{ route('seller.dashboard') }}"
                   class="block w-full text-center border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Go to Dashboard → Pay $7.50
                </a>
                @else
                <a href="{{ route('register') }}"
                   class="block w-full text-center border border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Get started — $7.50
                </a>
                @endauth
            </div>

            {{-- 6 Months --}}
            <div class="relative bg-white border-2 border-orange-400 rounded-2xl p-6 flex flex-col">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                    <span class="bg-orange-500 text-white text-xs font-extrabold px-3 py-1 rounded-full whitespace-nowrap">
                        23% OFF · POPULAR
                    </span>
                </div>
                <div class="mb-5 mt-2">
                    <p class="text-xs font-bold text-orange-500 uppercase tracking-wide mb-2">6 Months</p>
                    <p class="text-3xl font-extrabold text-gray-900 mb-0.5">$34.65</p>
                    <p class="text-sm text-gray-400">$5.78/mo · <span class="text-orange-600 font-semibold">Save $10.35</span></p>
                </div>
                <ul class="space-y-2 text-sm text-gray-600 mb-6 flex-1">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Verified badge on your store</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Priority in search results</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>6 months coverage</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>You save $10.35 vs monthly</li>
                </ul>
                @auth
                <a href="{{ route('seller.dashboard') }}"
                   class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Go to Dashboard → Pay $34.65
                </a>
                @else
                <a href="{{ route('register') }}"
                   class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Get started — Save 23%
                </a>
                @endauth
            </div>

            {{-- 1 Year --}}
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 flex flex-col relative">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                    <span class="bg-gray-900 border border-gray-600 text-white text-xs font-extrabold px-3 py-1 rounded-full whitespace-nowrap">
                        30% OFF · BEST VALUE
                    </span>
                </div>
                <div class="mb-5 mt-2">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">1 Year</p>
                    <p class="text-3xl font-extrabold text-white mb-0.5">$63.00</p>
                    <p class="text-sm text-gray-500">$5.25/mo · <span class="text-orange-400 font-semibold">Save $27.00</span></p>
                </div>
                <ul class="space-y-2 text-sm text-gray-400 mb-6 flex-1">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Verified badge on your store</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>Priority in search results</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>12 months coverage</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>You save $27.00 vs monthly</li>
                </ul>
                @auth
                <a href="{{ route('seller.dashboard') }}"
                   class="block w-full text-center bg-white hover:bg-gray-100 text-gray-900 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Go to Dashboard → Pay $63.00
                </a>
                @else
                <a href="{{ route('register') }}"
                   class="block w-full text-center bg-white hover:bg-gray-100 text-gray-900 text-sm font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Get started — Save 30%
                </a>
                @endauth
            </div>

        </div>
    </div>

    {{-- ── How payment works ── --}}
    <div class="mt-16 bg-gray-50 border border-gray-100 rounded-2xl p-8">
        <h3 class="text-base font-bold text-gray-900 mb-6">How payment works</h3>
        <div class="grid md:grid-cols-3 gap-6 text-sm">
            <div class="flex gap-4">
                <div class="w-8 h-8 bg-orange-100 text-orange-600 font-extrabold rounded-full flex items-center justify-center flex-shrink-0 text-xs">1</div>
                <div>
                    <p class="font-semibold text-gray-800 mb-1">Sign up &amp; pay on Flutterwave</p>
                    <p class="text-gray-500">Create your account, then pay for your chosen plan via card, bank transfer, mobile money, or crypto.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-8 h-8 bg-orange-100 text-orange-600 font-extrabold rounded-full flex items-center justify-center flex-shrink-0 text-xs">2</div>
                <div>
                    <p class="font-semibold text-gray-800 mb-1">Upload your proof</p>
                    <p class="text-gray-500">Take a screenshot of your payment confirmation and upload it in your seller dashboard.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-8 h-8 bg-orange-100 text-orange-600 font-extrabold rounded-full flex items-center justify-center flex-shrink-0 text-xs">3</div>
                <div>
                    <p class="font-semibold text-gray-800 mb-1">Admin confirms</p>
                    <p class="text-gray-500">Our team reviews your proof within 24 hours and activates your plan. You're live!</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── CTA ── --}}
    <div class="mt-14 text-center">
        <p class="text-gray-500 text-sm mb-5">Ready to start selling?</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a href="{{ route('seller.dashboard') }}" class="btn-primary px-8 py-3 text-sm">Go to Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary px-8 py-3 text-sm">Create your store — $2.50/mo</a>
                <a href="{{ route('login') }}" class="btn-secondary px-8 py-3 text-sm rounded-xl">Sign in</a>
            @endauth
        </div>
    </div>

</div>
@endsection
