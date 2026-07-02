@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="space-y-8">

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="form-label">Full Name</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                required
                class="tech-input"
                placeholder="John Doe"
            >
            @error('name')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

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
                placeholder="Create a password"
            >
            @error('password')
                <p class="form-error flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                required
                class="tech-input"
                placeholder="Confirm your password"
            >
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