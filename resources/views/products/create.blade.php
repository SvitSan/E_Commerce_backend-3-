@extends('layouts.app')

@section('page_title', 'Add New Product')

@section('content')
<div class="fade-in space-y-6">
    <div class="tech-panel p-6 md:p-8">
        <div class="mb-8">
            <a href="{{ route('products.index') }}" class="btn-secondary mb-4 inline-flex items-center gap-2 text-sm">
                <i class="fas fa-arrow-left"></i>
                Back to Products
            </a>
            <div class="mt-4">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">PRODUCTS</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Add New Product</h1>
                <p class="mt-1 text-slate-400">Fill in the details to create a new product</p>
            </div>
        </div>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label for="category_id" class="form-label">Category *</label>
                    <select 
                        name="category_id" 
                        id="category_id"
                        required
                        class="tech-input"
                    >
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="form-label">Product Name *</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name"
                        required
                        class="tech-input"
                        placeholder="Enter product name"
                        value="{{ old('name') }}"
                    >
                    @error('name')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="brand" class="form-label">Brand</label>
                    <input 
                        type="text" 
                        name="brand" 
                        id="brand"
                        class="tech-input"
                        placeholder="Enter brand name"
                        value="{{ old('brand') }}"
                    >
                </div>

                <div>
                    <label for="price" class="form-label">Price ($) *</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="price" 
                        id="price"
                        required
                        class="tech-input"
                        placeholder="0.00"
                        value="{{ old('price') }}"
                    >
                    @error('price')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="form-label">Stock Quantity *</label>
                    <input 
                        type="number" 
                        name="stock" 
                        id="stock"
                        required
                        class="tech-input"
                        placeholder="0"
                        value="{{ old('stock', 0) }}"
                    >
                    @error('stock')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="description" class="form-label">Description</label>
                    <textarea 
                        name="description" 
                        id="description"
                        rows="4"
                        class="tech-input"
                        placeholder="Enter product description"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="lg:col-span-2">
                    <label for="image" class="form-label">Product Image</label>
                    <div class="tech-input upload-area">
                        <input 
                            type="file" 
                            name="image" 
                            id="image"
                            accept="image/*"
                            class="hidden"
                            onchange="document.getElementById('image-name').textContent = this.files[0]?.name || 'No file chosen'"
                        >
                        <label for="image" class="cursor-pointer">
                            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                <i class="fas fa-cloud-upload-alt text-2xl"></i>
                            </div>
                            <p class="text-sm font-semibold text-white">Click to upload image</p>
                            <p class="mt-1 text-xs text-slate-400">PNG, JPG up to 10MB</p>
                        </label>
                        <p id="image-name" class="mt-2 text-sm text-slate-400"></p>
                    </div>
                    <p class="mt-3 text-center text-sm text-slate-400">Or provide an image URL</p>
                    <input 
                        type="url" 
                        name="image_url" 
                        id="image_url"
                        placeholder="https://example.com/image.jpg" 
                        value="{{ old('image_url') }}"
                        class="tech-input mt-2"
                    >
                </div>
            </div>

            <div class="flex gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('products.index') }}" class="btn-secondary flex-1">
                    Cancel
                </a>
                <button 
                    type="submit" 
                    class="btn-primary flex-1"
                >
                    <i class="fas fa-plus mr-2"></i>
                    Create Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection