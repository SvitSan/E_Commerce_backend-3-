@extends('layouts.app')

@section('page_title', 'Shopping Cart')

@section('content')
<div class="fade-in space-y-6">
    <div class="tech-panel p-6 md:p-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">CART</p>
            <h1 class="mt-1 text-3xl font-bold text-white">Shopping Cart</h1>
            <p class="mt-1 text-slate-400">Review your items before checkout</p>
        </div>

        @if(session('error'))
            <div class="alert alert--error mt-4">
                <p class="alert__title">Error</p>
                <p class="alert__text">{{ session('error') }}</p>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert--success mt-4">
                <p class="alert__title">Success</p>
                <p class="alert__text">{{ session('success') }}</p>
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="tech-empty-state mt-8 p-12 text-center">
            <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                <i class="fas fa-shopping-cart text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-white">Your cart is empty</h3>
            <p class="mt-2 text-slate-400">Start shopping to add items to your cart</p>
            <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:shadow-xl hover:shadow-cyan-500/30">
                Browse Products
            </a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
            <div class="tech-panel p-6 md:p-8">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">ITEMS</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Cart Items ({{ $cartItems->count() }})</h3>
                </div>
                
                <div class="overflow-x-auto rounded-3xl border border-white/10">
                    <table class="w-full tech-table">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-white">Product</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-white">Price</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-white">Quantity</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-white">Subtotal</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-white">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach($cartItems as $item)
                            <tr class="transition hover:bg-white/5">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        @if($item->product->image)
                                            <img src="{{ filter_var($item->product->image, FILTER_VALIDATE_URL) ? $item->product->image : asset('storage/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->name }}"
                                                 class="h-16 w-16 rounded-xl object-cover">
                                        @else
                                            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-white/5 text-slate-400 border border-white/10">
                                                <i class="fas fa-image text-xl"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-white">{{ $item->product->name }}</p>
                                            <p class="text-sm text-slate-400">{{ $item->product->brand ?? 'No brand' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-white">${{ number_format($item->product->price, 2) }}</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                               min="1" max="{{ $item->product->stock }}" 
                                               onchange="this.form.submit()"
                                               class="tech-input w-20 rounded-xl bg-white/5 px-3 py-1.5 text-center text-sm">
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-white">${{ number_format($item->quantity * $item->product->price, 2) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST" 
                                          onsubmit="return confirm('Remove this item?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 border border-rose-500/20 transition hover:bg-rose-500/20">
                                            <i class="fas fa-trash mr-1"></i>
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tech-panel p-6 md:p-8">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">SUMMARY</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Order Summary</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between rounded-2xl bg-white/5 p-4 border border-white/5">
                        <span class="text-sm text-slate-300">Subtotal</span>
                        <span class="font-semibold text-white">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white/5 p-4 border border-white/5">
                        <span class="text-sm text-slate-300">Tax (0%)</span>
                        <span class="font-semibold text-white">$0.00</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-gradient-to-r from-cyan-500/10 to-violet-500/10 p-4 border border-cyan-500/20">
                        <span class="font-bold text-white">Total</span>
                        <span class="text-xl font-black text-cyan-300">${{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full">
                        <i class="fas fa-lock"></i>
                        Proceed to Checkout
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-secondary w-full">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection