@extends('layouts.app')

@section('title', 'Create Account - Task Manager')

@section('content')
<div class="card" style="max-width: 440px; margin: 20px auto;">
    <h1 style="font-size: 22px; margin: 0 0 8px 0; color: #111827;">Create Account</h1>
    <p style="color: #6b7280; font-size: 14px; margin: 0 0 24px 0;">Join Task Manager to start organizing your work.</p>

    <form action="{{ route('register.store') }}" method="POST">
        {{-- CSRF Token for security --}}
        @csrf

        {{-- Full Name --}}
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe">
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email Address --}}
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters">
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password (must match 'password' field thanks to 'confirmed' validation rule) --}}
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat your password">
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 8px;">Register</button>
    </form>

    {{-- Link to Login for existing users --}}
    <p class="footer-link">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </p>
</div>
@endsection
