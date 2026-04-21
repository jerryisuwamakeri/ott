@extends('layouts.admin')
@section('title', 'System Health')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-900">System Health</h1>
        <span class="text-xs text-gray-400">Last checked: {{ now()->format('H:i:s') }}</span>
    </div>

    {{-- Health cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach(['database' => 'Database', 'cache' => 'Cache', 'storage' => 'Storage', 'queue' => 'Queue', 'log_size' => 'Log File Size'] as $key => $label)
        @php $item = $health[$key]; $color = $item['status'] === 'ok' ? 'green' : ($item['status'] === 'warning' ? 'yellow' : 'red'); @endphp
        <div class="bg-white rounded-2xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <p class="font-semibold text-gray-700">{{ $label }}</p>
                <span class="w-2.5 h-2.5 rounded-full bg-{{ $color }}-400 {{ $item['status'] === 'ok' ? 'animate-pulse' : '' }}"></span>
            </div>
            <p class="text-sm text-gray-500">{{ $item['message'] }}</p>
            @if(isset($item['percent']))
                <div class="mt-3 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-{{ $color }}-400 rounded-full" style="width: {{ $item['percent'] }}%"></div>
                </div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- DB Stats --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="font-semibold text-gray-700 mb-4">Database Counts</h2>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach($dbStats as $key => $count)
            <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($count) }}</p>
                <p class="text-xs text-gray-400 capitalize mt-0.5">{{ str_replace('_', ' ', $key) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent errors --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="font-semibold text-gray-700 mb-4">Recent Errors</h2>
        @if(empty($recentErrors))
            <p class="text-sm text-gray-400">No recent errors found. 🎉</p>
        @else
            <div class="space-y-2">
                @foreach($recentErrors as $error)
                    <pre class="text-xs bg-red-50 text-red-700 rounded-lg p-3 overflow-x-auto whitespace-pre-wrap">{{ $error }}</pre>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
