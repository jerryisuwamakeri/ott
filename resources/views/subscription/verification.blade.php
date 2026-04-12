@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10" x-data="{ selectedPlan: '1month' }">

    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to dashboard
    </a>

    <h1 class="text-2xl font-bold text-gray-900 mb-1">Business Verification</h1>
    <p class="text-sm text-gray-500 mb-6">{{ $store->name }} — Get your verification badge</p>

    {{-- What you get --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 mb-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">What you get</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm text-gray-600">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Blue ✓ badge on your store name</span>
            </div>
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Featured in Verified Stores</span>
            </div>
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-gray-900 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Higher buyer trust &amp; conversion</span>
            </div>
        </div>
    </div>

    {{-- Plan selector --}}
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Choose a plan</p>
    <div class="grid grid-cols-3 gap-3 mb-6">

        {{-- 1 Month --}}
        <label :class="selectedPlan === '1month' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
               class="relative bg-white border rounded-2xl p-4 cursor-pointer transition-all block">
            <input type="radio" name="plan_select" value="1month" x-model="selectedPlan" class="sr-only">
            <p class="text-xs font-semibold text-gray-500 mb-2">1 Month</p>
            <p class="text-xl font-bold text-gray-900">$7.50</p>
            <p class="text-xs text-gray-400 mt-0.5">billed monthly</p>
            <div :class="selectedPlan === '1month' ? 'opacity-100' : 'opacity-0'"
                 class="absolute top-3 right-3 w-3 h-3 bg-gray-900 rounded-full transition-opacity"></div>
        </label>

        {{-- 6 Months --}}
        <label :class="selectedPlan === '6months' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
               class="relative bg-white border rounded-2xl p-4 cursor-pointer transition-all block">
            <input type="radio" name="plan_select" value="6months" x-model="selectedPlan" class="sr-only">
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-500 text-white text-xs font-bold px-2.5 py-0.5 rounded-full whitespace-nowrap shadow-sm">23% OFF</span>
            <p class="text-xs font-semibold text-gray-500 mb-2">6 Months</p>
            <p class="text-xl font-bold text-gray-900">$34.65</p>
            <p class="text-xs text-gray-400 line-through mt-0.5">$45.00</p>
            <div :class="selectedPlan === '6months' ? 'opacity-100' : 'opacity-0'"
                 class="absolute top-3 right-3 w-3 h-3 bg-gray-900 rounded-full transition-opacity"></div>
        </label>

        {{-- 1 Year --}}
        <label :class="selectedPlan === '1year' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
               class="relative bg-white border rounded-2xl p-4 cursor-pointer transition-all block">
            <input type="radio" name="plan_select" value="1year" x-model="selectedPlan" class="sr-only">
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-xs font-bold px-2.5 py-0.5 rounded-full whitespace-nowrap shadow-sm">30% OFF</span>
            <p class="text-xs font-semibold text-gray-500 mb-2">1 Year</p>
            <p class="text-xl font-bold text-gray-900">$63.00</p>
            <p class="text-xs text-gray-400 line-through mt-0.5">$90.00</p>
            <div :class="selectedPlan === '1year' ? 'opacity-100' : 'opacity-0'"
                 class="absolute top-3 right-3 w-3 h-3 bg-gray-900 rounded-full transition-opacity"></div>
        </label>

    </div>

    {{-- Step 1: Pay --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-4">
        <div class="flex items-center gap-3 mb-5">
            <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">1</span>
            <p class="font-semibold text-gray-900 text-sm">Complete payment on Flutterwave</p>
        </div>

        {{-- 1 Month pay block --}}
        <div x-show="selectedPlan === '1month'" x-cloak>
            <p class="text-sm text-gray-500 mb-4 pl-9">You're paying <strong>$7.50</strong> for the 1 Month plan.</p>
            <a href="https://flutterwave.com/pay/njislbgjnnh9" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Pay $7.50 — 1 Month
            </a>
        </div>

        {{-- 6 Months pay block --}}
        <div x-show="selectedPlan === '6months'" x-cloak>
            <p class="text-sm text-gray-500 mb-3 pl-9">You're paying <strong>$34.65</strong> for 6 months of access.</p>
            <div class="pl-9 mb-4">
                <div class="inline-flex items-center gap-3 bg-orange-50 border border-orange-100 rounded-xl px-4 py-2.5">
                    <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-md">23% OFF</span>
                    <div class="text-sm">
                        <span class="text-orange-800 font-semibold">You save $10.35</span>
                        <span class="text-orange-500 ml-1 text-xs">vs monthly billing</span>
                    </div>
                </div>
            </div>
            <a href="https://flutterwave.com/pay/qpqtqumc2epa" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Pay $34.65 — 6 Months (23% off)
            </a>
        </div>

        {{-- 1 Year pay block --}}
        <div x-show="selectedPlan === '1year'" x-cloak>
            <p class="text-sm text-gray-500 mb-3 pl-9">You're paying <strong>$63.00</strong> for a full year of access.</p>
            <div class="pl-9 mb-4">
                <div class="inline-flex items-center gap-3 bg-gray-950 rounded-xl px-4 py-2.5">
                    <span class="bg-white text-gray-900 text-xs font-bold px-2 py-0.5 rounded-md">30% OFF</span>
                    <div class="text-sm">
                        <span class="text-white font-semibold">You save $27.00</span>
                        <span class="text-gray-400 ml-1 text-xs">vs monthly billing</span>
                    </div>
                </div>
            </div>
            <a href="https://flutterwave.com/pay/ftgwfvmcaul3" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 w-full bg-gray-950 hover:bg-gray-800 text-white font-bold py-3.5 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Pay $63.00 — 1 Year (30% off)
            </a>
        </div>

        <p class="text-xs text-gray-400 text-center mt-2.5">Opens in a new tab · Card, bank transfer &amp; mobile money accepted</p>
    </div>

    {{-- Step 2: Upload proof --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">2</span>
            <p class="font-semibold text-gray-900 text-sm">Upload your payment screenshot</p>
        </div>
        <p class="text-sm text-gray-500 mb-5 pl-9">Screenshot the Flutterwave confirmation and upload it. Admin verifies and activates your badge.</p>

        <form method="POST" action="{{ route('subscription.submit', $store) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="verification">
            <input type="hidden" name="plan" x-bind:value="selectedPlan">

            @if($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3 mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-4" x-data="{ name: '' }">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Payment Screenshot <span class="text-red-400">*</span></label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-gray-400 transition-colors cursor-pointer"
                     @click="$refs.fileInput.click()">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm text-gray-500" x-text="name || 'Click to upload screenshot'"></p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 5 MB</p>
                    <input x-ref="fileInput" type="file" name="payment_proof" accept="image/*" required class="hidden"
                           @change="name = $event.target.files[0]?.name">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Transaction Reference <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                <input type="text" name="payment_ref" value="{{ old('payment_ref') }}"
                    class="input-base" placeholder="e.g. FLW-LIVE-xxxxxxxx">
                <p class="text-xs text-gray-400 mt-1">Found in your Flutterwave confirmation email.</p>
            </div>

            {{-- Summary --}}
            <div class="bg-gray-50 rounded-xl px-4 py-3 mb-4 text-sm text-gray-600">
                Submitting for:
                <strong x-text="selectedPlan === '1month' ? '1 Month — $7.50' : (selectedPlan === '6months' ? '6 Months — $34.65 (23% off)' : '1 Year — $63.00 (30% off)')"></strong>
            </div>

            <button type="submit" class="btn-primary w-full py-3.5 text-sm">
                Submit Proof &amp; Request Verification
            </button>
            <p class="text-xs text-gray-400 text-center mt-3">Admin verifies and activates your badge — typically within a few hours.</p>
        </form>
    </div>

</div>
@endsection
