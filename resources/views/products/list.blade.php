@extends('layouts.app')

@section('page_title', 'Products')

@section('content')
<div class="fade-in space-y-6">
    <!-- Header -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">MANAGEMENT</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Products Management</h1>
                <p class="mt-1 text-slate-400">Manage all products in your store</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                Add New Product
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <form method="GET" class="flex flex-col gap-4 lg:flex-row">
            <div class="flex-1">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Search by name or brand..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-2.5 pl-11 pr-4 text-sm text-white placeholder-slate-400 transition focus:border-cyan-400/40 focus:outline-none focus:ring-2 focus:ring-cyan-400/20"
                    >
                </div>
            </div>
            <div>
                <select name="category_id" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white transition focus:border-cyan-400/40 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 lg:w-64">
                    <option value="" class="bg-[#0b1220]">All Categories</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }} class="bg-[#0b1220]">
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:shadow-xl hover:shadow-cyan-500/30 lg:flex-none">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('products.index') }}" class="flex-1 rounded-2xl border border-white/10 bg-white/5 px-6 py-2.5 text-center text-sm font-semibold text-slate-200 transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300 lg:flex-none">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="tech-table tech-card-hover">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Image</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Product Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Category</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Brand</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Price</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Stock</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($products as $product)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}"
                                     class="h-14 w-14 rounded-xl object-cover">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-image text-lg"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-semibold text-white">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $product->category?->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $product->brand ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-white">${{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $product->stock > 0 ? 'badge--success' : 'badge--danger' }}">
                                {{ $product->stock }} in stock
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Delete this product?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 border border-rose-500/20 transition hover:bg-rose-500/20">
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12">
                            <div class="tech-empty-state p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-box text-2xl"></i>
                                </div>
                                <p class="font-semibold text-white">No products found</p>
                                <p class="mt-1 text-sm text-slate-400">Try adjusting your search or filter to find what you're looking for.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection