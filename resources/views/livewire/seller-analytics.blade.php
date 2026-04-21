<div>
    @if(!$store)
        <p class="text-gray-400 text-sm">No store found.</p>
    @else
    {{-- Period selector --}}
    <div class="flex gap-2 mb-6">
        @foreach(['7' => '7d', '30' => '30d', '90' => '90d'] as $val => $label)
        <button wire:click="$set('period', '{{ $val }}')"
                class="text-xs px-3 py-1.5 rounded-lg font-medium transition-colors {{ $period === $val ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">{{ $label }}</button>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['Orders (period)', $stats['orders_period'], 'orange'],
            ['Total Orders', $stats['total_orders'], 'gray'],
            ['Completed', $stats['completed_orders'], 'green'],
            ['Products', $stats['total_products'], 'blue'],
            ['Active Products', $stats['active_products'], 'teal'],
            ['Out of Stock', $stats['out_of_stock'], 'red'],
            ['Followers', $stats['total_followers'], 'purple'],
            ['Avg Rating', $stats['avg_rating'] . ' ⭐', 'yellow'],
        ] as [$label, $value, $color])
        <div class="bg-white rounded-2xl p-4 border border-gray-100">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">{{ $label }}</p>
            <p class="text-2xl font-bold text-{{ $color }}-500 mt-1">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    {{-- Orders chart --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-6">
        <h3 class="font-semibold text-gray-700 mb-4">Orders Per Day (last {{ $period }} days)</h3>
        <div class="flex items-end gap-1 overflow-x-auto" style="height: 100px;">
            @php $maxO = $ordersChart->max('count') ?: 1; @endphp
            @foreach($ordersChart as $day)
                @php $h = max(4, round(($day['count'] / $maxO) * 80)); @endphp
                <div class="flex flex-col items-center gap-1 flex-shrink-0" style="width: {{ max(8, 300 / count($ordersChart)) }}px">
                    <div class="w-full bg-orange-400 rounded-t" style="height: {{ $h }}px" title="{{ $day['date'] }}: {{ $day['count'] }} orders"></div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Top products --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Top Products by Views</h3>
        @if($topProducts->isEmpty())
            <p class="text-sm text-gray-400">No products yet.</p>
        @else
            <div class="space-y-3">
                @foreach($topProducts as $i => $product)
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-gray-300 w-5">{{ $i+1 }}</span>
                    <img src="{{ $product->first_image }}" class="w-9 h-9 rounded-lg object-cover flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</p>
                        <p class="text-xs text-gray-400">${{ number_format($product->price, 2) }} · {{ number_format($product->views) }} views</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
    @endif
</div>
