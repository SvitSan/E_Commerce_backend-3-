@extends('layouts.app')

@section('page_title', 'User Details')

@section('content')
<div class="fade-in space-y-6">
    <!-- Header -->
    <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">USERS</p>
                <h1 class="mt-1 text-3xl font-bold text-white">User Profile</h1>
                <p class="mt-1 text-sm text-slate-400">{{ $user->email }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-cyan-500 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:shadow-xl hover:shadow-cyan-500/30">
                    <i class="fas fa-edit"></i>
                    Edit User
                </a>
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/30 hover:bg-cyan-500/10 hover:text-cyan-300">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Profile Card -->
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="text-center">
                @if($user->profile_image)
                    @php
                        $profileImagePath = filter_var($user->profile_image, FILTER_VALIDATE_URL) 
                            ? $user->profile_image 
                            : asset('storage/' . $user->profile_image);
                    @endphp
                    <img src="{{ $profileImagePath }}" 
                         alt="{{ $user->name }}"
                         class="mx-auto mb-4 h-24 w-24 rounded-3xl object-cover shadow-lg border border-white/10"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                @endif
                <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-3xl bg-gradient-to-br from-cyan-500 to-violet-600 text-3xl font-bold text-white shadow-lg" style="display: {{ $user->profile_image ? 'none' : 'flex' }};">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                <p class="mt-1 text-sm text-slate-400">{{ $user->email }}</p>
                
                <div class="mt-4">
                    <span class="badge {{ $user->role === 'admin' ? 'badge--warning' : 'badge--info' }}">
                        <i class="fas {{ $user->role === 'admin' ? 'fa-user-shield' : 'fa-user' }} mr-2"></i>
                        {{ ucfirst($user->role ?? 'customer') }}
                    </span>
                </div>
            </div>

            <div class="mt-6 space-y-3 border-t border-white/10 pt-6">
                <div class="flex items-center justify-between rounded-2xl bg-white/5 p-3 border border-white/5">
                    <span class="text-sm text-slate-300">Joined</span>
                    <span class="font-semibold text-white">{{ $user->created_at?->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-white/5 p-3 border border-white/5">
                    <span class="text-sm text-slate-300">Last Updated</span>
                    <span class="font-semibold text-white">{{ $user->updated_at?->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Activity Stats -->
        <div class="lg:col-span-2">
            <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
                <div class="mb-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">ACTIVITY</p>
                    <h3 class="mt-1 text-2xl font-bold text-white">Account Activity</h3>
                </div>
                
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center transition hover:border-cyan-500/25 hover:shadow-md">
                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-violet-600 text-2xl text-white">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <p class="text-3xl font-black text-white">{{ number_format($user->orders_count ?? 0) }}</p>
                        <p class="mt-1 text-sm text-slate-400">Total Orders</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center transition hover:border-emerald-500/25 hover:shadow-md">
                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-2xl text-white">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <p class="text-3xl font-black text-white">{{ number_format($user->cart_items_count ?? 0) }}</p>
                        <p class="mt-1 text-sm text-slate-400">Cart Items</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center transition hover:border-violet-500/25 hover:shadow-md">
                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 text-2xl text-white">
                            <i class="fas fa-heart"></i>
                        </div>
                        <p class="text-3xl font-black text-white">{{ number_format($user->wishlists_count ?? 0) }}</p>
                        <p class="mt-1 text-sm text-slate-400">Wishlist Items</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center transition hover:border-amber-500/25 hover:shadow-md">
                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-2xl text-white">
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-3xl font-black text-white">{{ number_format($user->reviews_count ?? 0) }}</p>
                        <p class="mt-1 text-sm text-slate-400">Reviews Written</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection