@extends('layouts.admin')
@section('title', 'Invoices')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Invoices</h1>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($invoices->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No invoices generated yet. Invoices are created when you confirm a subscription.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Invoice #</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Store</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Amount</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Date</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($invoices as $inv)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-sm font-bold">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3">{{ $inv->subscription?->store?->name ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold text-orange-500">${{ number_format($inv->amount, 2) }}</td>
                        <td class="px-4 py-3"><span class="bg-green-50 text-green-700 text-xs px-2 py-0.5 rounded-full capitalize">{{ $inv->status }}</span></td>
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $inv->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('admin.invoices.show', $inv) }}" class="text-xs text-orange-500 hover:underline">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-t border-gray-100">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
@endsection
