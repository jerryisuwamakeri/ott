@extends('layouts.admin')
@section('title', 'New Broadcast')

@section('content')
<div class="p-4 sm:p-6 max-w-3xl space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.broadcasts.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">New Broadcast Message</h1>
    </div>

    <form action="{{ route('admin.broadcasts.send') }}" method="POST" class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Audience</label>
            <select name="audience" class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="all">All Users</option>
                <option value="buyers">Buyers Only</option>
                <option value="sellers">Sellers Only</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject</label>
            <input type="text" name="subject" required maxlength="200" class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Message Body (HTML supported)</label>
            <textarea name="body" rows="10" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400 font-mono"></textarea>
        </div>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-xl transition-colors">Send Broadcast</button>
            <a href="{{ route('admin.broadcasts.index') }}" class="text-sm text-gray-400 hover:text-gray-600">Cancel</a>
        </div>
    </form>
</div>
@endsection
