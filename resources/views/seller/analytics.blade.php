@extends('layouts.app')
@section('title', 'Store Analytics')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Store Analytics</h1>
        <a href="{{ route('seller.dashboard') }}" class="text-sm text-gray-400 hover:text-gray-600">← Dashboard</a>
    </div>
    @livewire('seller-analytics')
</div>
@endsection
