@extends('layouts.admin')
@section('title', 'Pending Subscriptions')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Pending Subscription Payments</h1>

    @if($pending->isEmpty())
        <div class="bg-white rounded-xl p-12 text-center text-gray-400 border">
            <p class="text-lg">No pending payments</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($pending as $sub)
                <div class="bg-white rounded-xl border p-5 flex items-center gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="font-bold text-gray-900">{{ $sub->store->name }}</span>
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $sub->type === 'store' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                {{ ucfirst($sub->type) }} Subscription
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">Owner: {{ $sub->user->name }} ({{ $sub->user->email }})</p>
                        <p class="text-sm text-gray-600">Amount: ${{ number_format($sub->amount, 2) }} — BTC Amount: {{ $sub->btc_amount }}</p>
                        <p class="text-sm font-mono text-gray-500 mt-1">TX Hash: {{ $sub->btc_tx_hash }}</p>
                        <p class="text-xs text-gray-400 mt-1">Submitted: {{ $sub->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.subscriptions.confirm', $sub) }}">
                            @csrf @method('PATCH')
                            <button class="bg-green-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-green-700 font-medium"
                                onclick="return confirm('Confirm this subscription payment?')">
                                Confirm & Activate
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
