@extends('layouts.app')

@section('page_title', 'Edit User')

@section('content')
<div class="fade-in space-y-6">
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="mb-8">
            <a href="{{ route('users.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-300 transition hover:text-cyan-400">
                <i class="fas fa-arrow-left"></i>
                Back to Users
            </a>
            <div class="mt-4">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">USERS</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Edit User</h1>
                <p class="mt-1 text-slate-400">Update user information and permissions</p>
            </div>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label for="name" class="form-label">Full Name *</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name"
                        value="{{ old('name', $user->name) }}" 
                        required
                        class="tech-input"
                        placeholder="Enter full name"
                    >
                    @error('name')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="form-label">Email Address *</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        value="{{ old('email', $user->email) }}" 
                        required
                        class="tech-input"
                        placeholder="admin@techstore.com"
                    >
                    @error('email')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="form-label">Profile Image</label>
                    <div class="grid gap-4 md:grid-cols-2">
                        <!-- File Upload -->
                        <div>
                            <label for="profile_image" class="block mb-2 text-sm text-slate-300">Upload from device</label>
                            <div class="tech-input upload-area">
                                <input 
                                    type="file" 
                                    name="profile_image" 
                                    id="profile_image"
                                    accept="image/*"
                                    class="hidden"
                                    onchange="document.getElementById('profile-image-name').textContent = this.files[0]?.name || 'No file chosen'"
                                >
                                <label for="profile_image" class="cursor-pointer">
                                    <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                        <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                    </div>
                                    <p class="text-sm font-semibold text-white">Click to upload</p>
                                    <p class="mt-1 text-xs text-slate-400">PNG, JPG, WEBP up to 2MB</p>
                                </label>
                                <p id="profile-image-name" class="mt-2 text-sm text-slate-400"></p>
                            </div>
                        </div>
                        
                        <!-- URL Input -->
                        <div>
                            <label for="profile_image_url" class="block mb-2 text-sm text-slate-300">Or provide image URL</label>
                            <input 
                                type="url" 
                                name="profile_image_url" 
                                id="profile_image_url"
                                placeholder="https://example.com/avatar.jpg"
                                class="tech-input"
                                value="{{ old('profile_image_url') }}"
                            >
                            <p class="mt-1 text-xs text-slate-400">Enter a direct link to the image</p>
                        </div>
                    </div>
                    
                    @if($user->profile_image)
                        <div class="mt-4">
                            <p class="mb-2 text-sm font-semibold text-white">Current Profile Image:</p>
                            @php
                                $profileImagePath = filter_var($user->profile_image, FILTER_VALIDATE_URL) 
                                    ? $user->profile_image 
                                    : asset('storage/' . $user->profile_image);
                            @endphp
                            <img src="{{ $profileImagePath }}" 
                                 alt="{{ $user->name }}"
                                 class="h-24 w-24 rounded-2xl object-cover shadow-md border border-white/10">
                        </div>
                    @endif
                    @error('profile_image')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    @error('profile_image_url')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="form-label">Role *</label>
                    <select 
                        name="role" 
                        id="role"
                        required
                        class="tech-input"
                    >
                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @error('role')
                        <p class="mt-2 flex items-center gap-2 text-sm text-rose-400">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-6 border-t border-white/10">
                <a href="{{ route('users.index') }}" class="btn-secondary flex-1">
                    Cancel
                </a>
                <button 
                    type="submit" 
                    class="btn-primary flex-1"
                >
                    <i class="fas fa-save mr-2"></i>
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection