@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">

    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to dashboard
    </a>

    <h1 class="text-2xl font-bold text-gray-900 mb-1">Activate Your Store</h1>
    <p class="text-sm text-gray-500 mb-8">{{ $store->name }}</p>

    {{-- Plan card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">Store Activation</p>
                <p class="text-3xl font-bold text-gray-900">${{ number_format($plan['amount'], 2) }}<span class="text-sm font-normal text-gray-400"> / month</span></p>
            </div>
            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">Monthly</span>
        </div>
        <ul class="space-y-2 text-sm text-gray-600">
            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Unlimited product listings</li>
            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Public store page &amp; shareable link</li>
            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-900 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Admin-mediated order chat</li>
        </ul>
    </div>

    {{-- Step 1: Pay --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-4">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">1</span>
            <p class="font-semibold text-gray-900 text-sm">Complete payment on Flutterwave</p>
        </div>
        <p class="text-sm text-gray-500 mb-4 pl-9">Click the button below. You'll be taken to a secure Flutterwave page where you can pay by card, bank transfer or mobile money.</p>
        <a href="{{ $plan['link'] }}" target="_blank" rel="noopener"
           class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-xl transition-colors text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Pay ${{ number_format($plan['amount'], 2) }} with Flutterwave
        </a>
        <p class="text-xs text-gray-400 text-center mt-2">Opens in a new tab</p>
    </div>

    {{-- Step 2: Upload proof --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-6 h-6 rounded-full bg-gray-900 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">2</span>
            <p class="font-semibold text-gray-900 text-sm">Upload your payment screenshot</p>
        </div>
        <p class="text-sm text-gray-500 mb-5 pl-9">After completing payment, take a screenshot of the confirmation and upload it here. Admin will verify and activate your store.</p>

        <form method="POST" action="{{ route('subscription.submit', $store) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="store">
            <input type="hidden" name="plan" value="1month">

            @if($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3 mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-4" x-data="{ name: '' }">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Payment Screenshot <span class="text-red-400">*</span></label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-gray-300 transition-colors cursor-pointer"
                     @click="$refs.fileInput.click()">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-sm text-gray-500" x-text="name || 'Click to upload screenshot'"></p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 5 MB</p>
                    <input x-ref="fileInput" type="file" name="payment_proof" accept="image/*" required class="hidden"
                           @change="name = $event.target.files[0]?.name">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Transaction Reference <span class="text-gray-400 font-normal">(optional)</span></label>
                <input type="text" name="payment_ref" value="{{ old('payment_ref') }}"
                    class="input-base" placeholder="e.g. FLW-LIVE-xxxxxxxx">
                <p class="text-xs text-gray-400 mt-1">Found in your Flutterwave confirmation email.</p>
            </div>

            <button type="submit" class="btn-primary w-full py-3.5 text-sm">
                Submit Proof for Verification
            </button>
            <p class="text-xs text-gray-400 text-center mt-3">Admin verifies and activates your store — usually within a few hours.</p>
        </form>
    </div>

</div>
@endsection
