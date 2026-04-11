@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Overview</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ now()->format('l, F j Y') }}</p>
        </div>
        @if($stats['pending_subs'] > 0)
        <a href="{{ route('admin.subscriptions.pending') }}" class="flex items-center gap-2 btn-primary text-xs px-4 py-2 rounded-lg">
            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
            {{ $stats['pending_subs'] }} pending subscription{{ $stats['pending_subs'] > 1 ? 's' : '' }}
        </a>
        @endif
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Users</p>
                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['total_buyers'] }} buyers · {{ $stats['total_sellers'] }} sellers</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Active Stores</p>
                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['active_stores']) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['verified_stores'] }} verified · {{ $stats['total_stores'] }} total</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Open Orders</p>
                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['open_conversations']) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['pending_orders'] }} awaiting action</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">This Month</p>
                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['monthly_revenue'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">${{ number_format($stats['total_revenue_usd'], 2) }} all time</p>
        </div>
    </div>

    {{-- Charts row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Revenue chart --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Revenue (USD)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Last 6 months</p>
                </div>
                <span class="text-xs font-semibold text-orange-500 bg-orange-50 px-2.5 py-1 rounded-full">Platform fees</span>
            </div>
            <canvas id="revenueChart" height="160"></canvas>
        </div>

        {{-- Users chart --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">New Users</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Last 6 months</p>
                </div>
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">Registrations</span>
            </div>
            <canvas id="usersChart" height="160"></canvas>
        </div>
    </div>

    {{-- Tables row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Recent conversations --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100">
            <div class="p-5 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900">Active Conversations</h3>
                <a href="{{ route('admin.chat.portal') }}" class="text-xs text-orange-500 hover:text-orange-600 font-medium">Open portal →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentConversations as $convo)
                    <a href="{{ route('admin.chat.portal') }}" class="flex items-center gap-3 p-4 hover:bg-gray-50 transition-colors">
                        <img src="{{ $convo->buyer->avatar_url }}" class="w-9 h-9 rounded-xl object-cover flex-shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $convo->buyer->name }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $convo->product?->name ?? 'General inquiry' }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="text-xs px-2 py-1 rounded-full font-medium
                                {{ $convo->status === 'open' ? 'bg-green-100 text-green-700' :
                                   ($convo->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ ucfirst(str_replace('_', ' ', $convo->status)) }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">{{ $convo->last_message_at?->diffForHumans() }}</p>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">No active conversations</div>
                @endforelse
            </div>
        </div>

        {{-- Top stores --}}
        <div class="bg-white rounded-xl border border-gray-100">
            <div class="p-5 border-b border-gray-50">
                <h3 class="text-sm font-bold text-gray-900">Top Stores</h3>
                <p class="text-xs text-gray-400 mt-0.5">By product count</p>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($topStores as $store)
                <div class="flex items-center gap-3 p-4">
                    <img src="{{ $store->logo_url }}" class="w-9 h-9 rounded-xl object-cover border border-gray-100 flex-shrink-0" alt="">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $store->name }}</p>
                            @if($store->is_verified)
                                <svg class="w-3.5 h-3.5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400">{{ $store->products_count }} products</p>
                    </div>
                </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">No stores yet</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent orders --}}
    <div class="bg-white rounded-xl border border-gray-100">
        <div class="p-5 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900">Recent Orders</h3>
            <a href="{{ route('admin.revenue.index') }}" class="text-xs text-orange-500 hover:text-orange-600 font-medium">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3">Order</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3">Buyer</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3">Product</th>
                        <th class="text-right text-xs font-semibold text-gray-500 px-3 py-3">Amount</th>
                        <th class="text-right text-xs font-semibold text-gray-500 px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-500">#{{ $order->order_number }}</td>
                        <td class="px-3 py-3.5">
                            <div class="flex items-center gap-2">
                                <img src="{{ $order->buyer->avatar_url }}" class="w-7 h-7 rounded-lg object-cover" alt="">
                                <span class="text-sm text-gray-700">{{ $order->buyer->name }}</span>
                            </div>
                        </td>
                        <td class="px-3 py-3.5 text-sm text-gray-700 max-w-[180px] truncate">{{ $order->product_name }}</td>
                        <td class="px-3 py-3.5 text-right font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <span class="text-xs px-2 py-1 rounded-full font-medium
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' :
                                   ($order->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' :
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600')) }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-sm text-gray-400">No orders yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const chartDefaults = {
    borderRadius: 6,
    borderSkipped: false,
    font: { family: 'Inter, system-ui, sans-serif' },
};

// Revenue chart
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: {!! $revenueChart->pluck('month')->toJson() !!},
        datasets: [{
            label: 'Revenue (USD)',
            data: {!! $revenueChart->pluck('revenue')->toJson() !!},
            backgroundColor: 'rgba(249,115,22,0.15)',
            borderColor: 'rgb(249,115,22)',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11 }, callback: v => '$' + v } }
        }
    }
});

// Users chart
new Chart(document.getElementById('usersChart'), {
    type: 'line',
    data: {
        labels: {!! $usersChart->pluck('month')->toJson() !!},
        datasets: [{
            label: 'New Users',
            data: {!! $usersChart->pluck('count')->toJson() !!},
            backgroundColor: 'rgba(249,115,22,0.08)',
            borderColor: 'rgb(249,115,22)',
            borderWidth: 2.5,
            pointBackgroundColor: 'rgb(249,115,22)',
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11 }, stepSize: 1 } }
        }
    }
});
</script>
@endpush
@endsection
