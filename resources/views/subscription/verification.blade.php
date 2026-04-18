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
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">

        @foreach($plans as $key => $plan)
            <label :class="selectedPlan === '{{ $key }}' ? 'border-gray-900 ring-2 ring-gray-900' : 'border-gray-200 hover:border-gray-400'"
                   class="relative bg-white border rounded-2xl p-4 cursor-pointer transition-all block">
                <input type="radio" name="plan_select" value="{{ $key }}" x-model="selectedPlan" class="sr-only">
                @if($plan['discount'])
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 {{ $key === '1year' ? 'bg-gray-900' : 'bg-orange-500' }} text-white text-xs font-bold px-2.5 py-0.5 rounded-full whitespace-nowrap shadow-sm">{{ $plan['discount'] }}% OFF</span>
                @endif
                <p class="text-xs font-semibold text-gray-500 mb-2">{{ $plan['label'] }}</p>
                <p class="text-xl font-bold text-gray-900">${{ number_format($plan['amount'], 2) }}</p>
                @if($plan['saving'])
                    <p class="text-xs text-gray-400 line-through mt-0.5">${{ number_format($plan['amount'] + $plan['saving'], 2) }}</p>
                @else
                    <p class="text-xs text-gray-400 mt-0.5">billed monthly</p>
                @endif
                <div :class="selectedPlan === '{{ $key }}' ? 'opacity-100' : 'opacity-0'"
                     class="absolute top-3 right-3 w-3 h-3 bg-gray-900 rounded-full transition-opacity"></div>
            </label>
        @endforeach

    </div>

    {{-- Payment card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <p class="font-semibold text-gray-900 text-sm mb-1">Complete payment</p>
        <p class="text-sm text-gray-500 mb-2">Pay securely via card, bank transfer, or mobile money. Badge activates instantly after payment.</p>

        {{-- Plan summary --}}
        <div class="bg-gray-50 rounded-xl px-4 py-3 mb-5 text-sm text-gray-600">
            You're paying:
            <strong x-text="
                selectedPlan === '1month'  ? '1 Month — $7.50' :
                selectedPlan === '6months' ? '6 Months — $34.65 (23% off)' :
                                            '1 Year — $63.00 (30% off)'
            "></strong>
        </div>

        <div id="pay-error" class="hidden bg-red-50 border border-red-100 text-red-600 text-sm rounded-xl px-4 py-3 mb-4"></div>

        <button id="pay-btn"
                @click="launchFlutterwave(selectedPlan)"
                class="btn-primary w-full py-3.5 text-sm font-bold flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            Pay &amp; Activate Badge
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
const planAmounts = {!! json_encode(array_map(fn($p) => $p['amount'], $plans)) !!};

function launchFlutterwave(plan) {
    const btn     = document.getElementById('pay-btn');
    const errBox  = document.getElementById('pay-error');
    const amount  = planAmounts[plan];
    const txRef   = "SUB-{{ $store->id }}-verification-" + plan + "-" + Date.now();
    errBox.classList.add('hidden');

    FlutterwaveCheckout({
        public_key: "{{ config('justinex.flw_public_key') }}",
        tx_ref:     txRef,
        amount:     amount,
        currency:   "USD",
        payment_options: "card, banktransfer, mobilemoney",
        customer: {
            email: "{{ auth()->user()->email }}",
            name:  "{{ addslashes(auth()->user()->name) }}",
        },
        customizations: {
            title:       "Business Verification Badge",
            description: "OTT Verification — " + plan,
            logo:        "{{ url('/logo.jpeg') }}",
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
                        type:           "verification",
                        plan:           plan
                    })
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        window.location.href = "{{ route('seller.dashboard') }}?verified=1";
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
