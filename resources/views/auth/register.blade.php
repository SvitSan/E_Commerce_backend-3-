@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="space-y-8">
    <div class="mb-2 hidden lg:block">
        <h2 class="text-2xl font-bold text-white">Create your account</h2>
        <p class="mt-1 text-sm text-slate-400">Join TechStore and start managing your store.</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="form-label">Full Name</label>
            <div class="relative">
                <i class="fas fa-user pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    class="tech-input pl-11"
                    placeholder="John Doe"
                >
            </div>
            @error('name')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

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
                    placeholder="Create a password"
                >
            </div>
            @error('password')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="relative">
                <i class="fas fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    class="tech-input pl-11"
                    placeholder="Confirm your password"
                >
            </div>
        </div>

        <button
            type="submit"
            class="btn-primary w-full"
        >
            <i class="fas fa-user-plus"></i>
            Create Account
        </button>
    </form>
</div>
@endsection

@section('footer_text')
    Already have an account?
    <a href="{{ route('login') }}" class="font-semibold text-cyan-400 transition hover:text-cyan-300">Sign In</a>
@endsection
