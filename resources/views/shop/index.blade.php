@extends('layouts.app')

@section('page_title', 'Shop')

@section('content')
<div class="space-y-6">
    <!-- Hero Banner -->
    <div class="tech-hero p-8 md:p-12">
        <div class="relative z-10 max-w-3xl">
            <div class="tech-chip mb-6">Premium Tech Catalog</div>
            <h1 class="text-4xl font-bold tracking-tight text-white md:text-5xl">Discover premium tech, made simple.</h1>
            <p class="mt-4 max-w-2xl text-lg leading-8 text-white/85">
                Browse laptops, accessories, and smart devices in a clean storefront built for trust, speed, and easier buying decisions.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white/90 backdrop-blur-md">Fast shipping</span>
                <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white/90 backdrop-blur-md">Trusted stock</span>
                <span class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white/90 backdrop-blur-md">Secure checkout</span>
            </div>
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
                        placeholder="Search products..." 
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
                    <i class="fas fa-search mr-2"></i>Search
                </button>
                <a href="{{ route('shop.index') }}" class="flex-1 rounded-2xl border border-white/10 bg-white/5 px-6 py-2.5 text-center text-sm font-semibold text-slate-200 transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300 lg:flex-none">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
        @if($products->isEmpty())
        <div class="tech-empty-state p-12 text-center">
            <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                <i class="fas fa-box text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white">No products found</h3>
            <p class="mt-2 text-slate-400">Try adjusting your search or filter to find what you're looking for.</p>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $product)
            <div class="product-card">
                <div class="relative aspect-square overflow-hidden bg-white/5">
                    @if($product->image)
                        <img 
                            src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}" 
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center">
                            <i class="fas fa-image text-4xl text-slate-500"></i>
                        </div>
                    @endif
                    
                    @if($product->available_for_order && $product->stock > 0)
                        <form action="{{ route('cart.store', $product->id) }}" method="POST" id="add-to-cart-{{ $product->id }}" class="absolute bottom-4 right-4">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button 
                                type="button"
                                onclick="event.preventDefault(); document.getElementById('add-to-cart-{{ $product->id }}').submit();"
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-violet-600 text-white shadow-lg shadow-cyan-500/25 transition hover:shadow-xl hover:scale-110 border border-white/10"
                            >
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <div class="card__body">
                    <div class="mb-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-cyan-400">{{ $product->brand ?? '' }}</p>
                        <h3 class="mt-1 text-lg font-bold text-white line-clamp-1">{{ $product->name }}</h3>
                    </div>

                    <div class="card__footer">
                        <div>
                            <span class="card__price text-white">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <span class="badge {{ $product->stock > 0 ? 'badge--success' : 'badge--danger' }}">
                            <i class="fas"></i>
                            {{ $product->stock > 0 ? 'In Stock' : 'Sold Out' }}
                        </span>
                    </div>

                    <a 
                        href="{{ route('products.show', $product->id) }}" 
                        class="btn-primary w-full"
                    >
                        <i class="fas fa-eye"></i>
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection