@extends('layouts.app')

@section('title', 'Sign In - Task Manager')

@section('content')
<div class="card" style="max-width: 440px; margin: 20px auto;">
    <h1 style="font-size: 22px; margin: 0 0 8px 0; color: #111827;">Welcome Back</h1>
    <p style="color: #6b7280; font-size: 14px; margin: 0 0 24px 0;">Please enter your details to sign in.</p>

    <form action="{{ route('login.store') }}" method="POST">
        {{-- CSRF Token for security --}}
        @csrf

        {{-- Email Input --}}
        <div class="form-group">
            <label for="email">Email address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
            >
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password Input --}}
        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
            >
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">Sign In</button>
    </form>

    {{-- Link to Register for new users --}}
    <p class="footer-link">
        Don't have an account?
        <a href="{{ route('register') }}">Create an account</a>
    </p>
</div>
@endsection
