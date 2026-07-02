@extends('layouts.app')

@section('page_title', $product->name)

@section('content')
<div class="fade-in space-y-6">
    <a href="{{ route('products.index') }}" class="btn-secondary mb-4 inline-flex items-center gap-2 text-sm">
        <i class="fas fa-arrow-left"></i>
        Back to Products
    </a>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Product Image -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="aspect-square overflow-hidden rounded-3xl bg-white/5">
                @if($product->image)
                    <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}"
                         class="h-full w-full object-cover">
                @else
                    <div class="flex h-full w-full items-center justify-center">
                        <i class="fas fa-image text-6xl text-slate-500"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">PRODUCT DETAILS</p>
                <h1 class="mt-2 text-3xl font-bold text-white">{{ $product->name }}</h1>
                
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="badge badge--info">
                        {{ $product->category?->name ?? 'Uncategorized' }}
                    </span>
                    @if($product->brand)
                    <span class="badge badge--brand">
                            {{ $product->brand }}
                        </span>
                    @endif
                </div>

                <div class="mt-6">
                    <span class="text-4xl font-black text-white">${{ number_format($product->price, 2) }}</span>
                </div>
            </div>

            @if($product->description)
                <div class="mt-6 border-t border-white/10 pt-6">
                    <h3 class="text-lg font-bold text-white">Description</h3>
                    <p class="mt-2 text-slate-400 leading-relaxed">{{ $product->description }}</p>
                </div>
            @endif

            <div class="mt-6 border-t border-white/10 pt-6">
                <div class="flex items-center gap-2">
                    @if($product->available_for_order && $product->stock > 0)
                        <span class="badge badge--success">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @else
                        <span class="badge badge--danger">
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                            Out of Stock
                        </span>
                    @endif
                </div>

                @if($product->available_for_order && $product->stock > 0)
                    <form action="{{ route('cart.store', $product->id) }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <div class="flex items-center gap-4">
                            <label for="quantity" class="form-label">Quantity:</label>
                            <input 
                                type="number" 
                                name="quantity" 
                                id="quantity" 
                                value="1" 
                                min="1" 
                                max="{{ $product->stock }}"
                                class="tech-input w-24"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '') || '0';"
                            >
                        </div>
                        <button 
                            type="submit" 
                            class="btn-primary w-full"
                        >
                            <i class="fas fa-cart-plus"></i>
                            Add to Cart
                        </button>
                    </form>
                @else
                    <button 
                        disabled
                        class="mt-6 btn-primary w-full opacity-50 cursor-not-allowed"
                    >
                        <i class="fas fa-times-circle"></i>
                        Out of Stock
                    </button>
                @endif

                <a href="{{ route('shop.index') }}" class="btn-secondary mt-3 w-full">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection