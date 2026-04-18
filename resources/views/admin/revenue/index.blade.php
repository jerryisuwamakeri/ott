@extends('layouts.admin')
@section('title', 'Revenue')

@section('content')
<div class="p-4 sm:p-6 space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Revenue</h1>
            <p class="text-sm text-gray-500 mt-0.5">Subscription income from stores & verification badges</p>
        </div>
        <div class="relative flex items-center gap-2" x-data="{ open: false }">
            <button @click="open = !open" @click.away="open = false"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-900 text-white text-sm font-semibold rounded-xl hover:bg-gray-700 transition-colors relative">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 z-50"
                 style="top: 100%; right: 0; position: absolute;">
                <a href="{{ route('admin.revenue.export', ['period' => $period, 'format' => 'csv']) }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download CSV
                </a>
                <a href="{{ route('admin.revenue.export', ['period' => $period, 'format' => 'pdf']) }}"
                   target="_blank"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Save as PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Period filter pills --}}
    @php
        $periods = [
            '1month'  => 'This Month',
            '3months' => 'Last 3 Months',
            '6months' => 'Last 6 Months',
            '1year'   => 'This Year',
            'all'     => 'All Time',
        ];
    @endphp
    <div class="flex flex-wrap gap-2">
        @foreach($periods as $key => $label)
            <a href="{{ route('admin.revenue.index', ['period' => $key]) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium transition-colors
                      {{ $period === $key
                         ? 'bg-gray-900 text-white'
                         : 'bg-white border border-gray-200 text-gray-600 hover:border-gray-400' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                    {{ $periods[$period] ?? 'Revenue' }}
                </p>
                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">${{ number_format($summary['total'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">Total filtered revenue</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">This Month</p>
                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-green-600">${{ number_format($summary['this_month'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ now()->format('F Y') }}</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Store Subs</p>
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-blue-600">${{ number_format($summary['store_subs'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">Store activations</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Verification</p>
                <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-orange-500">${{ number_format($summary['verification_subs'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">Verification badges</p>
        </div>
    </div>

    {{-- Monthly breakdown list --}}
    <div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
        <div class="p-4 sm:p-5 border-b border-gray-50 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900 text-sm">Monthly Breakdown</h2>
                <p class="text-xs text-gray-400 mt-0.5">Last 12 months — all subscription revenue</p>
            </div>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Month</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Store Subs</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Verification</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                    <th class="px-4 py-3 w-32"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($monthlyBreakdown as $row)
                    @php $isCurrentMonth = $row['month'] === now()->format('M Y'); @endphp
                    <tr class="hover:bg-gray-50 transition-colors {{ $isCurrentMonth ? 'bg-orange-50/40' : '' }}">
                        <td class="px-5 py-3.5">
                            <span class="font-semibold text-gray-900">{{ $row['month'] }}</span>
                            @if($isCurrentMonth)
                                <span class="ml-2 text-xs text-orange-500 font-semibold">Current</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-blue-700">${{ number_format($row['store'], 2) }}</td>
                        <td class="px-4 py-3.5 text-orange-500 font-medium">${{ number_format($row['verification'], 2) }}</td>
                        <td class="px-4 py-3.5 font-bold text-gray-900">${{ number_format($row['total'], 2) }}</td>
                        <td class="px-4 py-3.5">
                            @if($row['total'] > 0)
                                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden w-24">
                                    <div class="h-full bg-orange-400 rounded-full"
                                         style="width: {{ $monthlyBreakdown->max('total') > 0 ? min(100, ($row['total'] / $monthlyBreakdown->max('total')) * 100) : 0 }}%"></div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Revenue log table --}}
    <div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
        <div class="p-4 sm:p-5 border-b border-gray-50 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900 text-sm">Revenue Log</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ $periods[$period] ?? 'All time' }} · {{ $revenues->total() }} entries</p>
            </div>
            <span class="text-xs font-semibold text-orange-500 bg-orange-50 px-2.5 py-1 rounded-full">Subscriptions only</span>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Source</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide hidden sm:table-cell">Description</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide hidden md:table-cell">BTC</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($revenues as $rev)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $rev->source === 'store_subscription' ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-600' }}">
                                {{ $rev->source === 'store_subscription' ? 'Store' : 'Verification' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-gray-500 text-xs hidden sm:table-cell max-w-[200px] truncate">
                            {{ $rev->description ?? '—' }}
                        </td>
                        <td class="px-4 py-3.5 font-bold text-gray-900">${{ number_format($rev->amount_usd, 2) }}</td>
                        <td class="px-4 py-3.5 font-mono text-xs text-gray-400 hidden md:table-cell">
                            {{ $rev->btc_amount ? number_format($rev->btc_amount, 8) . ' ₿' : '—' }}
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-400 whitespace-nowrap">
                            {{ $rev->created_at->format('M d, Y') }}
                            <span class="text-gray-300">{{ $rev->created_at->format('H:i') }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <svg class="w-8 h-8 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-gray-400 text-sm">No revenue entries for this period.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($revenues->hasPages())
            <div class="px-5 py-4 border-t border-gray-50">{{ $revenues->links() }}</div>
        @endif
    </div>

</div>
@endsection
