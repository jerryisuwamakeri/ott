@extends('layouts.admin')
@section('title', 'Analytics')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Analytics</h1>

    {{-- Revenue chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="font-semibold text-gray-700 mb-4">Revenue — Last 12 Months</h2>
        <div class="overflow-x-auto">
            <div class="flex items-end gap-2 min-w-max" style="height: 160px;">
                @foreach($revenueChart as $month)
                    @php $total = $month['store_subs'] + $month['verify_subs'] + $month['order_fees']; $max = $revenueChart->max(fn($m) => $m['store_subs'] + $m['verify_subs'] + $m['order_fees']); $h = $max > 0 ? round(($total / $max) * 130) : 4; @endphp
                    <div class="flex flex-col items-center gap-1 w-12">
                        <span class="text-xs text-gray-400">${{ number_format($total, 0) }}</span>
                        <div class="w-8 bg-orange-400 rounded-t-lg" style="height: {{ $h }}px" title="{{ $month['month'] }}: ${{ number_format($total, 2) }}"></div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $month['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Users chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="font-semibold text-gray-700 mb-4">New Users — Last 12 Months</h2>
        <div class="overflow-x-auto">
            <div class="flex items-end gap-2 min-w-max" style="height: 140px;">
                @foreach($usersChart as $month)
                    @php $maxU = $usersChart->max(fn($m) => $m['buyers'] + $m['sellers']); $hB = $maxU > 0 ? round(($month['buyers'] / $maxU) * 110) : 2; $hS = $maxU > 0 ? round(($month['sellers'] / $maxU) * 110) : 2; @endphp
                    <div class="flex flex-col items-center gap-1 w-12">
                        <div class="flex items-end gap-0.5 w-8">
                            <div class="flex-1 bg-blue-400 rounded-t" style="height: {{ $hB }}px" title="Buyers: {{ $month['buyers'] }}"></div>
                            <div class="flex-1 bg-orange-400 rounded-t" style="height: {{ $hS }}px" title="Sellers: {{ $month['sellers'] }}"></div>
                        </div>
                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $month['month'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center gap-4 mt-2 text-xs text-gray-400">
                <span class="flex items-center gap-1"><span class="w-3 h-3 bg-blue-400 rounded"></span> Buyers</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 bg-orange-400 rounded"></span> Sellers</span>
            </div>
        </div>
    </div>

    {{-- Forecast + Subs breakdown --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h2 class="font-semibold text-gray-700 mb-4">Revenue Forecast (Next 3 Months)</h2>
            <div class="space-y-3">
                @foreach($forecast as $f)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">{{ $f['month'] }}</span>
                    <span class="font-semibold text-orange-500">${{ number_format($f['amount'], 2) }}</span>
                </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-400 mt-3">Based on linear trend from last 3 months.</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h2 class="font-semibold text-gray-700 mb-4">Subscription Breakdown</h2>
            <div class="space-y-3">
                @foreach(['active_store' => 'Active Store Subs', 'active_verify' => 'Active Verify Subs', 'expiring_7d' => 'Expiring in 7 days', 'expiring_30d' => 'Expiring in 30 days'] as $k => $label)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">{{ $label }}</span>
                    <span class="font-bold text-gray-900">{{ $subBreakdown[$k] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Top stores --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="font-semibold text-gray-700 mb-4">Top Active Stores</h2>
        <div class="space-y-3">
            @foreach($topStores as $i => $store)
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-gray-300 w-6 text-right">{{ $i+1 }}</span>
                <img src="{{ $store->logo_url }}" class="w-9 h-9 rounded-xl object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $store->name }}</p>
                    <p class="text-xs text-gray-400">{{ $store->products_count }} products · {{ $store->followers_count ?? 0 }} followers · ⭐ {{ $store->average_rating }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
