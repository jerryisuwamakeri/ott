@extends('layouts.admin')
@section('title', 'Pending Subscriptions')

@section('content')
<div class="p-6 max-w-5xl mx-auto">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-900">Pending Subscription Payments</h1>
        <p class="text-sm text-gray-500 mt-0.5">Review payment proof and activate subscriptions.</p>
    </div>

    @if($pending->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
            <svg class="w-10 h-10 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-gray-400 font-medium">No pending payments</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($pending as $sub)
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <div class="p-5 flex flex-col md:flex-row gap-5">

                        {{-- Proof image --}}
                        @if($sub->payment_proof)
                            <div class="flex-shrink-0">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Payment Proof</p>
                                <a href="{{ asset('storage/' . $sub->payment_proof) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $sub->payment_proof) }}"
                                         class="w-48 h-36 object-cover rounded-xl border border-gray-100 hover:opacity-90 transition-opacity cursor-zoom-in"
                                         alt="Payment proof">
                                </a>
                                <p class="text-xs text-gray-400 mt-1.5">Click to view full size</p>
                            </div>
                        @else
                            <div class="flex-shrink-0 w-48 h-36 bg-gray-50 rounded-xl border border-dashed border-gray-200 flex items-center justify-center">
                                <p class="text-xs text-gray-400">No proof uploaded</p>
                            </div>
                        @endif

                        {{-- Details --}}
                        <div class="flex-1">
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-gray-900">{{ $sub->store->name }}</span>
                                        <span class="px-2 py-0.5 text-xs rounded-full font-semibold {{ $sub->type === 'store' ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-700' }}">
                                            {{ $sub->type === 'store' ? 'Store Activation' : 'Verification Badge' }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500">{{ $sub->user->name }} · {{ $sub->user->email }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-lg font-bold text-gray-900">${{ number_format($sub->amount, 2) }}</p>
                                    <p class="text-xs text-gray-400">{{ $sub->plan ?? '1month' }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm mb-4">
                                <div>
                                    <span class="text-xs text-gray-400 block">Method</span>
                                    <span class="font-medium text-gray-700 capitalize">{{ $sub->payment_method ?? 'flutterwave' }}</span>
                                </div>
                                @if($sub->payment_ref)
                                    <div>
                                        <span class="text-xs text-gray-400 block">Reference</span>
                                        <span class="font-mono text-xs text-gray-600">{{ $sub->payment_ref }}</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-xs text-gray-400 block">Submitted</span>
                                    <span class="text-gray-700">{{ $sub->created_at->diffForHumans() }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-400 block">Status</span>
                                    <span class="text-yellow-600 font-semibold">Pending Review</span>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.subscriptions.confirm', $sub) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    onclick="return confirm('Confirm this payment and activate subscription?')"
                                    class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                                    Confirm &amp; Activate
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
