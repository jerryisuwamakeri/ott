@extends('layouts.admin')
@section('title', 'Payout Dashboard')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Payout Dashboard</h1>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase font-semibold">Total Completed</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_completed']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase font-semibold">Pending Payout</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ number_format($stats['pending_payout']) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <p class="text-xs text-gray-400 uppercase font-semibold">Paid Out</p>
            <p class="text-3xl font-bold text-green-500 mt-1">{{ number_format($stats['paid_out']) }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex gap-3 flex-wrap items-center">
        <select name="payout" onchange="this.form.submit()" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none">
            <option value="">All Orders</option>
            <option value="unpaid" {{ request('payout') === 'unpaid' ? 'selected' : '' }}>Pending Payout</option>
            <option value="paid" {{ request('payout') === 'paid' ? 'selected' : '' }}>Paid Out</option>
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search store…" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none">
        <button class="text-sm bg-gray-800 text-white px-4 py-2 rounded-xl">Search</button>
    </form>

    {{-- Orders table --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($orders->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No completed orders found.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Store</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Product</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">BTC Address</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Payout</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $order->store?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500 max-w-xs truncate">{{ $order->product?->name ?? '—' }}</td>
                        <td class="px-4 py-3 capitalize text-xs">
                            <span class="bg-green-50 text-green-700 px-2 py-0.5 rounded-full">{{ $order->status }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-400 max-w-[180px] truncate">{{ $order->store?->payout_btc_address ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if($order->seller_paid_at)
                                <span class="text-xs text-green-600 font-medium">Paid {{ $order->seller_paid_at->format('M j') }}</span>
                            @else
                                <span class="text-xs text-orange-500 font-medium">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if(!$order->seller_paid_at)
                                <form action="{{ route('admin.profile.payout.paid', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="text-xs bg-green-500 text-white px-3 py-1 rounded-lg hover:bg-green-600">Mark Paid</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
