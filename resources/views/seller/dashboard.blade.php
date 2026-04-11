@extends('layouts.app')
@section('title', 'Seller Dashboard — OTT')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Seller Dashboard</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ now()->format('l, F j Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('stores.show', $store) }}" class="btn-secondary text-sm px-4 py-2 rounded-xl">View store</a>
            @if($store->is_active)
                <a href="{{ route('products.create') }}" class="btn-primary text-sm px-4 py-2 rounded-xl">+ Add product</a>
            @endif
        </div>
    </div>

    {{-- Subscription alerts --}}
    @if(!$store->is_active)
    <div class="bg-red-50 border border-red-100 rounded-xl px-5 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <p class="text-sm font-semibold text-red-700">Your store is inactive</p>
                <p class="text-xs text-red-500 mt-0.5">Subscribe to activate your store and receive orders.</p>
            </div>
        </div>
        <a href="{{ route('subscription.store', $store) }}" class="btn-primary text-xs px-4 py-2 rounded-lg flex-shrink-0">
            Subscribe ${{ config('justinex.store_monthly_fee') }}/mo
        </a>
    </div>
    @elseif($store->activeSubscription && $store->activeSubscription->expires_at->diffInDays(now()) < 7)
    <div class="bg-orange-50 border border-orange-100 rounded-xl px-5 py-4 flex items-center justify-between">
        <p class="text-sm text-orange-700">Your subscription expires in {{ $store->activeSubscription->expires_at->diffForHumans() }}.</p>
        <a href="{{ route('subscription.store', $store) }}" class="btn-primary text-xs px-4 py-2 rounded-lg">Renew</a>
    </div>
    @endif

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Products</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['in_stock'] }} in stock</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Total Orders</p>
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['completed_orders'] }} completed</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Pending</p>
            <p class="text-3xl font-bold {{ $stats['pending_orders'] > 0 ? 'text-orange-500' : 'text-gray-900' }}">{{ $stats['pending_orders'] }}</p>
            <p class="text-xs text-gray-400 mt-1">awaiting action</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Total Earnings</p>
            <p class="text-3xl font-bold text-gray-900">${{ number_format($stats['total_earnings'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">after {{ config('justinex.platform_fee_percent', 10) }}% fee</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Store Status</p>
            <p class="text-lg font-bold {{ $store->is_active ? 'text-green-600' : 'text-red-500' }} mt-1">
                {{ $store->is_active ? 'Active' : 'Inactive' }}
            </p>
            @if($store->activeSubscription)
                <p class="text-xs text-gray-400 mt-1">Expires {{ $store->activeSubscription->expires_at->format('M d, Y') }}</p>
            @endif
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Verified Badge</p>
            <p class="text-lg font-bold {{ $store->is_verified ? 'text-orange-500' : 'text-gray-400' }} mt-1">
                {{ $store->is_verified ? '✓ Verified' : 'Not verified' }}
            </p>
            @if(!$store->is_verified && $store->is_active)
                <a href="{{ route('subscription.verification', $store) }}" class="text-xs text-orange-500 hover:text-orange-600 mt-1 block">Get verified →</a>
            @endif
        </div>
    </div>

    {{-- Orders chart --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Orders Over Time</h3>
                <p class="text-xs text-gray-400 mt-0.5">Last 6 months</p>
            </div>
        </div>
        <canvas id="ordersChart" height="100"></canvas>
    </div>

    {{-- Store header card --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center gap-4">
            <img src="{{ $store->logo_url }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100" alt="">
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-gray-900">{{ $store->name }}</h2>
                    @if($store->is_verified)
                        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-3.138-3.138 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                    @endif
                </div>
                <p class="text-sm text-gray-500 mt-0.5">{{ $store->description ?: 'No description yet.' }}</p>
                <div class="flex items-center gap-3 mt-2">
                    <span class="text-xs text-gray-400">@{{ $store->slug }}</span>
                    @if($store->category)<span class="text-xs px-2 py-0.5 bg-gray-100 rounded-full text-gray-600">{{ $store->category }}</span>@endif
                </div>
            </div>
            <a href="{{ route('stores.edit', $store) }}" class="btn-secondary text-xs px-3 py-2 rounded-lg flex-shrink-0">Edit</a>
        </div>
    </div>

    {{-- Currency Settings --}}
    @php
        $allCurrencies = [
            'BTC'  => ['name' => 'Bitcoin',    'symbol' => '₿', 'color' => 'orange'],
            'USDT' => ['name' => 'Tether',     'symbol' => '₮', 'color' => 'green'],
            'ETH'  => ['name' => 'Ethereum',   'symbol' => 'Ξ', 'color' => 'purple'],
            'LTC'  => ['name' => 'Litecoin',   'symbol' => 'Ł', 'color' => 'gray'],
            'BNB'  => ['name' => 'BNB',        'symbol' => 'B', 'color' => 'yellow'],
            'XRP'  => ['name' => 'XRP',        'symbol' => 'X', 'color' => 'blue'],
            'SOL'  => ['name' => 'Solana',     'symbol' => 'S', 'color' => 'violet'],
            'DOGE' => ['name' => 'Dogecoin',   'symbol' => 'Ð', 'color' => 'amber'],
        ];
        $currentCurrencies = $store->accepted_currencies ?? ['BTC'];
    @endphp

    <div class="bg-white rounded-xl border border-gray-100 p-5" x-data="{ open: false, selected: {{ json_encode($currentCurrencies) }} }">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Payment Currencies</h3>
                <p class="text-xs text-gray-400 mt-0.5">Currencies your buyers can use to pay</p>
            </div>
            <button @click="open = !open" class="btn-secondary text-xs px-3 py-2 rounded-lg">
                <span x-text="open ? 'Cancel' : 'Change'"></span>
            </button>
        </div>

        {{-- Current currencies display --}}
        <div class="flex flex-wrap gap-2 mt-4">
            @foreach($currentCurrencies as $code)
                <span class="inline-flex items-center gap-1.5 bg-orange-50 border border-orange-100 text-orange-700 text-xs font-bold px-3 py-1.5 rounded-full">
                    {{ $code }}
                    @if(isset($allCurrencies[$code]))
                        <span class="text-orange-400">· {{ $allCurrencies[$code]['name'] }}</span>
                    @endif
                </span>
            @endforeach
        </div>

        @if($pendingCurrencyRequest)
            <div class="mt-4 bg-yellow-50 border border-yellow-100 rounded-lg px-4 py-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="text-xs font-semibold text-yellow-700">Pending request: {{ implode(', ', $pendingCurrencyRequest->requested_currencies) }}</p>
                    <p class="text-xs text-yellow-600 mt-0.5">Submitted {{ $pendingCurrencyRequest->created_at->diffForHumans() }} — awaiting admin approval.</p>
                </div>
            </div>
        @endif

        {{-- Change request form --}}
        <div x-show="open" x-transition class="mt-5 border-t border-gray-50 pt-5">
            @if($pendingCurrencyRequest)
                <p class="text-sm text-yellow-600 bg-yellow-50 border border-yellow-100 rounded-lg px-4 py-3">You already have a pending request. You can submit a new one once it's reviewed.</p>
            @else
                <p class="text-xs text-gray-500 mb-3 font-medium">Select one or more currencies you'd like to accept. Admin will approve the change.</p>
                <form method="POST" action="{{ route('stores.currency-request', $store) }}">
                    @csrf
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                        @foreach($allCurrencies as $code => $info)
                            <label class="relative cursor-pointer">
                                <input type="checkbox" name="currencies[]" value="{{ $code }}"
                                    class="sr-only peer"
                                    {{ in_array($code, $currentCurrencies) ? 'checked' : '' }}>
                                <div class="border-2 border-gray-200 peer-checked:border-orange-400 peer-checked:bg-orange-50 rounded-xl p-3 text-center transition-all">
                                    <p class="text-lg font-black text-gray-700 peer-checked:text-orange-600">{{ $code }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $info['name'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="btn-primary text-sm px-5 py-2.5 rounded-xl">
                        Submit Change Request
                    </button>
                </form>
                @error('currencies') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                @error('currencies.*') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
            @endif
        </div>
    </div>

    {{-- Products table --}}
    <div class="bg-white rounded-xl border border-gray-100">
        <div class="p-5 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900">Products ({{ $store->products->count() }})</h3>
            @if($store->is_active)
                <a href="{{ route('products.create') }}" class="btn-primary text-xs px-3 py-2 rounded-lg">+ Add</a>
            @endif
        </div>
        @if($store->products->isEmpty())
            <div class="p-10 text-center text-gray-400">
                @if($store->is_active)
                    <svg class="w-10 h-10 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    <p class="text-sm mb-3">No products yet.</p>
                    <a href="{{ route('products.create') }}" class="text-orange-500 hover:text-orange-600 text-sm">Add your first product →</a>
                @else
                    <p class="text-sm">Subscribe to activate your store and add products.</p>
                @endif
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($store->products as $product)
                    <div class="flex items-center gap-4 p-4">
                        <img src="{{ $product->first_image }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100 flex-shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full {{ $product->in_stock ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-500' }}">
                            {{ $product->in_stock ? 'In stock' : 'Out of stock' }}
                        </span>
                        <div class="flex gap-2 flex-shrink-0">
                            <a href="{{ route('products.edit', $product) }}" class="text-xs text-orange-500 hover:text-orange-600 font-medium">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-400 hover:text-red-600" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Recent orders --}}
    <div class="bg-white rounded-xl border border-gray-100">
        <div class="p-5 border-b border-gray-50">
            <h3 class="text-sm font-bold text-gray-900">Recent Orders</h3>
        </div>
        @if($recentOrders->isEmpty())
            <div class="p-10 text-center text-sm text-gray-400">No orders yet. Once admin routes an order to your store, it'll appear here.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-50">
                            <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3">Order #</th>
                            <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3">Buyer</th>
                            <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3">Product</th>
                            <th class="text-right text-xs font-semibold text-gray-500 px-3 py-3">Total</th>
                            <th class="text-right text-xs font-semibold text-gray-500 px-3 py-3">Your cut</th>
                            <th class="text-right text-xs font-semibold text-gray-500 px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500">#{{ $order->order_number }}</td>
                            <td class="px-3 py-3.5 text-sm text-gray-700">{{ $order->buyer->name }}</td>
                            <td class="px-3 py-3.5 text-sm text-gray-700 max-w-[160px] truncate">{{ $order->product_name }}</td>
                            <td class="px-3 py-3.5 text-right text-sm font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-3 py-3.5 text-right text-sm font-semibold text-green-600">${{ number_format($order->seller_payout, 2) }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' :
                                       ($order->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' :
                                       ($order->status === 'cancelled' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: {
        labels: {!! $ordersChart->pluck('month')->toJson() !!},
        datasets: [{
            label: 'Orders',
            data: {!! $ordersChart->pluck('count')->toJson() !!},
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
            y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11 }, stepSize: 1 } }
        }
    }
});
</script>
@endpush
@endsection
