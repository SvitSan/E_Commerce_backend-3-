@extends('layouts.app')

@section('page_title', 'Checkout')

@section('content')
<div class="fade-in space-y-6">
    <div class="tech-panel p-6 md:p-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">CHECKOUT</p>
            <h1 class="mt-1 text-3xl font-bold text-white">Checkout</h1>
            <p class="mt-1 text-slate-400">Complete your order</p>
        </div>

    @if(session('error'))
        <div class="alert alert--error mt-4">
            <p class="alert__title">Error</p>
            <p class="alert__text">{{ session('error') }}</p>
        </div>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_380px]">
        <!-- Checkout Form -->
        <div class="tech-panel p-6 md:p-8">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">DETAILS</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Shipping & Payment</h3>
            </div>
            
            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="shipping_address" class="form-label">Shipping Address *</label>
                    <textarea 
                        name="shipping_address" 
                        id="shipping_address" 
                        rows="4" 
                        required
                        class="tech-input"
                        placeholder="Enter your full shipping address"
                    >{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <p class="form-error flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="payment_method" class="form-label">Payment Method *</label>
                    <select 
                        name="payment_method" 
                        id="payment_method" 
                        required
                        class="tech-input"
                    >
                        <option value="">Select payment method</option>
                        <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                        <option value="debit_card" {{ old('payment_method') == 'debit_card' ? 'selected' : '' }}>Debit Card</option>
                        <option value="paypal" {{ old('payment_method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                        <option value="cash_on_delivery" {{ old('payment_method') == 'cash_on_delivery' ? 'selected' : '' }}>Cash on Delivery</option>
                    </select>
                    @error('payment_method')
                        <p class="form-error flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <a href="{{ route('cart.index') }}" class="btn-secondary flex-1">
                        <i class="fas fa-arrow-left"></i>
                        Back to Cart
                    </a>
                    <button 
                        type="submit" 
                        class="btn-primary flex-1"
                    >
                        <i class="fas fa-lock mr-2"></i>
                        Place Order
                    </button>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="tech-panel p-6 md:p-8">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">SUMMARY</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Order Summary</h3>
            </div>
            
            <div class="space-y-4">
                @foreach($cartItems as $item)
                <div class="flex items-center gap-4 rounded-2xl bg-white/5 p-3 border border-white/5">
                    <div class="flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ filter_var($item->product->image, FILTER_VALIDATE_URL) ? $item->product->image : asset('storage/' . $item->product->image) }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="h-14 w-14 rounded-xl object-cover">
                        @else
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-white/5 text-slate-400 border border-white/10">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ $item->product->name }}</p>
                        <p class="text-xs text-slate-400">Qty: {{ $item->quantity }} x ${{ number_format($item->product->price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-white">${{ number_format($item->quantity * $item->product->price, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6 space-y-3 border-t border-white/10 pt-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-300">Subtotal</span>
                    <span class="font-semibold text-white">${{ number_format($total, 2) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-300">Tax (0%)</span>
                    <span class="font-semibold text-white">$0.00</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-gradient-to-r from-cyan-500/10 to-violet-500/10 p-4 border border-cyan-500/20">
                    <span class="font-bold text-white">Total</span>
                    <span class="text-xl font-black text-cyan-300">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection