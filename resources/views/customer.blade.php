@extends('layouts.app')

@section('page_title', 'Customers')

@section('content')
<div class="fade-in space-y-6">
    <!-- Stats Cards -->
    <div class="grid gap-6 md:grid-cols-3">
        <div class="stat-card stat-card--indigo">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">Total Customers</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['total_customers']) }}</p>
                <p class="mt-2 text-sm text-white/75">Registered customers</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <div class="stat-card stat-card--emerald">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">New This Month</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['new_customers']) }}</p>
                <p class="mt-2 text-sm text-white/75">Recently joined</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>

        <div class="stat-card stat-card--violet">
            <div class="relative z-10">
                <p class="text-sm font-medium text-white/80">Total Orders</p>
                <p class="mt-6 text-4xl font-black tracking-tight">{{ number_format($stats['total_orders']) }}</p>
                <p class="mt-2 text-sm text-white/75">All orders</p>
            </div>
            <div class="relative z-10 mt-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 text-xl">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="tech-table">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">MANAGEMENT</p>
                <h3 class="mt-1 text-2xl font-bold text-white">Customer Management</h3>
                <p class="mt-1 text-sm text-slate-400">Search through customer accounts</p>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Customer</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Orders</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-white">Joined</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse($customers as $customer)
                    <tr class="transition hover:bg-white/5">
                        <td class="px-6 py-4 text-sm font-medium text-white">#{{ $customer->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-violet-600 text-sm font-bold text-white">
                                    {{ strtoupper(mb_substr($customer->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-white">{{ $customer->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $customer->email }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $customer->orders_count }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $customer->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.show', $customer) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                                <a href="{{ route('users.edit', $customer) }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500/10 px-3 py-1.5 text-xs font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12">
                            <div class="tech-empty-state p-12 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white/5 text-slate-400 border border-white/10">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                                <p class="font-semibold text-white">No customers found</p>
                                <p class="mt-1 text-sm text-slate-400">Customers will appear here once registered</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection