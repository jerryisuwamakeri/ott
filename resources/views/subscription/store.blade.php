@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8 text-white text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h1 class="text-2xl font-black">Activate Your Store</h1>
            <p class="text-blue-200 mt-1 text-sm">{{ $store->name }}</p>
        </div>

        <div class="p-8">
            <div class="bg-gray-50 rounded-xl p-5 mb-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-semibold text-gray-900">Store Subscription</span>
                    <span class="text-2xl font-black text-gray-900">${{ number_format($fee, 2) }}<span class="text-sm font-normal text-gray-500">/month</span></span>
                </div>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg> Unlimited product listings</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg> Public store page & link</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg> Order chat management</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg> Admin-mediated transactions</li>
                </ul>
            </div>

            {{-- Bitcoin Payment Instructions --}}
            <div class="bg-orange-50 border border-orange-100 rounded-xl p-5 mb-6">
                <h3 class="font-bold text-orange-800 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                    Pay with Bitcoin
                </h3>
                <p class="text-sm text-orange-700 mb-3">Send exactly <strong>${{ number_format($fee, 2) }} USD worth of Bitcoin</strong> to:</p>
                <div class="bg-white rounded-lg p-3 font-mono text-sm text-gray-800 break-all border border-orange-100 select-all cursor-pointer"
                    onclick="navigator.clipboard.writeText('{{ $admin_wallet }}'); this.textContent = 'Copied!'">
                    {{ $admin_wallet }}
                </div>
                <p class="text-xs text-orange-600 mt-2">Click the address to copy it. After sending, paste your transaction hash below.</p>
            </div>

            <form method="POST" action="{{ route('subscription.submit', $store) }}">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bitcoin Transaction Hash *</label>
                        <input type="text" name="btc_tx_hash" required
                            class="w-full border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono"
                            placeholder="e.g. a1b2c3d4e5f6...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">BTC Amount Sent *</label>
                        <input type="number" name="btc_amount" step="0.00000001" required
                            class="w-full border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="0.00000000">
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-4 mt-6">
                    Submit Payment for Verification
                </button>
                <p class="text-xs text-gray-400 text-center mt-3">The admin will verify your transaction within 24 hours and activate your store.</p>
            </form>
        </div>
    </div>
</div>
@endsection
