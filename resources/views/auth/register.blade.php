@extends('layouts.app')
@section('title', 'Sign Up | Weather Fashion')

@section('content')
<div style="max-width: 400px; margin: 4rem auto; background: white; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
    <h2 style="text-align: center; margin-bottom: 2rem; font-weight: 800;">Create Account</h2>
    
    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
            @error('name')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
            @error('email')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
            @error('password')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Confirm Password</label>
            <input type="password" name="password_confirmation" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">Sign Up</button>
    </form>

    <p style="text-align: center; margin-top: 2rem; color: #6B7280; font-size: 0.9rem;">
        Already have an account? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Login</a>
    </p>
</div>
@endsection
