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

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-200 p-5 sm:p-8 space-y-5">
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

        <div x-data="{ tagInput: '', tags: {{ json_encode(old('tags', $product->tags ?? [])) }} }">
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
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Price (USD) <span class="text-red-400">*</span></label>
                <input type="number" step="0.01" min="50" name="price" value="{{ old('price', $product->price) }}" required class="input-base">
                <p class="text-xs text-gray-400 mt-1">Minimum $50 USD</p>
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

        {{-- Add new images --}}
        <div x-data="imagePreviewEdit()" x-init="init()">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Add More Images</label>
            <label class="relative flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-200 rounded-xl p-5 cursor-pointer hover:border-gray-400 hover:bg-gray-50 transition-colors"
                   @dragover.prevent @drop.prevent="handleDrop($event)">
                <svg class="w-7 h-7 text-gray-300 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm text-gray-500">Click to upload or drag & drop</p>
                <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, WEBP up to 10MB each</p>
                <input type="file" name="images[]" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer" @change="handleFiles($event)">
            </label>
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
        function imagePreviewEdit() {
            return {
                previews: [], files: [],
                init() {},
                handleFiles(e) {
                    Array.from(e.target.files).forEach(f => this.addFile(f));
                    e.target.value = '';
                    this.syncInput();
                },
                handleDrop(e) {
                    Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/')).forEach(f => this.addFile(f));
                    this.syncInput();
                },
                addFile(file) {
                    if (this.files.length >= 5) return;
                    this.files.push(file);
                    const reader = new FileReader();
                    reader.onload = e => this.previews.push(e.target.result);
                    reader.readAsDataURL(file);
                },
                removePreview(i) { this.previews.splice(i,1); this.files.splice(i,1); this.syncInput(); },
                syncInput() {
                    const dt = new DataTransfer();
                    this.files.forEach(f => dt.items.add(f));
                    const input = this.$el.querySelector('input[type=file]');
                    if (input) input.files = dt.files;
                },
            };
        }
        </script>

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
