@extends('layouts.app')

@section('page_title', $category->name)

@section('content')
<div class="fade-in space-y-6">
    <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 transition hover:text-indigo-600">
        <i class="fas fa-arrow-left"></i>
        Back to Categories
    </a>

    <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="tech-card p-6 md:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-500">CATEGORY DETAILS</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $category->name }}</h1>
            <p class="mt-3 text-slate-500">
                {{ $category->description ?? 'No description provided.' }}
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Category ID</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">#{{ $category->id }}</p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Created</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">
                        {{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Updated</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">
                        {{ $category->updated_at ? $category->updated_at->format('M d, Y') : 'N/A' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-gradient-to-r from-indigo-50 to-purple-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">State</p>
                    <p class="mt-1 text-lg font-bold text-slate-900">Ready for products</p>
                </div>
            </div>
        </div>

        <div class="tech-card p-6 md:p-8">
            <div class="text-center">
                <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-500 to-purple-600 text-3xl font-bold text-white shadow-lg shadow-indigo-500/20">
                    <i class="fas fa-tag"></i>
                </div>
                <h2 class="mt-4 text-2xl font-bold text-slate-900">{{ $category->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Category overview</p>
            </div>

            <div class="mt-6 space-y-3 border-t border-slate-200 pt-6">
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                    <span class="text-sm text-slate-600">Description</span>
                    <span class="max-w-[55%] truncate text-right font-semibold text-slate-900">
                        {{ $category->description ? 'Available' : 'Not provided' }}
                    </span>
                </div>

                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                    <span class="text-sm text-slate-600">Created At</span>
                    <span class="font-semibold text-slate-900">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</span>
                </div>

                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                    <span class="text-sm text-slate-600">Last Updated</span>
                    <span class="font-semibold text-slate-900">{{ $category->updated_at ? $category->updated_at->format('M d, Y') : 'N/A' }}</span>
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('categories.edit', $category) }}" class="tech-button-primary flex-1 px-6 py-3">
                    <i class="fas fa-pen"></i>
                    Edit Category
                </a>
                <a href="{{ route('categories.index') }}" class="tech-button-secondary flex-1 px-6 py-3">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
