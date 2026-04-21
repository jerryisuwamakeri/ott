@extends('layouts.admin')
@section('title', 'Broadcast Messages')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-900">Broadcast Messages</h1>
        <a href="{{ route('admin.broadcasts.create') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Broadcast
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($messages->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No broadcasts sent yet.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Subject</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Audience</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Sent To</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Sent By</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($messages as $msg)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $msg->subject }}</td>
                        <td class="px-4 py-3 capitalize text-gray-500">{{ $msg->audience }}</td>
                        <td class="px-4 py-3 font-bold">{{ number_format($msg->total_sent) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $msg->sender?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $msg->sent_at?->diffForHumans() ?? 'Draft' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $messages->links() }}</div>
        @endif
    </div>
</div>
@endsection
