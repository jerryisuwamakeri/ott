@extends('layouts.admin')
@section('title', 'Email Templates')

@section('content')
<div class="p-4 sm:p-6 space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Email Templates</h1>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($templates->isEmpty())
            <div class="py-16 text-center text-sm text-gray-400">No templates configured yet. Seed them via a migration or artisan command.</div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Name</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Slug</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Subject</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($templates as $tpl)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $tpl->name }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-400">{{ $tpl->slug }}</td>
                        <td class="px-4 py-3 text-gray-500 max-w-xs truncate">{{ $tpl->subject }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $tpl->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $tpl->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.email-templates.edit', $tpl) }}" class="text-xs text-orange-500 hover:underline">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
