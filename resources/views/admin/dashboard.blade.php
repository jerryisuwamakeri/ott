@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="p-4 sm:p-6 space-y-6">

    {{-- ── Header ── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-400 mt-0.5">{{ now()->format('l, F j Y') }}</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            @if($stats['pending_subs'] > 0)
            <a href="{{ route('admin.subscriptions.pending') }}"
               class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                {{ $stats['pending_subs'] }} pending payment{{ $stats['pending_subs'] > 1 ? 's' : '' }}
            </a>
            @endif
            @if($stats['expiring_soon'] > 0)
            <span class="inline-flex items-center gap-1.5 bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs font-medium px-3 py-2 rounded-lg">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $stats['expiring_soon'] }} sub{{ $stats['expiring_soon'] > 1 ? 's' : '' }} expiring in 7 days
            </span>
            @endif
        </div>
    </div>

    {{-- ── Top KPI row ── --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- Total Revenue --}}
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-5 text-white col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-semibold text-orange-100 uppercase tracking-wide">Total Revenue</p>
                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold">${{ number_format($stats['total_revenue_usd'], 2) }}</p>
            <div class="flex items-center justify-between mt-2">
                <p class="text-xs text-orange-100">This month: <span class="font-semibold text-white">${{ number_format($stats['monthly_revenue'], 2) }}</span></p>
            </div>
        </div>

        {{-- Users --}}
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Users</p>
                <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4.5 h-4.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
            <div class="flex items-center gap-3 mt-2">
                <span class="text-xs text-gray-400">{{ $stats['total_buyers'] }} buyers</span>
                <span class="text-gray-200">·</span>
                <span class="text-xs text-gray-400">{{ $stats['total_sellers'] }} sellers</span>
            </div>
            @if($stats['new_users_today'] > 0)
            <p class="text-xs text-green-600 font-medium mt-1.5">+{{ $stats['new_users_today'] }} today</p>
            @endif
        </div>

        {{-- Stores --}}
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Stores</p>
                <div class="w-9 h-9 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4.5 h-4.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['active_stores']) }}</p>
            <div class="flex items-center gap-3 mt-2">
                <span class="text-xs text-gray-400">{{ $stats['verified_stores'] }} verified</span>
                <span class="text-gray-200">·</span>
                <span class="text-xs text-gray-400">{{ $stats['total_stores'] }} total</span>
            </div>
        </div>

        {{-- Subscriptions --}}
        <div class="bg-white rounded-2xl p-5 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Subscriptions</p>
                <div class="w-9 h-9 bg-orange-50 rounded-xl flex items-center justify-center">
                    <svg class="w-4.5 h-4.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($stats['active_subs']) }}</p>
            <div class="flex items-center gap-3 mt-2">
                <span class="text-xs text-gray-400">{{ $stats['active_store_subs'] }} stores</span>
                <span class="text-gray-200">·</span>
                <span class="text-xs text-gray-400">{{ $stats['active_verification_subs'] }} badges</span>
            </div>
        </div>
    </div>

    {{-- ── Revenue breakdown + quick actions ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Revenue breakdown --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Revenue Sources</h3>
            @php
                $total = max($stats['total_revenue_usd'], 0.01);
                $storePct  = round(($stats['revenue_store_subs'] / $total) * 100);
                $verifyPct = round(($stats['revenue_verification_subs'] / $total) * 100);
                $orderPct  = 100 - $storePct - $verifyPct;
            @endphp
            <div class="space-y-3">
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-600 font-medium">Store Subscriptions</span>
                        <span class="font-bold text-gray-900">${{ number_format($stats['revenue_store_subs'], 2) }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 rounded-full" style="width: {{ $storePct }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-600 font-medium">Verification Badges</span>
                        <span class="font-bold text-gray-900">${{ number_format($stats['revenue_verification_subs'], 2) }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: {{ $verifyPct }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-600 font-medium">Order Fees (3%)</span>
                        <span class="font-bold text-gray-900">${{ number_format($stats['revenue_order_fees'], 2) }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: {{ max($orderPct, 0) }}%"></div>
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-50">
                <a href="{{ route('admin.revenue.index') }}" class="text-xs text-orange-500 hover:text-orange-600 font-semibold flex items-center gap-1">
                    View full revenue report
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.subscriptions.pending') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-orange-50 transition-colors group">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center group-hover:bg-orange-200 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800">Pending Payments</p>
                        <p class="text-xs text-gray-400">{{ $stats['pending_subs'] }} awaiting confirmation</p>
                    </div>
                    @if($stats['pending_subs'] > 0)
                    <span class="bg-orange-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0">{{ $stats['pending_subs'] }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.chat.portal') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition-colors group">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800">Open Chat Portal</p>
                        <p class="text-xs text-gray-400">{{ $stats['open_conversations'] }} active conversation{{ $stats['open_conversations'] != 1 ? 's' : '' }}</p>
                    </div>
                    @if($stats['open_conversations'] > 0)
                    <span class="bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center flex-shrink-0">{{ min($stats['open_conversations'], 99) }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.verification.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-green-50 transition-colors group">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800">Verification</p>
                        <p class="text-xs text-gray-400">Manage store badges</p>
                    </div>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800">Manage Users</p>
                        <p class="text-xs text-gray-400">{{ $stats['suspended_users'] > 0 ? $stats['suspended_users'].' suspended' : 'All users active' }}</p>
                    </div>
                </a>
            </div>
        </div>

        {{-- Platform health --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Platform Health</h3>
            <div class="space-y-3">
                @php
                    $healthItems = [
                        ['Active Stores',        $stats['active_stores'],          $stats['total_stores'],           'bg-green-500'],
                        ['Verified Stores',      $stats['verified_stores'],         $stats['active_stores'] ?: 1,     'bg-blue-500'],
                        ['Active Subscriptions', $stats['active_subs'],             max($stats['active_stores'], 1),  'bg-orange-500'],
                        ['Active Users',         $stats['total_users'] - $stats['suspended_users'], $stats['total_users'] ?: 1, 'bg-orange-500'],
                    ];
                @endphp
                @foreach($healthItems as [$label, $val, $total, $color])
                @php $pct = $total > 0 ? min(round(($val / $total) * 100), 100) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="text-gray-600">{{ $label }}</span>
                        <span class="font-bold text-gray-900">{{ $val }} / {{ $total }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full {{ $color }} rounded-full transition-all" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-5 pt-4 border-t border-gray-50 grid grid-cols-2 gap-3">
                <div class="text-center p-2.5 bg-gray-50 rounded-xl">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['new_users_this_week'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">New this week</p>
                </div>
                <div class="text-center p-2.5 bg-gray-50 rounded-xl">
                    <p class="text-lg font-bold text-gray-900">{{ $stats['expiring_soon'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Expiring soon</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Charts ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Revenue (USD)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Last 6 months by source</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-orange-400 inline-block"></span>Stores</span>
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-blue-400 inline-block"></span>Verify</span>
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-green-400 inline-block"></span>Orders</span>
                </div>
            </div>
            <canvas id="revenueChart" height="150"></canvas>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">New Registrations</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Buyers vs Sellers — last 6 months</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-orange-400 inline-block"></span>Buyers</span>
                    <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-blue-400 inline-block"></span>Sellers</span>
                </div>
            </div>
            <canvas id="usersChart" height="150"></canvas>
        </div>
    </div>

    {{-- ── Bottom tables ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

        {{-- Active Conversations --}}
        <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-100">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Active Conversations</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Needs admin attention</p>
                </div>
                <a href="{{ route('admin.chat.portal') }}"
                   class="text-xs bg-orange-50 text-orange-600 hover:bg-orange-100 font-semibold px-3 py-1.5 rounded-lg transition-colors">
                    Open portal
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentConversations as $convo)
                <a href="{{ route('admin.chat.portal') }}"
                   class="flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                    <img src="{{ $convo->buyer->avatar_url }}" class="w-8 h-8 rounded-full object-cover flex-shrink-0 border border-gray-100" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $convo->buyer->name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $convo->product?->name ?? 'General inquiry' }}</p>
                    </div>
                    <div class="flex-shrink-0 text-right">
                        @php
                            $statusColors = [
                                'open'             => 'bg-green-100 text-green-700',
                                'awaiting_payment' => 'bg-orange-100 text-orange-700',
                                'in_progress'      => 'bg-blue-100 text-blue-700',
                                'awaiting_seller'  => 'bg-yellow-100 text-yellow-700',
                            ];
                            $sc = $statusColors[$convo->status] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $sc }}">
                            {{ ucfirst(str_replace('_', ' ', $convo->status)) }}
                        </span>
                        <p class="text-xs text-gray-400 mt-1">{{ $convo->last_message_at?->diffForHumans() ?? '—' }}</p>
                    </div>
                </a>
                @empty
                <div class="px-5 py-10 text-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <p class="text-sm text-gray-400">No active conversations</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Right column: Top stores + Recent revenue --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Top Stores --}}
            <div class="bg-white rounded-2xl border border-gray-100">
                <div class="px-5 py-4 border-b border-gray-50">
                    <h3 class="text-sm font-bold text-gray-900">Top Stores</h3>
                    <p class="text-xs text-gray-400 mt-0.5">By product count</p>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($topStores as $i => $store)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <span class="text-xs font-bold text-gray-300 w-4 flex-shrink-0">{{ $i + 1 }}</span>
                        <img src="{{ $store->logo_url }}" class="w-8 h-8 rounded-lg object-cover border border-gray-100 flex-shrink-0" alt="">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1">
                                <p class="text-xs font-semibold text-gray-900 truncate">{{ $store->name }}</p>
                                @if($store->is_verified)
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" viewBox="0 0 22 22">
                                    <circle cx="11" cy="11" r="11" fill="#1877F2"/>
                                    <path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400">{{ $store->products_count }} products</p>
                        </div>
                    </div>
                    @empty
                    <div class="px-5 py-6 text-center text-sm text-gray-400">No stores yet</div>
                    @endforelse
                </div>
            </div>

            {{-- Recent Revenue --}}
            <div class="bg-white rounded-2xl border border-gray-100">
                <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900">Recent Revenue</h3>
                    <a href="{{ route('admin.revenue.index') }}" class="text-xs text-orange-500 hover:text-orange-600 font-medium">All →</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($recentRevenue as $rev)
                    <div class="flex items-center gap-3 px-5 py-3">
                        @php
                            $srcColors = [
                                'store_subscription'        => 'bg-orange-100 text-orange-600',
                                'verification_subscription' => 'bg-blue-100 text-blue-600',
                                'order_fee'                 => 'bg-green-100 text-green-600',
                            ];
                            $srcLabels = [
                                'store_subscription'        => 'Store',
                                'verification_subscription' => 'Badge',
                                'order_fee'                 => 'Order',
                            ];
                            $sc = $srcColors[$rev->source] ?? 'bg-gray-100 text-gray-600';
                            $sl = $srcLabels[$rev->source] ?? ucfirst($rev->source);
                        @endphp
                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $sc }} flex-shrink-0">{{ $sl }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500 truncate">{{ $rev->description ?? '—' }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-xs font-bold text-gray-900">${{ number_format($rev->amount_usd, 2) }}</p>
                            <p class="text-xs text-gray-400">{{ $rev->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="px-5 py-6 text-center text-sm text-gray-400">No revenue yet</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const font = { family: 'Inter, system-ui, sans-serif', size: 11 };

// Revenue stacked bar
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: {!! $revenueChart->pluck('month')->toJson() !!},
        datasets: [
            {
                label: 'Store Subs',
                data: {!! $revenueChart->pluck('store_subs')->toJson() !!},
                backgroundColor: 'rgba(251,146,60,0.85)',
                borderRadius: 4,
                borderSkipped: false,
            },
            {
                label: 'Verification',
                data: {!! $revenueChart->pluck('verify_subs')->toJson() !!},
                backgroundColor: 'rgba(96,165,250,0.85)',
                borderRadius: 4,
                borderSkipped: false,
            },
            {
                label: 'Order Fees',
                data: {!! $revenueChart->pluck('order_fees')->toJson() !!},
                backgroundColor: 'rgba(74,222,128,0.85)',
                borderRadius: 4,
                borderSkipped: false,
            },
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ' $' + ctx.parsed.y.toFixed(2) } }
        },
        scales: {
            x: { stacked: true, grid: { display: false }, ticks: { font } },
            y: { stacked: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font, callback: v => '$' + v } }
        }
    }
});

// Users grouped bar
new Chart(document.getElementById('usersChart'), {
    type: 'bar',
    data: {
        labels: {!! $usersChart->pluck('month')->toJson() !!},
        datasets: [
            {
                label: 'Buyers',
                data: {!! $usersChart->pluck('buyers')->toJson() !!},
                backgroundColor: 'rgba(251,146,60,0.8)',
                borderRadius: 4,
                borderSkipped: false,
            },
            {
                label: 'Sellers',
                data: {!! $usersChart->pluck('sellers')->toJson() !!},
                backgroundColor: 'rgba(96,165,250,0.8)',
                borderRadius: 4,
                borderSkipped: false,
            },
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font } },
            y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font, stepSize: 1 } }
        }
    }
});
</script>
@endpush
@endsection
