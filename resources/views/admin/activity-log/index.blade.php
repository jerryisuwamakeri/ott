@extends('layouts.admin')
@section('title', 'Activity Log')

@section('content')
<div class="p-4 sm:p-6 space-y-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Activity Log</h1>
            <p class="text-sm text-gray-400 mt-0.5">Real-time audit trail of all platform activity</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.activity-log.export') }}"
               class="inline-flex items-center gap-2 text-xs font-medium text-gray-500 hover:text-gray-700 border border-gray-200 hover:border-gray-300 px-3 py-2 rounded-xl transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export CSV
            </a>
        </div>
    </div>

    @livewire('admin-activity-log')

</div>
@endsection
