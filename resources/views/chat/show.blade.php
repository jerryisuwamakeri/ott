@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="bg-white rounded-2xl border mb-4 p-4 flex items-center gap-4">
        <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center text-white font-black text-lg">J</div>
        <div class="flex-1">
            <p class="font-bold text-gray-900">OTT Admin</p>
            <p class="text-xs text-gray-500">Your personal order assistant</p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full
            {{ in_array($conversation->status, ['open','awaiting_seller','in_progress']) ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
            {{ ucfirst(str_replace('_',' ',$conversation->status)) }}
        </span>
    </div>

    {{-- Product Card --}}
    @if($conversation->product)
        <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 mb-4 flex items-center gap-3">
            <img src="{{ $conversation->product->first_image }}" class="w-14 h-14 rounded-lg object-cover" alt="">
            <div class="flex-1">
                <p class="font-semibold text-sm text-gray-900">{{ $conversation->product->name }}</p>
                <p class="text-orange-500 font-bold text-sm">${{ number_format($conversation->product->price, 2) }}</p>
            </div>
            @if($conversation->store)
                <div class="text-right">
                    <p class="text-xs text-gray-500">{{ $conversation->store->name }}</p>
                </div>
            @endif
        </div>
    @endif

    {{-- Chat Box --}}
    <div class="bg-white rounded-2xl border overflow-hidden" style="height: 500px;">
        <livewire:chat-box :conversation="$conversation" />
    </div>

    {{-- Back to my chats --}}
    <div class="mt-4 text-center">
        <a href="{{ route('chat.my-chats') }}" class="text-sm text-gray-500 hover:text-gray-900">← Back to my orders</a>
    </div>
</div>
@endsection
