@extends('layouts.app')

@section('page_title', 'Orders')

@section('content')
<div class="fade-in space-y-6">
    <!-- Stats Cards -->
    <div class="grid gap-6 md:grid-cols-3">
        <div class="stat-card stat-card--indigo">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">Total Orders</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['total_orders'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">All time</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>

        <div class="stat-card stat-card--amber">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">Pending Orders</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['pending_orders'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">Awaiting processing</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <div class="stat-card stat-card--emerald">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">Completed Orders</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['completed_orders'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">Successfully delivered</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-check"></i>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <form method="GET" class="flex flex-col gap-4 sm:flex-row">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search orders by ID or customer..."
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-slate-400 transition focus:border-cyan-400/40 focus:outline-none focus:ring-2 focus:ring-cyan-400/20"
                >
            </div>
            <div>
                <select name="status" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white transition focus:border-cyan-400/40 focus:outline-none focus:ring-2 focus:ring-cyan-400/20">
                    <option value="" class="bg-[#0b1220]">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="bg-[#0b1220]">Pending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }} class="bg-[#0b1220]">Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }} class="bg-[#0b1220]">Cancelled</option>
                </select>
            </div>
            <button type="submit" class="rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:shadow-xl hover:shadow-cyan-500/30">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="tech-table">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Order ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Customer</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Amount</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Date</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($orders as $order)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-sm font-medium text-white">#{{ $order->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 text-sm font-bold text-white">
                                    {{ strtoupper(mb_substr($order->user?->name ?? 'G', 0, 1)) }}
                                </div>
                                <span class="font-semibold text-white">{{ $order->user?->name ?? 'Guest' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-white">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $order->status === 'completed' ? 'badge--success' : ($order->status == 'pending' ? 'badge--warning' : 'badge--danger') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $order->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                <i class="fas fa-eye"></i>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12">
                            <div class="tech-empty-state p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-shopping-cart text-2xl"></i>
                                </div>
                                <p class="font-semibold text-white">No orders found</p>
                                <p class="mt-1 text-sm text-slate-400">Try adjusting your search or filter</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection