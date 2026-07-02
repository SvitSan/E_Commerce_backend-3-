@extends('layouts.app')

@section('page_title', 'Categories')

@section('content')
<div class="fade-in space-y-6">
    <!-- Header -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">CATEGORIES</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Categories</h1>
                <p class="mt-1 text-slate-400">Organize your products efficiently</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                New Category
            </a>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="tech-table tech-card-hover">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Image</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Description</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Created</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($categories as $category)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            @if($category->image)
                                @php
                                    $imagePath = filter_var($category->image, FILTER_VALIDATE_URL) 
                                        ? $category->image 
                                        : asset('storage/' . $category->image);
                                @endphp
                                <img src="{{ $imagePath }}" 
                                     alt="{{ $category->name }}"
                                     class="h-12 w-12 rounded-xl object-cover shadow-md border border-white/10">
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 text-sm font-bold text-white">
                                    <i class="fas fa-tag"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="font-semibold text-white">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $category->description ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $category->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                                <button data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}" class="inline-flex items-center gap-2 rounded-xl bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 border border-rose-500/20 transition hover:bg-rose-500/20">
                                    <i class="fas fa-trash"></i>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12">
                            <div class="tech-empty-state p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-tags text-2xl"></i>
                                </div>
                                <p class="font-semibold text-white">No categories yet</p>
                                <p class="mt-1 text-sm text-slate-400">Create your first category to organize products</p>
                                <a href="{{ route('categories.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:shadow-xl hover:shadow-cyan-500/30">
                                    <i class="fas fa-plus"></i>
                                    Create Category
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
        <div class="p-6">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Modals -->
@foreach($categories as $category)
    @include('categories.delete', ['category' => $category])
@endforeach
@endsection