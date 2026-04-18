@extends('layouts.admin')
@section('title', 'Chat Portal')

@section('content')
<div class="h-[calc(100vh-3.5rem)] lg:h-screen flex flex-col">
    <div class="px-4 py-3 bg-white border-b flex items-center justify-between flex-shrink-0">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Order Chat Portal</h1>
            <p class="text-xs text-gray-500">Left: Buyer conversation — Right: Seller consultation</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            <span class="text-sm text-gray-600">Live</span>
        </div>
    </div>
    <div class="flex-1 overflow-hidden">
        <livewire:admin-chat-portal />
    </div>
</div>
@endsection
