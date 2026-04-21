@extends('layouts.admin')
@section('title', 'Edit Template')

@section('content')
<div class="p-4 sm:p-6 max-w-3xl space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.email-templates.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Edit: {{ $template->name }}</h1>
    </div>

    @if($template->variables)
        <div class="bg-blue-50 border border-blue-200 text-blue-700 text-sm rounded-xl px-4 py-3">
            Available variables: <code>{{ $template->variables }}</code>
        </div>
    @endif

    <form action="{{ route('admin.email-templates.update', $template) }}" method="POST" class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
        @csrf @method('PATCH')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Template Name</label>
            <input type="text" name="name" value="{{ $template->name }}" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
            <input type="text" name="subject" value="{{ $template->subject }}" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Body (HTML)</label>
            <textarea name="body" rows="15" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400 font-mono">{{ $template->body }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ $template->is_active ? 'checked' : '' }} class="rounded">
            <label for="is_active" class="text-sm text-gray-700">Active</label>
        </div>
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-xl transition-colors">Save Template</button>
    </form>
</div>
@endsection
