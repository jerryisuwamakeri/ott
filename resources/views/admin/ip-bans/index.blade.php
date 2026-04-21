@extends('layouts.admin')
@section('title', 'IP Ban List')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">IP Ban / Block List</h1>

    {{-- Add ban form --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-4">Ban an IP Address</h2>
        <form action="{{ route('admin.ip-bans.store') }}" method="POST" class="flex flex-wrap gap-3">
            @csrf
            <input type="text" name="ip_address" placeholder="IP address (e.g. 192.168.1.1)" required
                   class="flex-1 min-w-[180px] text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
            <input type="text" name="reason" placeholder="Reason (optional)"
                   class="flex-1 min-w-[180px] text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none"/>
            <input type="datetime-local" name="expires_at"
                   class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none"/>
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium px-5 py-2 rounded-xl transition-colors">Ban IP</button>
        </form>
    </div>

    {{-- Ban list --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($bans->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No IP bans configured.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">IP Address</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Reason</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Banned By</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Expires</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($bans as $ban)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-sm">{{ $ban->ip_address }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $ban->reason ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $ban->banner?->name ?? 'System' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $ban->expires_at ? $ban->expires_at->format('M j, Y H:i') : 'Permanent' }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.ip-bans.destroy', $ban) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-500 hover:text-red-700">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $bans->links() }}</div>
        @endif
    </div>
</div>
@endsection
