@extends('layouts.app')

@section('page_title', 'Edit Category')

@section('content')
<div class="fade-in space-y-6">
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="mb-8">
            <a href="{{ route('categories.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-300 transition hover:text-cyan-400">
                <i class="fas fa-arrow-left"></i>
                Back to Categories
            </a>
            <div class="mt-4">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">CATEGORIES</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Edit Category</h1>
                <p class="mt-1 text-slate-400">Update category information</p>
            </div>
        </div>

        <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="form-label">Category Name *</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    value="{{ old('name', $category->name) }}" 
                    required
                    class="tech-input"
                    placeholder="e.g. Laptops"
                >
                @error('name')
                    <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="description" class="form-label">Description</label>
                <textarea 
                    name="description" 
                    id="description"
                    rows="5"
                    placeholder="Brief description of this category..."
                    class="tech-input"
                >{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="form-label">Category Image</label>
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- File Upload -->
                    <div>
                        <label for="image" class="block mb-2 text-sm text-slate-300">Upload from device</label>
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
                                <p class="text-sm font-semibold text-white">Click to upload</p>
                                <p class="mt-1 text-xs text-slate-400">PNG, JPG, WEBP up to 2MB</p>
                            </label>
                            <p id="image-name" class="mt-2 text-sm text-slate-400"></p>
                        </div>
                    </div>
                    
                    <!-- URL Input -->
                    <div>
                        <label for="image_url" class="block mb-2 text-sm text-slate-300">Or provide image URL</label>
                        <input 
                            type="url" 
                            name="image_url" 
                            id="image_url"
                            placeholder="https://example.com/image.jpg"
                            class="tech-input"
                            value="{{ old('image_url') }}"
                        >
                        <p class="mt-1 text-xs text-slate-400">Enter a direct link to the image</p>
                    </div>
                </div>
                @error('image')
                    <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                @enderror
                @error('image_url')
                    <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </p>
                @enderror
                
                @if($category->image)
                    <div class="mt-4">
                        <p class="mb-2 text-sm font-semibold text-white">Current Image:</p>
                        @php
                            $imagePath = filter_var($category->image, FILTER_VALIDATE_URL) 
                                ? $category->image 
                                : asset('storage/' . $category->image);
                        @endphp
                        <img src="{{ $imagePath }}" 
                             alt="{{ $category->name }}"
                             class="h-32 w-32 rounded-2xl object-cover shadow-md border border-white/10">
                    </div>
                @endif
            </div>

            <div class="flex gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('categories.index') }}" class="btn-secondary flex-1">
                    Cancel
                </a>
                <button 
                    type="submit" 
                    class="btn-primary flex-1"
                >
                    <i class="fas fa-save mr-2"></i>
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection