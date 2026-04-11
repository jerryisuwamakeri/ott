@extends('layouts.app')
@section('title', 'Create Store')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-black text-gray-900 mb-2">Open Your Store</h1>
    <p class="text-gray-500 mb-8">Create your store profile. You'll subscribe after to activate it.</p>

    <form method="POST" action="{{ route('stores.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border p-8 space-y-5">
        @csrf
        @if($errors->any())
            <div class="bg-red-50 rounded-xl p-4 text-red-700 text-sm">
                @foreach($errors->all() as $e) <p>• {{ $e }}</p> @endforeach
            </div>
        @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Store Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="e.g. John's Electronics">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="What do you sell?">{{ old('description') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category') }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="e.g. Electronics">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                <input type="text" name="location" value="{{ old('location') }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="City, Country">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Store Logo</label>
            <input type="file" name="logo" accept="image/*" class="w-full border rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Store Banner</label>
            <input type="file" name="banner" accept="image/*" class="w-full border rounded-xl px-4 py-3 text-sm">
        </div>

        <button type="submit" class="btn-primary w-full py-4 text-lg">
            Create Store & Continue to Payment →
        </button>
    </form>
</div>
@endsection
