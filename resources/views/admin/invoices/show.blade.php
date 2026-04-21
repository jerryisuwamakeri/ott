@extends('layouts.admin')
@section('title', 'Invoice {{ $invoice->invoice_number }}')

@section('content')
<div class="p-4 sm:p-6 max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.invoices.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Invoice {{ $invoice->invoice_number }}</h1>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-8 space-y-6 print:shadow-none">
        {{-- Header --}}
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">INVOICE</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $invoice->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-700">{{ config('app.name') }}</p>
                <p class="text-xs text-gray-400">{{ now()->format('M j, Y') }}</p>
            </div>
        </div>

        <hr class="border-gray-100">

        {{-- Billing info --}}
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Bill To</p>
                <p class="text-sm font-medium text-gray-800">{{ $invoice->subscription?->user?->name ?? $invoice->subscription?->store?->user?->name ?? 'Unknown' }}</p>
                <p class="text-xs text-gray-400">{{ $invoice->subscription?->user?->email ?? $invoice->subscription?->store?->user?->email ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold mb-1">Store</p>
                <p class="text-sm font-medium text-gray-800">{{ $invoice->subscription?->store?->name ?? '—' }}</p>
            </div>
        </div>

        {{-- Line items --}}
        <div class="bg-gray-50 rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Description</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->line_items ?? [] as $item)
                    <tr class="border-b border-gray-100 last:border-0">
                        <td class="px-4 py-3 text-gray-700">{{ $item['description'] }}</td>
                        <td class="px-4 py-3 text-right font-medium">${{ number_format($item['amount'], 2) }} {{ $item['currency'] ?? 'USD' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Total --}}
        <div class="flex justify-end">
            <div class="text-right">
                <p class="text-xs text-gray-400 uppercase font-semibold">Total</p>
                <p class="text-3xl font-bold text-gray-900">${{ number_format($invoice->amount, 2) }} <span class="text-sm text-gray-400">{{ $invoice->currency }}</span></p>
                <span class="inline-flex mt-2 items-center px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-green-700 capitalize">{{ $invoice->status }}</span>
            </div>
        </div>

        {{-- Print button --}}
        <div class="pt-4 border-t border-gray-100 print:hidden">
            <button onclick="window.print()" class="text-sm text-gray-400 hover:text-gray-600 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / Save PDF
            </button>
        </div>
    </div>
</div>
@endsection
