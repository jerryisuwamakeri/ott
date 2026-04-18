@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to home
    </a>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Orders & Chats</h1>
        <a href="{{ route('chat.contact-admin') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Contact Admin
        </a>
    </div>

    @if($conversations->isEmpty())
        <div class="bg-white rounded-2xl border p-12 text-center text-gray-400">
            <svg class="w-14 h-14 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <p class="font-medium mb-2">No orders yet</p>
            <a href="{{ url('/') }}" class="text-orange-500 hover:text-orange-600 text-sm">Browse products to get started →</a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($conversations as $convo)
                <a href="{{ route('chat.show', $convo) }}" class="flex items-center gap-4 bg-white rounded-2xl border p-4 hover:shadow-md transition-shadow">
                    @if($convo->product)
                        <img src="{{ $convo->product->first_image }}" class="w-14 h-14 rounded-xl object-cover flex-shrink-0" alt="">
                    @else
                        <div class="w-14 h-14 bg-gray-900 rounded-xl flex items-center justify-center text-white font-black flex-shrink-0">J</div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900">{{ $convo->product?->name ?? 'General Inquiry' }}</p>
                        @if($convo->latestMessage)
                            <p class="text-sm text-gray-500 truncate">{{ $convo->latestMessage->body }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">{{ $convo->last_message_at?->diffForHumans() }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span class="text-xs px-2 py-1 rounded-full
                            {{ in_array($convo->status, ['open','in_progress']) ? 'bg-green-100 text-green-700' :
                               ($convo->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' :
                               ($convo->status === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600')) }}">
                            {{ ucfirst(str_replace('_',' ',$convo->status)) }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
