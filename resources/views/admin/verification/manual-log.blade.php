@extends('layouts.admin')
@section('title', 'Manual Verification Log')

@section('content')
<div class="p-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.verification.index') }}" class="text-gray-500 hover:text-gray-900">← Back</a>
        <h1 class="text-2xl font-bold text-gray-900">Manual Verification Log</h1>
    </div>

    <div class="bg-white rounded-xl border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Store</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Granted By</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Note</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600">Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($verifications as $v)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $v->store->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $v->grantedBy?->name ?? 'System' }}</td>
                        <td class="px-4 py-3 text-gray-500 max-w-xs truncate">{{ $v->admin_note ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs {{ $v->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $v->is_active ? 'Active' : 'Revoked' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $v->granted_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            @if($v->is_active)
                                <form method="POST" action="{{ route('admin.verification.revoke', $v) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Revoke this verification?')"
                                        class="text-red-600 text-xs hover:underline">Revoke</button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Revoked {{ $v->revoked_at?->format('M d') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $verifications->links() }}</div>
    </div>
</div>
@endsection
