@extends('layouts.admin')
@section('title', 'Revenue')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Revenue</h1>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-5 border">
            <p class="text-xs text-gray-500 uppercase">Total Revenue</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">${{ number_format($summary['total'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border">
            <p class="text-xs text-gray-500 uppercase">This Month</p>
            <p class="text-2xl font-bold text-green-600 mt-1">${{ number_format($summary['this_month'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border">
            <p class="text-xs text-gray-500 uppercase">Order Fees</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">${{ number_format($summary['order_fees'], 2) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border">
            <p class="text-xs text-gray-500 uppercase">Subscriptions</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">${{ number_format($summary['subscriptions'], 2) }}</p>
        </div>
    </div>

    @if($pendingPayouts->count() > 0)
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 mb-6">
            <h2 class="font-semibold text-orange-800 mb-3">Pending Seller Payouts</h2>
            <div class="space-y-2">
                @foreach($pendingPayouts as $order)
                    <div class="flex items-center gap-4 bg-white rounded-lg p-3">
                        <div class="flex-1">
                            <p class="font-medium text-sm">{{ $order->product_name }} — {{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">Seller: {{ $order->seller?->name }} • Payout: ${{ number_format($order->seller_payout, 2) }}</p>
                            @if($order->seller_btc_wallet)
                                <p class="text-xs font-mono text-gray-400">BTC: {{ $order->seller_btc_wallet }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.revenue.seller-paid', $order) }}">
                            @csrf @method('PATCH')
                            <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">Mark Paid</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl border overflow-hidden">
        <div class="p-4 border-b">
            <h2 class="font-semibold text-gray-900">Revenue Log</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 text-gray-600">Source</th>
                    <th class="text-left px-4 py-3 text-gray-600">Description</th>
                    <th class="text-left px-4 py-3 text-gray-600">USD</th>
                    <th class="text-left px-4 py-3 text-gray-600">BTC</th>
                    <th class="text-left px-4 py-3 text-gray-600">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($revenues as $rev)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $rev->source === 'order_fee' ? 'bg-blue-100 text-blue-700' :
                                   ($rev->source === 'store_subscription' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700') }}">
                                {{ ucfirst(str_replace('_',' ',$rev->source)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $rev->description ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">${{ number_format($rev->amount_usd, 2) }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $rev->btc_amount ? number_format($rev->btc_amount, 8) . ' BTC' : '—' }}</td>
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $rev->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $revenues->links() }}</div>
    </div>
</div>
@endsection
