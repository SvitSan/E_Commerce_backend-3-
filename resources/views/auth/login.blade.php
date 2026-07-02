@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="space-y-8">
    <div class="mb-2 hidden lg:block">
        <h2 class="text-2xl font-bold text-white">Welcome back</h2>
        <p class="mt-1 text-sm text-slate-400">Sign in to continue to your admin dashboard.</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email Address</label>
            <div class="relative">
                <i class="fas fa-envelope pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="tech-input pl-11"
                    placeholder="admin@techstore.com"
                >
            </div>
            @error('email')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <div class="relative">
                <i class="fas fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    class="tech-input pl-11"
                    placeholder="Enter your password"
                >
            </div>
            @error('password')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex cursor-pointer items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-white/10 bg-white/5 text-cyan-500 transition focus:ring-2 focus:ring-cyan-400/20">
                <span class="text-sm text-slate-300">Remember me</span>
            </label>
            <a href="#" class="text-sm font-medium text-cyan-400 transition hover:text-cyan-300">Forgot Password?</a>
        </div>

        <button
            type="submit"
            class="btn-primary w-full"
        >
            <i class="fas fa-sign-in-alt"></i>
            Sign In
        </button>
    </form>
</div>
@endsection

@section('footer_text')
    Don't have an account?
    <a href="{{ route('register') }}" class="font-semibold text-cyan-400 transition hover:text-cyan-300">Create Account</a>
@endsection
