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

        {{-- BTC Wallet Address --}}
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Bitcoin Wallet Address</h2>
                <p class="text-xs text-gray-400 mt-0.5">Share this address manually in chat when a buyer is ready to pay for an order.</p>
            </div>
            <div class="p-6">
                <form method="POST" action="{{ route('admin.profile.wallets') }}" class="space-y-4">
                    @csrf @method('PATCH')

                    <div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:#f7931a"></span>
                            Bitcoin (BTC)
                        </label>
                        <div class="relative">
                            <input type="text"
                                   name="wallet_btc"
                                   value="{{ old('wallet_btc', $admin->wallet_btc) }}"
                                   placeholder="Your BTC wallet address"
                                   class="input-base pr-10 font-mono text-xs">
                            @if($admin->wallet_btc)
                                <span class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                </span>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn-primary px-5 py-2.5 w-full mt-2">
                        Save BTC wallet
                    </button>
                </form>

                @if(!$admin->wallet_btc)
                    <div class="mt-5 p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <p class="text-xs text-amber-700 font-medium">No BTC wallet set. Add your address so you can share it with buyers in chat.</p>
                    </div>
                @else
                    <div class="mt-5 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                        <p class="text-xs text-emerald-700 font-medium">BTC wallet configured. Share it manually with buyers when they are ready to pay.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- BTC / USD Rate --}}
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">BTC / USD Rate</h2>
                <p class="text-xs text-gray-400 mt-0.5">Used to convert USD order amounts to BTC in the chat portal.</p>
            </div>
            <div class="p-6 space-y-5">

                {{-- Live rate display --}}
                <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-3 border border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Live market rate</p>
                        @if($liveRate)
                            <p class="text-lg font-extrabold text-gray-900 mt-0.5">
                                ${{ number_format($liveRate, 2) }} <span class="text-sm font-normal text-gray-400">/ BTC</span>
                            </p>
                        @else
                            <p class="text-sm text-red-500 font-semibold mt-0.5">Unavailable — API unreachable</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Source: CoinGecko</p>
                        <p class="text-xs text-gray-400">Refreshes every 10 min</p>
                        @if($customRate)
                            <span class="text-xs text-amber-600 font-semibold">⚠ Override active</span>
                        @endif
                    </div>
                </div>

                {{-- Active rate in use --}}
                @php $effectiveRate = $customRate ?? $liveRate; @endphp
                @if($effectiveRate)
                    <div class="bg-orange-50 border border-orange-100 rounded-xl px-4 py-3">
                        <p class="text-xs text-orange-700 font-semibold">
                            Rate currently in use: ${{ number_format($effectiveRate, 2) }} / BTC
                            @if($customRate) <span class="font-normal">(your custom rate)</span>
                            @else <span class="font-normal">(live market)</span>
                            @endif
                        </p>
                        <p class="text-xs text-orange-500 mt-0.5">Example: $100 USD = {{ round(100 / $effectiveRate, 8) }} BTC</p>
                    </div>
                @endif

                @if(session('rate_success'))
                    <div class="bg-green-50 border border-green-100 rounded-xl px-4 py-2.5">
                        <p class="text-xs text-green-700 font-semibold">{{ session('rate_success') }}</p>
                    </div>
                @endif

                {{-- Set / reset rate --}}
                <form method="POST" action="{{ route('admin.profile.btc-rate') }}" class="space-y-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5 block">
                            Custom rate (USD per 1 BTC)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">$</span>
                            <input type="number" name="btc_rate_override" id="btc_rate_input" step="0.01" min="1"
                                   value="{{ old('btc_rate_override', $customRate) }}"
                                   placeholder="{{ $liveRate ? number_format($liveRate, 2) : 'e.g. 95000' }}"
                                   class="w-full pl-6 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        </div>
                        @error('btc_rate_override') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1 py-2.5 text-sm">
                            Save rate
                        </button>
                        <button type="submit"
                                onclick="document.getElementById('btc_rate_input').value = ''"
                                class="flex-1 py-2.5 text-sm font-semibold rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                            Reset to live rate
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 text-center">
                        "Reset to live rate" clears your custom rate and uses the CoinGecko market price.
                    </p>
                </form>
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
