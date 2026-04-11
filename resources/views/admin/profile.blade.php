@extends('layouts.admin')
@section('title', 'Admin Profile & Financials')

@section('content')
<div class="p-6 max-w-6xl mx-auto space-y-8">

    {{-- ── Page Header ──────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-gray-900">My Profile & Financials</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your account, wallet addresses, and review platform earnings.</p>
        </div>
    </div>

    {{-- ── Money Overview ──────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gray-950 rounded-2xl p-5 col-span-2 lg:col-span-1">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Total Earned</p>
            <p class="text-3xl font-black text-white">${{ number_format($money['total_revenue'], 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">all time</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">This Month</p>
            <p class="text-3xl font-black text-emerald-600">${{ number_format($money['this_month'], 2) }}</p>
            @php $diff = $money['this_month'] - $money['last_month']; @endphp
            <p class="text-xs mt-1 {{ $diff >= 0 ? 'text-emerald-500' : 'text-red-400' }}">
                {{ $diff >= 0 ? '▲' : '▼' }} ${{ number_format(abs($diff), 2) }} vs last month
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Pending Payouts</p>
            <p class="text-3xl font-black text-orange-500">${{ number_format($money['pending_payouts'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">owed to sellers</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Completed Orders</p>
            <p class="text-3xl font-black text-gray-900">{{ $money['completed_orders'] }}</p>
            <p class="text-xs text-gray-400 mt-1">of {{ $money['total_orders'] }} total</p>
        </div>
    </div>

    {{-- ── Revenue Sources ─────────────────────────────────────────────────── --}}
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($breakdown as $item)
            @php $pct = $money['total_revenue'] > 0 ? ($item['amount'] / $money['total_revenue'] * 100) : 0; @endphp
            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-semibold text-gray-700">{{ $item['label'] }}</p>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">
                        {{ number_format($pct, 1) }}%
                    </span>
                </div>
                <p class="text-2xl font-black text-gray-900">${{ number_format($item['amount'], 2) }}</p>
                <div class="mt-3 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width:{{ $pct }}%;background:{{ $item['color'] }}"></div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Revenue Chart ────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-bold text-gray-900">Revenue — Last 12 Months</h2>
                <p class="text-xs text-gray-400 mt-0.5">Platform fees collected per month</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-black text-gray-900">${{ number_format($money['total_revenue'], 2) }}</p>
                <p class="text-xs text-gray-400">total</p>
            </div>
        </div>
        <canvas id="revenueChart" height="80"></canvas>
    </div>

    {{-- ── Two-col: Profile + Wallets ───────────────────────────────────────── --}}
    <div class="grid md:grid-cols-2 gap-6">

        {{-- Profile Info --}}
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Profile Info</h2>
            </div>
            <div class="p-6">
                {{-- Avatar --}}
                <div class="flex items-center gap-4 mb-6">
                    <div class="relative">
                        <img src="{{ $admin->avatar_url }}"
                             class="w-16 h-16 rounded-2xl object-cover border border-gray-100"
                             id="avatarPreview" alt="">
                        <label for="avatarInput"
                               class="absolute -bottom-1 -right-1 w-6 h-6 bg-gray-900 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-700 transition-colors">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </label>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $admin->name }}</p>
                        <p class="text-sm text-gray-400">{{ $admin->email }}</p>
                        <span class="inline-block mt-1 text-xs font-bold bg-red-50 text-red-600 px-2 py-0.5 rounded-full">Administrator</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PATCH')
                    <input type="file" id="avatarInput" name="avatar" class="sr-only" accept="image/*"
                           onchange="document.getElementById('avatarPreview').src = URL.createObjectURL(this.files[0])">

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                               class="input-base">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                               class="input-base">
                        @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary px-5 py-2.5 w-full">Save profile</button>
                </form>

                {{-- Change password --}}
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Change Password</h3>
                    <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Current Password</label>
                            <input type="password" name="current_password" class="input-base" placeholder="••••••••">
                            @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">New Password</label>
                            <input type="password" name="password" class="input-base" placeholder="Min. 8 characters">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="input-base" placeholder="Repeat password">
                            @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-secondary px-5 py-2.5 w-full">Update password</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Wallet Addresses --}}
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Payment Wallet Addresses</h2>
                <p class="text-xs text-gray-400 mt-0.5">These addresses are shared with buyers when they need to send payment.</p>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('admin.profile.wallets') }}" class="space-y-4">
                    @csrf @method('PATCH')

                    @foreach($wallets as $code => $info)
                        <div>
                            <label class="flex items-center gap-2 text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $info['color'] }}"></span>
                                {{ $info['label'] }} ({{ $code }})
                            </label>
                            <div class="relative">
                                <input type="text"
                                       name="{{ $info['field'] }}"
                                       value="{{ old($info['field'], $admin->{$info['field']}) }}"
                                       placeholder="{{ $code }} wallet address"
                                       class="input-base pr-10 font-mono text-xs">
                                @if($admin->{$info['field']})
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2">
                                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="btn-primary px-5 py-2.5 w-full mt-2">
                        Save wallet addresses
                    </button>
                </form>

                {{-- Wallet completeness --}}
                @php
                    $filledWallets = collect($wallets)->filter(fn($w) => $admin->{$w['field']})->count();
                    $totalWallets  = count($wallets);
                @endphp
                <div class="mt-5 p-4 bg-stone-50 rounded-xl border border-stone-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-xs font-semibold text-gray-600">Wallet setup</p>
                        <p class="text-xs text-gray-500">{{ $filledWallets }}/{{ $totalWallets }} configured</p>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 rounded-full transition-all"
                             style="width:{{ ($filledWallets/$totalWallets)*100 }}%"></div>
                    </div>
                    @if($filledWallets < $totalWallets)
                        <p class="text-xs text-gray-400 mt-2">Add more wallet addresses so buyers can pay in their preferred currency.</p>
                    @else
                        <p class="text-xs text-emerald-600 mt-2 font-medium">All wallets configured. Buyers can pay in any supported currency.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Pending Seller Payouts ────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900">Pending Seller Payouts</h2>
                <p class="text-xs text-gray-400 mt-0.5">Sellers waiting to receive their cut after completed orders.</p>
            </div>
            @if($pendingPayouts->count() > 0)
                <span class="bg-orange-100 text-orange-600 text-xs font-bold px-2.5 py-1 rounded-full">
                    ${{ number_format($money['pending_payouts'], 2) }} total
                </span>
            @endif
        </div>

        @if($pendingPayouts->isEmpty())
            <div class="px-6 py-12 text-center">
                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-gray-400">No pending payouts. All sellers have been paid.</p>
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($pendingPayouts as $order)
                    <div class="px-6 py-4 flex items-center gap-4">
                        <div class="w-10 h-10 bg-stone-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm text-gray-900 truncate">{{ $order->product_name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                #{{ $order->order_number }} · Seller: <span class="font-medium text-gray-600">{{ $order->seller?->name }}</span>
                                @if($order->seller?->store)
                                    · {{ $order->seller->store->name }}
                                @endif
                            </p>
                            @if($order->seller_btc_wallet)
                                <p class="text-xs font-mono text-gray-400 mt-0.5 truncate max-w-xs">{{ $order->seller_btc_wallet }}</p>
                            @else
                                <p class="text-xs text-orange-500 mt-0.5">No seller wallet on file</p>
                            @endif
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-lg font-black text-gray-900">${{ number_format($order->seller_payout, 2) }}</p>
                            <p class="text-xs text-gray-400">of ${{ number_format($order->total_amount, 2) }} total</p>
                        </div>
                        <form method="POST" action="{{ route('admin.profile.payout.paid', $order) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    onclick="return confirm('Mark payout as sent to {{ addslashes($order->seller?->name) }}?')"
                                    class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors whitespace-nowrap">
                                Mark Paid
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── Recent Revenue Log ────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-900">Recent Revenue</h2>
            <a href="{{ route('admin.revenue.index') }}"
               class="text-xs text-gray-400 hover:text-orange-500 transition-colors font-medium">
                Full log →
            </a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-xs text-gray-400 uppercase">
                    <th class="px-5 py-3 text-left font-medium">Source</th>
                    <th class="px-4 py-3 text-left font-medium hidden md:table-cell">Description</th>
                    <th class="px-4 py-3 text-right font-medium">Amount</th>
                    <th class="px-5 py-3 text-right font-medium hidden md:table-cell">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentRevenue as $rev)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3.5">
                            <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full
                                {{ $rev->source === 'order_fee'
                                    ? 'bg-orange-50 text-orange-700'
                                    : ($rev->source === 'store_subscription'
                                        ? 'bg-blue-50 text-blue-700'
                                        : 'bg-purple-50 text-purple-700') }}">
                                {{ match($rev->source) {
                                    'order_fee'                  => 'Order fee',
                                    'store_subscription'         => 'Store sub',
                                    'verification_subscription'  => 'Verification',
                                    default                      => ucfirst(str_replace('_',' ',$rev->source))
                                } }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-gray-500 text-xs max-w-[200px] truncate hidden md:table-cell">
                            {{ $rev->description ?? '—' }}
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="font-bold text-gray-900">${{ number_format($rev->amount_usd, 2) }}</span>
                            @if($rev->btc_amount)
                                <p class="text-xs font-mono text-gray-400 mt-0.5">{{ number_format($rev->btc_amount, 6) }} BTC</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right text-xs text-gray-400 whitespace-nowrap hidden md:table-cell">
                            {{ $rev->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-gray-400 text-sm">
                            No revenue recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: {!! $revenueChart->pluck('month')->toJson() !!},
        datasets: [{
            label: 'Revenue ($)',
            data:  {!! $revenueChart->pluck('revenue')->toJson() !!},
            backgroundColor: 'rgba(249,115,22,0.12)',
            borderColor:     'rgb(249,115,22)',
            borderWidth:     2,
            borderRadius:    8,
            borderSkipped:   false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' $' + ctx.parsed.y.toFixed(2)
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: {
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: { font: { size: 11 }, callback: v => '$' + v }
            }
        }
    }
});
</script>
@endpush

@endsection
