@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="space-y-8">

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email Address</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                required
                class="tech-input"
                placeholder="admin@techstore.com"
            >
            @error('email')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                required
                class="tech-input"
                placeholder="Enter your password"
            >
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