@extends('layouts.admin')
@section('title', 'Verification Management')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Store Verification</h1>
        <a href="{{ route('admin.verification.manual-log') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700">
            Manual Verification Log
        </a>
    </div>

    @livewire('admin-verification-search')
</div>
@endsection
