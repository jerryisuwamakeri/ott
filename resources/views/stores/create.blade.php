@extends('layouts.app')
@section('title', 'Create Store')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to home
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

        {{-- LEFT: Pricing info --}}
        <div class="lg:col-span-2 space-y-5">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Open Your Store</h1>
                <p class="text-sm text-gray-500 mt-1">Set up your storefront in minutes and start selling globally.</p>
            </div>

            {{-- Store subscription plan --}}
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
                <div class="px-5 pt-5 pb-4 border-b border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Step 1 — Create store</p>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Step 2 — Subscribe to activate</p>
                </div>
                <div class="p-5">
                    <div class="flex items-baseline gap-1 mb-1">
                        <span class="text-3xl font-bold text-gray-900">$2.50</span>
                        <span class="text-sm text-gray-400">/ month</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">Store Activation Plan</p>
                    <ul class="space-y-2.5 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Unlimited product listings
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Public store page &amp; shareable link
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Admin-managed order chat
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Crypto-based global payments
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Verification upsell --}}
            <div class="bg-gray-950 rounded-2xl p-5 text-white">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Also available</p>
                <p class="font-bold text-sm mb-1">Verification Badge</p>
                <p class="text-xs text-gray-400 mb-3">Add a blue ✓ badge to build buyer trust and get featured in verified stores.</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-xl font-bold">from $7.50</span>
                    <span class="text-xs text-gray-400">/ month</span>
                </div>
            </div>

            <p class="text-xs text-gray-400">Payment is processed via Flutterwave. Card, bank transfer and mobile money accepted.</p>
        </div>

        {{-- RIGHT: Store creation form --}}
        <div class="lg:col-span-3">
            <form method="POST" action="{{ route('stores.store') }}" enctype="multipart/form-data"
                  class="bg-white rounded-2xl border border-gray-200 p-8 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4 text-red-700 text-sm">
                        @foreach($errors->all() as $e) <p>• {{ $e }}</p> @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Store Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="input-base" placeholder="e.g. John's Electronics">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                    <textarea name="description" rows="3" class="input-base" placeholder="What do you sell?">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category</label>
                        <input type="text" name="category" value="{{ old('category') }}" class="input-base" placeholder="e.g. Electronics">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Location</label>
                        <input type="text" name="location" value="{{ old('location') }}" class="input-base" placeholder="City, Country">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="input-base">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="input-base">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Store Logo</label>
                        <input type="file" name="logo" accept="image/*"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Store Banner</label>
                        <input type="file" name="banner" accept="image/*"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-3.5 text-sm">
                    Create Store &amp; Continue to Payment →
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
