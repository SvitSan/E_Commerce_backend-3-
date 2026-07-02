@extends('layouts.app')

@section('page_title', 'Order #' . str_pad($order->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="fade-in space-y-6">
    <!-- Header -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">ORDERS</p>
                <h1 class="mt-1 text-3xl font-bold text-white">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
                <p class="mt-1 text-sm text-slate-400">{{ $order->created_at->format('l, d F Y \a\t H:i') }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300">
                <i class="fas fa-arrow-left"></i>
                Back to Orders
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main Content -->
        <div class="space-y-6 lg:col-span-2">
            <!-- Order Information Card -->
            <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">INFORMATION</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Order Details</h3>
                </div>

                <!-- Status Badges -->
                <div class="mb-6 flex flex-wrap gap-3">
                    <span class="badge {{ $order->status === 'completed' ? 'badge--success' : ($order->status === 'pending' ? 'badge--warning' : 'badge--danger') }}">
                        <span class="h-2 w-2 rounded-full {{ $order->status === 'completed' ? 'bg-emerald-500' : ($order->status === 'pending' ? 'bg-amber-500' : 'bg-slate-500') }}"></span>
                        Order: {{ ucfirst($order->status) }}
                    </span>
                    <span class="badge {{ $order->payment_status_badge ?? 'badge--info' }}">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                    <span class="badge {{ $order->delivery_status_badge ?? 'badge--info' }}">
                        Delivery: {{ ucfirst($order->delivery_status) }}
                    </span>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Customer Info -->
                    <div class="rounded-2xl bg-white/5 p-4 border border-white/5">
                        <div class="mb-3 flex items-center gap-2">
                            <i class="fas fa-user text-slate-400"></i>
                            <h4 class="font-semibold text-white">Customer</h4>
                        </div>
                        <p class="font-semibold text-white">{{ $order->user?->name ?? 'Guest Customer' }}</p>
                        <p class="text-sm text-slate-400">{{ $order->user?->email ?? 'No email provided' }}</p>
                    </div>

                    <!-- Payment Info -->
                    <div class="rounded-2xl bg-white/5 p-4 border border-white/5">
                        <div class="mb-3 flex items-center gap-2">
                            <i class="fas fa-credit-card text-slate-400"></i>
                            <h4 class="font-semibold text-white">Payment</h4>
                        </div>
                        <p class="font-semibold text-white">{{ ucfirst($order->payment_method ?? 'Not Specified') }}</p>
                        <p class="text-sm text-slate-400">Status: {{ ucfirst($order->payment_status) }}</p>
                    </div>

                    <!-- Shipping Address -->
                    <div class="rounded-2xl bg-white/5 p-4 md:col-span-2 border border-white/5">
                        <div class="mb-3 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-slate-400"></i>
                            <h4 class="font-semibold text-white">Shipping Address</h4>
                        </div>
                        <p class="text-sm text-slate-400">{{ $order->shipping_address ?? 'No shipping address provided.' }}</p>
                    </div>

                    @if($order->tracking_number)
                    <div class="rounded-2xl bg-cyan-500/10 p-4 border border-cyan-500/20">
                        <div class="mb-3 flex items-center gap-2">
                            <i class="fas fa-truck text-cyan-400"></i>
                            <h4 class="font-semibold text-white">Tracking Number</h4>
                        </div>
                        <p class="font-mono text-sm font-semibold text-cyan-300">{{ $order->tracking_number }}</p>
                    </div>
                    @endif

                    @if($order->delivery_notes)
                    <div class="rounded-2xl bg-amber-500/10 p-4 border border-amber-500/20">
                        <div class="mb-3 flex items-center gap-2">
                            <i class="fas fa-sticky-note text-amber-400"></i>
                            <h4 class="font-semibold text-white">Delivery Notes</h4>
                        </div>
                        <p class="text-sm text-slate-400">{{ $order->delivery_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">ITEMS</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Order Items</h3>
                </div>
                
                <div class="space-y-4">
                    @forelse($order->items as $item)
                        <div class="flex items-center gap-4 rounded-3xl bg-white/5 p-4 transition hover:bg-white/10 border border-white/5">
                            <div class="flex-shrink-0">
                                @if($item->product?->image)
                                    <img src="{{ filter_var($item->product->image, FILTER_VALIDATE_URL) ? $item->product->image : asset('storage/' . $item->product->image) }}" 
                                         alt="{{ $item->product->name }}"
                                         class="h-20 w-20 rounded-xl object-cover">
                                @else
                                    <div class="flex h-20 w-20 items-center justify-center rounded-xl bg-white/5 text-slate-400 border border-white/10">
                                        <i class="fas fa-box text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-white">{{ $item->product?->name ?? 'Unknown Product' }}</p>
                                <p class="text-sm text-slate-400">{{ $item->product?->brand ?? '' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-slate-400">Qty: <span class="font-semibold text-white">{{ $item->quantity }}</span></p>
                                <p class="text-lg font-bold text-white">${{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="tech-empty-state py-12 text-center">
                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                <i class="fas fa-box text-2xl"></i>
                            </div>
                            <p class="font-semibold text-white">No items found</p>
                            <p class="mt-1 text-sm text-slate-400">This order doesn't have any items</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Update Tracking Form -->
            <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">MANAGEMENT</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Update Tracking Information</h3>
                </div>
                
                <form method="POST" action="{{ route('orders.updateStatus', $order->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label for="payment_status" class="mb-2 block text-sm font-semibold text-white">Payment Status</label>
                            <select 
                                id="payment_status" 
                                name="payment_status"
                                class="tech-input"
                            >
                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label for="delivery_status" class="mb-2 block text-sm font-semibold text-white">Delivery Status</label>
                            <select 
                                id="delivery_status" 
                                name="delivery_status"
                                class="tech-input"
                            >
                                <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->delivery_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->delivery_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->delivery_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label for="tracking_number" class="mb-2 block text-sm font-semibold text-white">Tracking Number</label>
                            <input
                                type="text"
                                id="tracking_number"
                                name="tracking_number"
                                value="{{ $order->tracking_number }}"
                                placeholder="Enter tracking number if available"
                                class="tech-input"
                            >
                        </div>

                        <div class="md:col-span-2">
                            <label for="delivery_notes" class="mb-2 block text-sm font-semibold text-white">Delivery Notes</label>
                            <textarea
                                id="delivery_notes"
                                name="delivery_notes"
                                rows="4"
                                placeholder="Add delivery notes or special instructions"
                                class="tech-input"
                            >{{ $order->delivery_notes }}</textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-6 border-t border-white/10">
                        <a href="{{ route('orders.index') }}" class="btn-secondary flex-1">
                            Back to Orders
                        </a>
                        <button 
                            type="submit" 
                            class="btn-primary flex-1"
                        >
                            <i class="fas fa-save mr-2"></i>
                            Update Tracking
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Summary -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">SUMMARY</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Order Info</h3>
            </div>
            
            <div class="space-y-4">
                <div class="rounded-2xl bg-gradient-to-br from-cyan-500/10 to-violet-500/10 p-4 border border-cyan-500/20">
                    <p class="text-sm text-slate-300">Total Amount</p>
                    <p class="text-2xl font-black text-cyan-300">${{ number_format($order->total_amount, 2) }}</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-2xl bg-white/5 p-3 border border-white/5">
                        <span class="text-sm text-slate-300">Order ID</span>
                        <span class="font-semibold text-white">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white/5 p-3 border border-white/5">
                        <span class="text-sm text-slate-300">Placed On</span>
                        <span class="font-semibold text-white">{{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-white/5 p-3 border border-white/5">
                        <span class="text-sm text-slate-300">Status</span>
                        <span class="badge {{ $order->status === 'completed' ? 'badge--success' : ($order->status === 'pending' ? 'badge--warning' : 'badge--danger') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection