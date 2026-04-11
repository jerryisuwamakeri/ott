@extends('layouts.app')

@section('title', 'About OTT — Order Through Trenz')
@section('meta_description', 'Learn about OTT — a personal Bitcoin-powered marketplace where every order is handled directly by our admin for a safe, seamless experience.')

@section('content')

{{-- Hero --}}
<section class="bg-white pt-20 pb-16 border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <p class="section-label">Our Story</p>
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-6">
            A marketplace built on<br class="hidden md:block"> <span class="text-orange-500">trust and simplicity</span>
        </h1>
        <p class="text-lg text-gray-500 leading-relaxed max-w-2xl mx-auto">
            OTT (Order Through Trenz) was created with one goal — to make online buying and selling personal again. No faceless algorithms, no disputes left unresolved. Every order is personally coordinated by our admin.
        </p>
    </div>
</section>

{{-- Mission --}}
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <p class="section-label">Our Mission</p>
                <h2 class="section-heading mb-5">Personal commerce, not platform noise</h2>
                <p class="text-gray-500 leading-relaxed mb-4">
                    Most marketplaces leave buyers and sellers to figure things out on their own — leading to scams, miscommunication, and frustration. OTT is different.
                </p>
                <p class="text-gray-500 leading-relaxed mb-4">
                    Our admin acts as a trusted intermediary for every single transaction. Buyers chat directly with admin, admin sources the product from the right seller, collects Bitcoin payment, and releases funds to the seller only after successful delivery.
                </p>
                <p class="text-gray-500 leading-relaxed">
                    This keeps everyone safe — and makes every deal feel personal.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div class="bg-orange-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Escrow-like Safety</h3>
                    <p class="text-sm text-gray-500">Funds held by admin until order is confirmed</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Bitcoin Payments</h3>
                    <p class="text-sm text-gray-500">Global, borderless, no bank required</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Real-time Chat</h3>
                    <p class="text-sm text-gray-500">Direct line to admin — always responsive</p>
                </div>
                <div class="bg-orange-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Verified Stores</h3>
                    <p class="text-sm text-gray-500">Sellers reviewed and badged by admin</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- How It Works --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="section-label">The Process</p>
            <h2 class="section-heading">How OTT works</h2>
        </div>
        <div class="space-y-6">
            @foreach([
                ['01', 'Browse & Select', 'Explore verified stores and products from sellers across the platform. Find exactly what you need.'],
                ['02', 'Chat with Admin', 'Hit "Order" and open a direct chat with our admin. Tell us what you want, how many, any special requirements.'],
                ['03', 'Admin Finds the Seller', 'Our admin reaches out to the right seller on your behalf, confirms availability, and negotiates the best deal.'],
                ['04', 'Send Bitcoin Payment', 'Admin sends you the Bitcoin wallet address. You pay, submit the transaction hash as proof.'],
                ['05', 'Delivery & Release', 'Once delivery is confirmed, admin releases payment to the seller minus our small platform fee. Done.'],
            ] as [$num, $title, $desc])
            <div class="flex items-start gap-6 bg-white rounded-2xl p-6 border border-gray-100">
                <div class="w-12 h-12 bg-orange-500 text-white font-bold text-lg rounded-xl flex items-center justify-center flex-shrink-0">{{ $num }}</div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-1">{{ $title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-14">
            <p class="section-label">What We Stand For</p>
            <h2 class="section-heading">Our core values</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">People First</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Commerce is about people, not platforms. We put human connection at the center of every transaction.</p>
            </div>
            <div class="text-center">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Full Transparency</h3>
                <p class="text-sm text-gray-500 leading-relaxed">No hidden fees. Our platform fee is a flat {{ config('justinex.platform_fee_percent', 10) }}% — openly disclosed on every order.</p>
            </div>
            <div class="text-center">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Global Reach</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Bitcoin removes borders. Anyone, anywhere can buy or sell on OTT — no bank account required.</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 bg-gray-950">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <div class="inline-flex bg-white rounded-2xl px-4 py-2 mb-6">
            <img src="/logo.jpeg" alt="OTT" class="h-10 w-auto">
        </div>
        <h2 class="text-3xl font-bold text-white mb-4">Ready to experience OTT?</h2>
        <p class="text-gray-400 mb-8">Join hundreds of buyers and sellers who trust OTT for safe, personal commerce.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('register') }}" class="btn-primary px-8 py-3 text-sm">Create Free Account</a>
            <a href="{{ url('/') }}" class="btn-secondary px-8 py-3 text-sm bg-transparent border-gray-700 text-gray-300 hover:bg-gray-800 hover:border-gray-600">Browse Marketplace</a>
        </div>
    </div>
</section>

@endsection
