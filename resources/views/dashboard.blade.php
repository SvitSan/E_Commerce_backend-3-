@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="fade-in space-y-6">
    <!-- Welcome Banner -->
    <div class="tech-hero">
        <div class="relative z-10 px-8 py-16 text-center md:py-24">
            <div class="mx-auto inline-flex items-center rounded-full border border-white/20 bg-white/15 px-5 py-2.5 backdrop-blur-md">
                <span class="mr-3 h-3 w-3 animate-pulse rounded-full bg-emerald-300 shadow-[0_0_12px_rgba(52,211,153,0.6)]"></span>
                <span class="text-xs font-semibold tracking-[0.3em] text-white/90">TECHSTORE ADMIN PANEL</span>
            </div>

            <h1 class="mb-6 text-5xl font-bold leading-none tracking-tighter text-white md:text-6xl">
                Welcome back, <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 via-white to-pink-300">{{ Auth::user()->name }}</span>!
            </h1>

            <p class="mx-auto max-w-2xl text-xl text-white/80 md:text-2xl">
                Here is what is happening with your store today | {{ now()->format('l, d M Y') }}
            </p>
        </div>
    </div>

    <!-- Notifications Section -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">NOTIFICATIONS</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Recent Notifications</h3>
            </div>
            <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-cyan-400 transition hover:text-cyan-300">
                View All
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="space-y-3">
            @forelse($recentNotifications ?? [] as $notification)
                <div class="flex items-start gap-4 rounded-2xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/25 hover:bg-white/10">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl border border-white/10 text-lg
                        @if($notification->type === 'order_confirmation') bg-emerald-500/10 text-emerald-300 border-emerald-500/20
                        @elseif($notification->type === 'shipping_update') bg-blue-500/10 text-blue-300 border-blue-500/20
                        @elseif($notification->type === 'delivery_confirmation') bg-violet-500/10 text-violet-300 border-violet-500/20
                        @elseif($notification->type === 'promotion') bg-rose-500/10 text-rose-300 border-rose-500/20
                        @else bg-cyan-500/10 text-cyan-300 border-cyan-500/20 @endif">
                        <i class="fas
                            @if($notification->type === 'order_confirmation') fa-shopping-bag
                            @elseif($notification->type === 'shipping_update') fa-truck
                            @elseif($notification->type === 'delivery_confirmation') fa-check-circle
                            @elseif($notification->type === 'promotion') fa-gift
                            @else fa-bell @endif">
                        </i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h4 class="font-semibold text-white truncate">{{ $notification->title }}</h4>
                            @if(!$notification->is_read)
                                <span class="flex h-2 w-2 flex-shrink-0 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.6)]"></span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-slate-400 line-clamp-2">{{ $notification->message }}</p>
                        <span class="mt-2 inline-block text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-white/10 bg-white/5 p-8 text-center">
                    <i class="fas fa-bell-slash text-3xl text-slate-500 mb-3"></i>
                    <p class="text-sm text-slate-400">No notifications yet. Notifications will appear here when sent to users.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Main Stats -->
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        <div class="stat-card stat-card--indigo">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/85">Total Users</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['total_users'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">Registered accounts</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-2xl border border-white/10 shadow-lg shadow-cyan-500/20">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <div class="stat-card stat-card--emerald">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/85">Total Revenue</p>
                <p class="mt-6 text-4xl font-black tracking-tight">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</p>
                <p class="mt-2 text-sm text-white/75">This month</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-2xl border border-white/10 shadow-lg shadow-emerald-500/20">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>

        <div class="stat-card stat-card--amber">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/85">Pending Orders</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['pending_orders'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">Needs attention</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-2xl border border-white/10 shadow-lg shadow-amber-500/20">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <div class="stat-card stat-card--violet">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/85">Total Products</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['total_products'] ?? 0) }}</p>
                <p class="mt-2 text-sm text-white/75">In catalog</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-2xl border border-white/10 shadow-lg shadow-violet-500/20">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Activity -->
    <div class="grid gap-6 xl:grid-cols-[1.35fr_0.9fr]">
        <!-- Bar Chart -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">OVERVIEW</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Platform Snapshot</h3>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 md:grid-cols-5">
                @foreach($chartItems as $item)
                    @php $barHeight = max(20, round(($item['value'] / $chartMax) * 100)); @endphp
                    <div class="flex flex-col items-center">
                        <div class="flex h-64 w-full items-end rounded-3xl bg-white/5 p-3 border border-white/5">
                            <div class="w-full rounded-2xl bg-gradient-to-t {{ $item['color'] }} shadow" 
                                 style="height: {{ $barHeight }}%"></div>
                        </div>
                        <div class="mt-4 text-center">
                            <p class="font-semibold text-white">{{ $item['label'] }}</p>
                            <p class="text-sm text-slate-400">{{ number_format($item['value']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-bold text-white">Recent Orders</h3>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-cyan-400 transition hover:text-cyan-300">
                    View All
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentOrders ?? [] as $order)
                    <div class="flex items-center justify-between rounded-3xl bg-white/5 p-4 transition hover:bg-white/10 border border-white/5">
                        <div class="flex items-center gap-4">
                            <div class="text-cyan-400">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-white">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-sm text-slate-400">{{ $order->user?->name ?? 'Guest' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-white">${{ number_format($order->total_price ?? 0, 2) }}</p>
                            <span class="inline-block mt-1 rounded-full px-3 py-1 text-xs font-semibold border border-white/10
                                @if($order->status === 'completed') bg-emerald-500/10 text-emerald-300 border-emerald-500/20
                                @elseif($order->status === 'pending') bg-amber-500/10 text-amber-300 border-amber-500/20
                                @else bg-white/5 text-slate-300 border-white/10 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-slate-400">No recent orders yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid gap-6 xl:grid-cols-2">
        <!-- Recent Users -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">PEOPLE</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Recent Users</h3>
                </div>
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-cyan-400 transition hover:text-cyan-300">
                    Manage Users
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                @forelse($recentUsers ?? [] as $user)
                    <div class="rounded-3xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/25 hover:shadow-md">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 font-semibold">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-white">{{ $user->name }}</p>
                                <p class="truncate text-sm text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold border border-white/10 {{ $user->role === 'admin' ? 'bg-violet-500/10 text-violet-300 border-violet-500/20' : 'bg-cyan-500/10 text-cyan-300 border-cyan-500/20' }}">
                                {{ ucfirst($user->role ?? 'customer') }}
                            </span>
                            <span class="text-xs text-slate-500">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 py-8 text-center text-slate-400">No recent users.</div>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">QUICK ACTIONS</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Jump into the system</h3>
            </div>

            <div class="mt-6 space-y-3">
                <a href="{{ route('users.index') }}" class="group flex items-center justify-between rounded-3xl border border-white/5 bg-white/5 px-4 py-4 transition-all hover:border-rose-500/25 hover:bg-rose-500/10 hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-500/10 text-rose-300 border border-rose-500/20 transition group-hover:scale-110">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-white">Manage Users</p>
                            <p class="text-sm text-slate-400">View, search, and manage user accounts</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-sm text-slate-400 transition group-hover:translate-x-1"></i>
                </a>

                <a href="{{ route('products.index') }}" class="group flex items-center justify-between rounded-3xl border border-white/5 bg-white/5 px-4 py-4 transition-all hover:border-cyan-500/25 hover:bg-cyan-500/10 hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 transition group-hover:scale-110">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-white">Manage Products</p>
                            <p class="text-sm text-slate-400">Add, update, and organize inventory</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-sm text-slate-400 transition group-hover:translate-x-1"></i>
                </a>

                <a href="{{ route('categories.index') }}" class="group flex items-center justify-between rounded-3xl border border-white/5 bg-white/5 px-4 py-4 transition-all hover:border-violet-500/25 hover:bg-violet-500/10 hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-500/10 text-violet-300 border border-violet-500/20 transition group-hover:scale-110">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-white">Manage Categories</p>
                            <p class="text-sm text-slate-400">Keep your catalog structured</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-sm text-slate-400 transition group-hover:translate-x-1"></i>
                </a>

                <a href="{{ route('orders.index') }}" class="group flex items-center justify-between rounded-3xl border border-white/5 bg-white/5 px-4 py-4 transition-all hover:border-amber-500/25 hover:bg-amber-500/10 hover:shadow-md">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-500/10 text-amber-300 border border-amber-500/20 transition group-hover:scale-110">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-white">Review Orders</p>
                            <p class="text-sm text-slate-400">Track delivery and payment status</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-sm text-slate-400 transition group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
