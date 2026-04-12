@extends('layouts.app')
@section('title', 'Edit Store')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to dashboard
    </a>
    <h1 class="text-3xl font-black text-gray-900 mb-8">Edit Store</h1>
    <form method="POST" action="{{ route('stores.update', $store) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border p-8 space-y-5">
        @csrf @method('PATCH')
        @if($errors->any())
            <div class="bg-red-50 rounded-xl p-4 text-red-700 text-sm">
                @foreach($errors->all() as $e) <p>• {{ $e }}</p> @endforeach
            </div>
        @endif
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Store Name *</label>
            <input type="text" name="name" value="{{ old('name', $store->name) }}" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $store->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category', $store->category) }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                <input type="text" name="location" value="{{ old('location', $store->location) }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">New Logo (optional)</label>
            <input type="file" name="logo" accept="image/*" class="w-full border rounded-xl px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">New Banner (optional)</label>
            <input type="file" name="banner" accept="image/*" class="w-full border rounded-xl px-4 py-3 text-sm">
        </div>
        <button type="submit" class="btn-primary w-full py-4">Save Changes</button>
    </form>
</div>
@endsection
