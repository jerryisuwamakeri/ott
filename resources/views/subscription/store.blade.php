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

    {{-- Payment card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6" id="payment-box">
        <p class="font-semibold text-gray-900 text-sm mb-1">Complete payment</p>
        <p class="text-sm text-gray-500 mb-5">Pay securely with card, bank transfer, or mobile money. Your store activates instantly after payment.</p>

        <div id="pay-error" class="hidden bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3 mb-4"></div>

        <button id="pay-btn"
                onclick="launchFlutterwave()"
                class="btn-primary w-full py-3.5 text-sm font-bold flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Pay ${{ number_format($plan['amount'], 2) }} — Activate Now
        </button>

        <div id="pay-loading" class="hidden text-center py-4">
            <svg class="animate-spin w-6 h-6 text-orange-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
            <p class="text-sm text-gray-500">Verifying payment…</p>
        </div>

        <p class="text-xs text-gray-400 text-center mt-3">Powered by Flutterwave · Card, bank transfer &amp; mobile money</p>
    </div>

</div>

@push('scripts')
<script src="https://checkout.flutterwave.com/v3.js"></script>
<script>
function launchFlutterwave() {
    const btn = document.getElementById('pay-btn');
    const errBox = document.getElementById('pay-error');
    errBox.classList.add('hidden');

    FlutterwaveCheckout({
        public_key: "{{ config('justinex.flw_public_key') }}",
        tx_ref: "{{ \App\Services\FlutterwaveService::subTxRef($store->id, 'store', '1month') }}",
        amount: {{ $plan['amount'] }},
        currency: "USD",
        payment_options: "card, banktransfer, mobilemoney",
        customer: {
            email: "{{ auth()->user()->email }}",
            name:  "{{ addslashes(auth()->user()->name) }}",
        },
        customizations: {
            title: "Store Activation",
            description: "OTT Store Subscription — 1 Month",
            logo: "{{ url('/logo.jpeg') }}",
        },
        callback: function(data) {
            if (data.status === "successful" || data.status === "completed") {
                btn.classList.add('hidden');
                document.getElementById('pay-loading').classList.remove('hidden');

                fetch("{{ route('flutterwave.verify-subscription') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        transaction_id: data.transaction_id,
                        tx_ref:         data.tx_ref,
                        store_id:       {{ $store->id }},
                        type:           "store",
                        plan:           "1month"
                    })
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        window.location.href = "{{ route('seller.dashboard') }}?activated=1";
                    } else {
                        document.getElementById('pay-loading').classList.add('hidden');
                        btn.classList.remove('hidden');
                        errBox.textContent = result.message || "Verification failed. Contact support.";
                        errBox.classList.remove('hidden');
                    }
                })
                .catch(() => {
                    document.getElementById('pay-loading').classList.add('hidden');
                    btn.classList.remove('hidden');
                    errBox.textContent = "Network error. Contact support with ref: " + data.tx_ref;
                    errBox.classList.remove('hidden');
                });
            }
        },
        onclose: function() {},
    });
}
</script>
@endpush
@endsection
