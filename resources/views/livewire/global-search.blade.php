<div class="relative" x-data="{ focused: false }" @click.outside="$wire.open = false">
    <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input wire:model.live.debounce.250ms="query"
               type="text" placeholder="Search…"
               @focus="focused = true"
               class="w-full pl-10 pr-4 py-2 text-sm bg-gray-100 rounded-xl border border-transparent focus:bg-white focus:border-gray-200 focus:outline-none transition-colors"/>
    </div>

    @if($open && (count($this->results['stores']) || count($this->results['products'])))
        <div class="absolute top-full left-0 mt-1 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden max-h-96 overflow-y-auto min-w-[300px]">
            @if(count($this->results['stores']))
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 pt-3 pb-1">Stores</p>
                @foreach($this->results['stores'] as $store)
                    <a href="{{ route('stores.show', $store->slug) }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors min-w-0">
                        <img src="{{ $store->logo_url }}" class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                        <div class="min-w-0"><p class="text-sm font-medium text-gray-800 truncate">{{ $store->name }}</p><p class="text-xs text-gray-400 truncate">{{ $store->category }}</p></div>
                    </a>
                @endforeach
            @endif
            @if(count($this->results['products']))
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-4 pt-3 pb-1">Products</p>
                @foreach($this->results['products'] as $product)
                    <a href="{{ route('products.show', $product) }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors min-w-0">
                        <img src="{{ $product->first_image }}" class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400 truncate">${{ number_format($product->price, 2) }} · {{ $product->store->name }}</p>
                        </div>
                    </a>
                @endforeach
            @endif
            <a href="{{ route('search', ['q' => $query]) }}" class="block text-center text-xs text-orange-500 py-3 border-t border-gray-100 hover:bg-gray-50">See all results →</a>
        </div>
    @endif
</div>
