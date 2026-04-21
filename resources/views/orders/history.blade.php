@extends('layouts.app')
@section('title', 'Order History')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Order History</h1>

    {{-- Status pills --}}
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('orders.history') }}" class="text-xs px-3 py-1.5 rounded-full {{ !request('status') ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition-colors">All ({{ $statuses->sum() }})</a>
        @foreach($statuses as $status => $count)
            <a href="{{ route('orders.history', ['status' => $status]) }}" class="text-xs px-3 py-1.5 rounded-full {{ request('status') === $status ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition-colors capitalize">{{ str_replace('_', ' ', $status) }} ({{ $count }})</a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
            <p class="text-gray-400">No orders found.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-gray-100 p-4 flex items-center gap-4">
                    <img src="{{ $order->product?->first_image ?? 'https://placehold.co/56x56/f3f4f6/9ca3af?text=?' }}" class="w-14 h-14 rounded-xl object-cover flex-shrink-0" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $order->product?->name ?? 'Deleted Product' }}</p>
                        <p class="text-xs text-gray-400">{{ $order->product?->store?->name }} · {{ $order->created_at->format('M j, Y') }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        @php
                            $colors = ['completed' => 'green', 'open' => 'blue', 'cancelled' => 'red', 'in_progress' => 'orange', 'awaiting_payment' => 'yellow', 'released' => 'teal'];
                            $c = $colors[$order->status] ?? 'gray';
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 capitalize">{{ str_replace('_',' ',$order->status) }}</span>
                        <div class="mt-2">
                            <a href="{{ route('chat.show', $order) }}" class="text-xs text-orange-500 hover:underline">View chat →</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
