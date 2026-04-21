@extends('layouts.admin')
@section('title', 'Reports & Disputes')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-xl font-bold text-gray-900">Reports & Disputes</h1><p class="text-sm text-gray-400 mt-0.5">User-submitted reports about stores, products, and users</p></div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach(['open' => ['Open','red'], 'reviewed' => ['Reviewed','yellow'], 'resolved' => ['Resolved','green'], 'dismissed' => ['Dismissed','gray']] as $s => [$label, $color])
        <a href="{{ route('admin.reports.index', ['status' => $s]) }}" class="bg-white rounded-2xl p-4 border border-gray-100 hover:border-{{ $color }}-200 transition-colors">
            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold">{{ $label }}</p>
            <p class="text-2xl font-bold text-{{ $color }}-500 mt-1">{{ $counts[$s] }}</p>
        </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex gap-3 flex-wrap">
        <select name="status" onchange="this.form.submit()" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none">
            <option value="">All Statuses</option>
            @foreach(['open','reviewed','resolved','dismissed'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="reason" onchange="this.form.submit()" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none">
            <option value="">All Reasons</option>
            @foreach(['spam','scam','inappropriate','counterfeit','other'] as $r)
                <option value="{{ $r }}" {{ request('reason') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($reports->isEmpty())
            <div class="py-16 text-center text-gray-400 text-sm">No reports found.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">#</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Reporter</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Target</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Reason</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($reports as $report)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400 text-xs">#{{ $report->id }}</td>
                        <td class="px-4 py-3">{{ $report->reporter?->name ?? 'Deleted' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ class_basename($report->subject_type) }} #{{ $report->subject_id }}</td>
                        <td class="px-4 py-3 capitalize">{{ $report->reason }}</td>
                        <td class="px-4 py-3">
                            @php $sc = ['open'=>'red','reviewed'=>'yellow','resolved'=>'green','dismissed'=>'gray'][$report->status] ?? 'gray' @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $sc }}-50 text-{{ $sc }}-700 capitalize">{{ $report->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="flex gap-1">
                                @csrf @method('PATCH')
                                <select name="status" class="text-xs border border-gray-200 rounded-lg px-2 py-1">
                                    @foreach(['reviewed','resolved','dismissed'] as $s)
                                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <button class="text-xs bg-gray-800 text-white px-3 py-1 rounded-lg hover:bg-gray-700">Update</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $reports->links() }}</div>
        @endif
    </div>
</div>
@endsection
