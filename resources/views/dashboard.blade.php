@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="fade-in space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-cyan-500 via-teal-500 to-emerald-600 p-8 shadow-2xl">
        <div class="relative z-10">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-4 py-2 backdrop-blur-md">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-300 shadow-[0_0_12px_rgba(52,211,153,0.6)]"></span>
                <span class="text-xs font-semibold tracking-[0.2em] text-white/90">SYSTEM ACTIVE & STABLE</span>
            </div>

            <h1 class="mb-3 text-4xl font-bold leading-tight text-white md:text-5xl">
                Welcome back,<br>
                <span class="text-cyan-100">{{ Auth::user()->name }}</span>
            </h1>

            <p class="max-w-3xl text-base text-white/90 md:text-lg">
                All systems are operational. You have <span class="font-semibold text-white">{{ $stats['pending_orders'] ?? 0 }} active sessions</span> and <span class="font-semibold text-white">{{ $stats['pending_orders'] ?? 0 }} pending orders</span> that require your attention. The terminal is primed with 99.9% uptime.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-lg transition hover:bg-gray-100">
                    Review Reports
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                    Quick Audit
                </a>
            </div>
        </div>

        <!-- Decorative elements -->
        <div class="absolute right-0 top-0 h-full w-1/2 opacity-20">
            <svg class="h-full w-full" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 250 L100 200 L150 220 L200 150 L250 180 L300 100 L350 120" stroke="white" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="300" cy="100" r="4" fill="white"/>
                <circle cx="200" cy="150" r="4" fill="white"/>
                <circle cx="100" cy="200" r="4" fill="white"/>
            </svg>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <!-- Total Users -->
        <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg transition hover:border-cyan-400/30 hover:shadow-xl">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Users</p>
                        <p class="mt-3 text-3xl font-bold text-white">{{ number_format($stats['total_users'] ?? 0) }}</p>
                        <div class="mt-2 flex items-center gap-1 text-xs text-emerald-400">
                            <i class="fas fa-arrow-up"></i>
                            <span class="font-semibold">+12%</span>
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-2xl text-cyan-400 shadow-lg">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-white/5">
                    <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-cyan-500 to-teal-500"></div>
                </div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg transition hover:border-emerald-400/30 hover:shadow-xl">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Revenue</p>
                        <p class="mt-3 text-3xl font-bold text-white">${{ number_format($stats['total_revenue'] ?? 0, 0) }}</p>
                        <div class="mt-2 flex items-center gap-1 text-xs text-emerald-400">
                            <i class="fas fa-arrow-up"></i>
                            <span class="font-semibold">+8.4%</span>
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-2xl text-emerald-400 shadow-lg">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-white/5">
                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                </div>
            </div>
        </div>

        <!-- Active Orders -->
        <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg transition hover:border-amber-400/30 hover:shadow-xl">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Active Orders</p>
                        <p class="mt-3 text-3xl font-bold text-white">{{ number_format($stats['total_orders'] ?? 0) }}</p>
                        <div class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2 py-0.5 text-xs font-semibold text-emerald-400 border border-emerald-500/20">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                            LIVE
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-2xl text-amber-400 shadow-lg">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <div class="mt-4 flex gap-1">
                    <div class="h-1 flex-1 rounded-full bg-amber-400"></div>
                    <div class="h-1 flex-1 rounded-full bg-amber-400"></div>
                    <div class="h-1 flex-1 rounded-full bg-amber-400"></div>
                    <div class="h-1 flex-1 rounded-full bg-white/10"></div>
                </div>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg transition hover:border-violet-400/30 hover:shadow-xl">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Conv. Rate</p>
                        <p class="mt-3 text-3xl font-bold text-white">4.8%</p>
                        <div class="mt-2 flex items-center gap-1 text-xs text-rose-400">
                            <i class="fas fa-arrow-down"></i>
                            <span class="font-semibold">-0.2%</span>
                        </div>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-2xl text-violet-400 shadow-lg">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-white/5">
                    <div class="h-full w-1/2 rounded-full bg-gradient-to-r from-violet-500 to-purple-500"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 xl:grid-cols-3">
        <!-- Platform Growth Velocity Chart -->
        <div class="xl:col-span-2 rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-white">Platform Growth Velocity</h3>
                    <p class="mt-1 text-sm text-slate-400">Real-time user acquisition and transaction density</p>
                </div>
                <div class="flex gap-2">
                    <button class="rounded-lg bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-400 border border-cyan-500/20">Live</button>
                    <button class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-400 hover:text-white">History</button>
                </div>
            </div>

            <!-- Chart Area -->
            <div class="relative h-64 w-full">
                <svg class="h-full w-full" viewBox="0 0 600 200" preserveAspectRatio="none">
                    <!-- Grid lines -->
                    <line x1="0" y1="50" x2="600" y2="50" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    <line x1="0" y1="100" x2="600" y2="100" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    <line x1="0" y1="150" x2="600" y2="150" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    
                    <!-- Gradient fill -->
                    <defs>
                        <linearGradient id="chartGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#22d3ee;stop-opacity:0.3" />
                            <stop offset="100%" style="stop-color:#22d3ee;stop-opacity:0" />
                        </linearGradient>
                    </defs>
                    
                    <!-- Area fill -->
                    <path d="M 0 180 L 0 150 Q 50 140, 100 120 T 200 100 T 300 80 T 400 90 T 500 60 T 600 40 L 600 180 Z" 
                          fill="url(#chartGradient)" />
                    
                    <!-- Line -->
                    <path d="M 0 150 Q 50 140, 100 120 T 200 100 T 300 80 T 400 90 T 500 60 T 600 40" 
                          stroke="#22d3ee" stroke-width="3" fill="none" stroke-linecap="round"/>
                    
                    <!-- Data points -->
                    <circle cx="0" cy="150" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="100" cy="120" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="200" cy="100" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="300" cy="80" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="400" cy="90" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="500" cy="60" r="4" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                    <circle cx="600" cy="40" r="5" fill="#22d3ee" stroke="#181c23" stroke-width="2"/>
                </svg>
            </div>

            <!-- Day labels -->
            <div class="mt-4 grid grid-cols-7 gap-2 text-center">
                <div>
                    <p class="text-xs font-semibold text-white">MON</p>
                    <p class="text-xs text-slate-400">1.2k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">TUE</p>
                    <p class="text-xs text-slate-400">2.4k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">WED</p>
                    <p class="text-xs text-slate-400">1.8k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">THU</p>
                    <p class="text-xs text-slate-400">3.1k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">FRI</p>
                    <p class="text-xs text-slate-400">2.2k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">SAT</p>
                    <p class="text-xs text-slate-400">2.8k</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-white">SUN</p>
                    <p class="text-xs text-slate-400">2.5k</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Recent Activity</h3>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-1 text-xs font-semibold text-cyan-400 transition hover:text-cyan-300">
                    Full Log
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="space-y-4">
                <!-- Activity Item 1 -->
                <div class="rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/20 hover:bg-white/10">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-white">Order Received</p>
                                <span class="rounded-full bg-cyan-500/10 px-2 py-0.5 text-[10px] font-bold text-cyan-400 border border-cyan-500/20">NEW</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-400">#ORD-8921 by San Corp.</p>
                            <p class="mt-1 text-[11px] text-slate-500">2m ago</p>
                        </div>
                    </div>
                </div>

                <!-- Activity Item 2 -->
                <div class="rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/20 hover:bg-white/10">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-violet-500/10 text-violet-400 border border-violet-500/20">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white">Partner Registry</p>
                            <p class="mt-1 text-xs text-slate-400">Electric Logistics joined.</p>
                            <p class="mt-1 text-[11px] text-slate-500">12m ago</p>
                        </div>
                    </div>
                </div>

                <!-- Activity Item 3 -->
                <div class="rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/20 hover:bg-white/10">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-rose-500/10 text-rose-400 border border-rose-500/20">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white">System Alert</p>
                            <p class="mt-1 text-xs text-slate-400">Anomalous login attempt.</p>
                            <p class="mt-1 text-[11px] text-slate-500">45m ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid gap-6 xl:grid-cols-2">
        <!-- Active Pipeline -->
        <div class="rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Active Pipeline</h3>
                <button class="text-xs text-slate-400 hover:text-white">
                    <i class="fas fa-ellipsis-h"></i>
                </button>
            </div>

            <div class="space-y-4">
                @forelse($recentOrders->take(2) ?? [] as $order)
                <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-white">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-slate-400">{{ $order->user?->name ?? 'Guest' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-white">${{ number_format($order->total_price ?? 0, 2) }}</p>
                            <span class="inline-block mt-1 rounded-full px-2 py-0.5 text-[10px] font-semibold border border-white/10
                                @if($order->status === 'completed') bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                @elseif($order->status === 'pending') bg-amber-500/10 text-amber-400 border-amber-500/20
                                @else bg-white/5 text-slate-300 border-white/10 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-white/5">
                        <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-teal-500" style="width: {{ $order->status === 'completed' ? '100' : '65' }}%"></div>
                    </div>
                </div>
                @empty
                <div class="rounded-xl border border-dashed border-white/10 bg-white/5 p-6 text-center">
                    <p class="text-xs text-slate-400">No active orders in pipeline</p>
                </div>
                @endforelse

                <a href="{{ route('orders.index') }}" class="flex items-center justify-center gap-2 rounded-xl border border-dashed border-white/10 py-3 text-xs font-semibold text-slate-400 transition hover:border-cyan-400/30 hover:text-cyan-400">
                    Manage All Orders
                </a>
            </div>
        </div>

        <!-- Core Modules -->
        <div class="rounded-2xl border border-white/10 bg-[#181c23] p-6 shadow-lg">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-white">Core Modules</h3>
                <p class="mt-1 text-sm text-slate-400">Advanced system orchestration and deep link access</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('users.index') }}" class="group flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-cyan-400/30 hover:bg-cyan-500/10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Identity Access</p>
                            <p class="text-[10px] text-slate-400">ROLES & AUTH</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-xs text-slate-400 transition group-hover:translate-x-1 group-hover:text-cyan-400"></i>
                </a>

                <a href="{{ route('products.index') }}" class="group flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-emerald-400/30 hover:bg-emerald-500/10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Cloud Backup</p>
                            <p class="text-[10px] text-slate-400">AUTO-SYNC ACTIVE</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-xs text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-400"></i>
                </a>

                <a href="{{ route('orders.index') }}" class="group flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-amber-400/30 hover:bg-amber-500/10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Sales Intelligence</p>
                            <p class="text-[10px] text-slate-400">DEEP ANALYTICS</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-xs text-slate-400 transition group-hover:translate-x-1 group-hover:text-amber-400"></i>
                </a>

                <a href="{{ route('dashboard') }}" class="group flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4 transition hover:border-violet-400/30 hover:bg-violet-500/10">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-500/10 text-violet-400 border border-violet-500/20">
                            <i class="fas fa-terminal"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Pro Terminal</p>
                            <p class="text-[10px] text-slate-400">CLI INTERFACE</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-xs text-slate-400 transition group-hover:translate-x-1 group-hover:text-violet-400"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection