@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="fade-in space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0891b2] via-[#7c3aed] to-[#db2777] p-8 shadow-2xl md:p-12">
        <div class="absolute inset-0 bg-[radial-gradient(at_top_right,rgba(34,211,238,0.25)_0%,transparent_60%)]"></div>
        <div class="relative z-10">
            <div class="inline-flex items-center rounded-full bg-white/20 px-5 py-2 mb-6 backdrop-blur-md border border-white/30">
                <span class="mr-3 h-3 w-3 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_12px_rgba(52,211,153,0.6)]"></span>
                <span class="text-sm font-semibold tracking-wider text-white/90">ADMIN PANEL ACTIVE</span>
            </div>
            
            <h1 class="mb-6 text-4xl leading-none tracking-tighter text-white md:text-5xl font-bold">
                Welcome to <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 via-white to-pink-300">TechStore</span>
            </h1>
            
            <p class="mb-8 max-w-2xl text-lg text-white/80 md:text-xl">
                Manage your e-commerce platform with powerful tools for products, orders, users, and more.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-[#0b1220] shadow-lg transition hover:shadow-xl hover:scale-105">
                    <i class="fas fa-box"></i>
                    Manage Products
                </a>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 rounded-2xl border-2 border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-md transition hover:bg-white/20 hover:scale-105">
                    <i class="fas fa-shopping-cart"></i>
                    View Orders
                </a>
            </div>
        </div>
        <div class="absolute -right-20 -bottom-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
    </div>

    <!-- Feature Cards -->
    <div class="grid gap-6 md:grid-cols-3">
        <div class="tech-card tech-card-hover p-6">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white text-2xl shadow-lg">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="mb-2 text-xl font-bold text-white">Users Management</h3>
            <p class="mb-4 text-sm text-slate-400 leading-relaxed">View, search, and manage all registered customers and administrators.</p>
            <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-cyan-400 transition hover:text-cyan-300">
                Manage Users 
                <i class="fas fa-arrow-right transition group-hover:translate-x-1"></i>
            </a>
        </div>

        <div class="tech-card tech-card-hover p-6">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white text-2xl shadow-lg">
                <i class="fas fa-user-group"></i>
            </div>
            <h3 class="mb-2 text-xl font-bold text-white">Customers</h3>
            <p class="mb-4 text-sm text-slate-400 leading-relaxed">Track customer activity, orders, and account details in one place.</p>
            <a href="{{ route('customers.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300">
                View Customers 
                <i class="fas fa-arrow-right transition group-hover:translate-x-1"></i>
            </a>
        </div>

        <div class="tech-card tech-card-hover p-6">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 text-white text-2xl shadow-lg">
                <i class="fas fa-tags"></i>
            </div>
            <h3 class="mb-2 text-xl font-bold text-white">Categories</h3>
            <p class="mb-4 text-sm text-slate-400 leading-relaxed">Organize products efficiently with category management tools.</p>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-400 transition hover:text-violet-300">
                Manage Categories 
                <i class="fas fa-arrow-right transition group-hover:translate-x-1"></i>
            </a>
        </div>
    </div>

    <!-- Quick Info -->
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white text-xl shadow-lg">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Ready to Build Your E-Commerce System</h3>
            </div>
            <p class="text-sm text-slate-400 leading-relaxed">
                This is your central admin dashboard for TechStore. Use the sidebar to navigate through all management sections. 
                Every feature demonstrates real-world Laravel development practices.
            </p>
        </div>

        <div class="tech-panel p-6 md:p-8 transition hover:shadow-xl">
            <h3 class="mb-4 text-lg font-bold text-white">Built With Modern Technologies</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="flex items-center gap-2 rounded-2xl bg-white/5 p-3 border border-white/5">
                    <i class="fas fa-check-circle text-emerald-400"></i>
                    <span class="text-sm font-medium text-slate-300">Eloquent ORM</span>
                </div>
                <div class="flex items-center gap-2 rounded-2xl bg-white/5 p-3 border border-white/5">
                    <i class="fas fa-check-circle text-emerald-400"></i>
                    <span class="text-sm font-medium text-slate-300">Blade Templates</span>
                </div>
                <div class="flex items-center gap-2 rounded-2xl bg-white/5 p-3 border border-white/5">
                    <i class="fas fa-check-circle text-emerald-400"></i>
                    <span class="text-sm font-medium text-slate-300">CRUD Operations</span>
                </div>
                <div class="flex items-center gap-2 rounded-2xl bg-white/5 p-3 border border-white/5">
                    <i class="fas fa-check-circle text-emerald-400"></i>
                    <span class="text-sm font-medium text-slate-300">Tailwind CSS</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection