@extends('layouts.app')
@section('title', 'Add Product')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 mb-5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to dashboard
    </a>
    <h1 class="text-3xl font-black text-gray-900 mb-8">Add a Product</h1>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border p-5 sm:p-8 space-y-5">
        @csrf
        @if($errors->any())
            <div class="bg-red-50 rounded-xl p-4 text-red-700 text-sm">@foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach</div>
        @endif
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Product Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Describe your product...">{{ old('description') }}</textarea>
        </div>
        <div x-data="{ tagInput: '', tags: {{ json_encode(old('tags', [])) }} }">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Tags <span class="text-gray-400 font-normal text-xs">optional — press Enter or comma to add</span></label>
            <div class="border rounded-xl px-3 py-2 flex flex-wrap gap-1.5 focus-within:ring-2 focus-within:ring-blue-500">
                <template x-for="(tag, i) in tags" :key="i">
                    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded-full">
                        <span x-text="tag"></span>
                        <button type="button" @click="tags.splice(i,1)" class="text-gray-400 hover:text-red-500 leading-none">×</button>
                        <input type="hidden" :name="'tags[]'" :value="tag">
                    </span>
                </template>
                <input type="text" x-model="tagInput" placeholder="Add a tag…"
                       @keydown.enter.prevent="if(tagInput.trim() && tags.length < 10){ tags.push(tagInput.trim()); tagInput=''; }"
                       @keydown.188.prevent="if(tagInput.trim() && tags.length < 10){ tags.push(tagInput.trim()); tagInput=''; }"
                       class="flex-1 min-w-[120px] text-sm outline-none bg-transparent py-0.5">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Price (USD) * <span class="text-gray-400 font-normal text-xs">min $50</span></label>
                <input type="number" step="0.01" min="50" name="price" value="{{ old('price') }}" required placeholder="50.00" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', 1) }}" required min="0" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category') }}" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        <div x-data="imagePreview()" x-init="init()">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Product Images (up to 5)</label>

            {{-- Drop zone --}}
            <label class="relative flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-200 rounded-xl p-6 cursor-pointer hover:border-gray-400 hover:bg-gray-50 transition-colors"
                   @dragover.prevent @drop.prevent="handleDrop($event)">
                <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm text-gray-500">Click to upload or drag & drop</p>
                <p class="text-xs text-gray-400 mt-1">PNG, JPG, WEBP up to 10MB each · max 5 images</p>
                <input type="file" name="images[]" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer" @change="handleFiles($event)">
            </label>

            {{-- Previews --}}
            <div x-show="previews.length > 0" class="flex flex-wrap gap-2 mt-3">
                <template x-for="(src, i) in previews" :key="i">
                    <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-gray-200 group">
                        <img :src="src" class="w-full h-full object-cover">
                        <button type="button" @click="removePreview(i)"
                            class="absolute top-0.5 right-0.5 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            ×
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <script>
        function imagePreview() {
            return {
                previews: [],
                init() {},
                handleFiles(e) {
                    const files = Array.from(e.target.files).slice(0, 5);
                    this.previews = [];
                    files.forEach(file => {
                        const reader = new FileReader();
                        reader.onload = ev => this.previews.push(ev.target.result);
                        reader.readAsDataURL(file);
                    });
                },
                handleDrop(e) {
                    const input = this.$el.querySelector('input[type=file]');
                    const dt = new DataTransfer();
                    Array.from(e.dataTransfer.files)
                        .filter(f => f.type.startsWith('image/'))
                        .slice(0, 5)
                        .forEach(f => dt.items.add(f));
                    input.files = dt.files;
                    this.previews = [];
                    Array.from(dt.files).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = ev => this.previews.push(ev.target.result);
                        reader.readAsDataURL(file);
                    });
                },
            };
        }
        </script>
        <button type="submit" class="btn-primary w-full py-4">Add Product</button>
    </form>
</div>
@endsection
