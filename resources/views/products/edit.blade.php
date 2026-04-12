@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to dashboard
    </a>

    <h1 class="text-2xl font-bold text-gray-900 mb-1">Edit Product</h1>
    <p class="text-sm text-gray-400 mb-8">{{ $product->name }}</p>

    @if(session('success'))
        <div class="bg-green-50 border border-green-100 text-green-700 rounded-xl px-4 py-3 mb-5 text-sm">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('products.update', $product) }}" class="bg-white rounded-2xl border border-gray-200 p-8 space-y-5">
        @csrf @method('PATCH')

        @if($errors->any())
            <div class="bg-red-50 border border-red-100 rounded-xl p-4 text-red-700 text-sm">
                @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Product Name <span class="text-red-400">*</span></label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="input-base">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
            <textarea name="description" rows="4" class="input-base" placeholder="Describe your product...">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Price (USD) <span class="text-red-400">*</span></label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="input-base">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Stock <span class="text-red-400">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" class="input-base">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Category</label>
                <input type="text" name="category" value="{{ old('category', $product->category) }}" class="input-base">
            </div>
        </div>

        {{-- Current images --}}
        @if(!empty($product->images))
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Current Images</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($product->images as $img)
                        <img src="{{ asset('storage/'.$img) }}" class="w-20 h-20 object-cover rounded-xl border border-gray-100" alt="">
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex items-center gap-3">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                <div class="w-10 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-900"></div>
            </label>
            <span class="text-sm font-medium text-gray-700">Product is active &amp; visible</span>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary px-6 py-3 text-sm flex-1">Save Changes</button>
            <a href="{{ route('seller.dashboard') }}" class="btn-secondary px-6 py-3 text-sm text-center rounded-xl">Cancel</a>
        </div>
    </form>

    {{-- Danger zone --}}
    <div class="mt-6 bg-white border border-red-100 rounded-2xl p-5">
        <p class="text-sm font-semibold text-gray-900 mb-1">Delete Product</p>
        <p class="text-xs text-gray-500 mb-4">This permanently removes the product and cannot be undone.</p>
        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="text-sm text-red-500 hover:text-red-700 border border-red-200 hover:border-red-400 px-4 py-2 rounded-xl transition-colors">
                Delete product
            </button>
        </form>
    </div>
</div>
@endsection
