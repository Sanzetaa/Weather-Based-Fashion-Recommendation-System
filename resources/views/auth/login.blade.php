@extends('layouts.app')
@section('title', 'Login | Weather Fashion')

@section('content')
<div style="max-width: 400px; margin: 4rem auto; background: white; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
    <h2 style="text-align: center; margin-bottom: 2rem; font-weight: 800;">Welcome Back</h2>
    
    @if(session('error'))
        <div style="padding: 1rem; background: #FEF2F2; color: #DC2626; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div style="padding: 1rem; background: #ECFDF5; color: #059669; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(request()->get('info'))
        <div style="padding: 1rem; background: #EFF6FF; color: #2563EB; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.9rem;">
            {{ request()->get('info') }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
            @error('email')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #4B5563;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">Sign In</button>
    </form>

    <p style="text-align: center; margin-top: 2rem; color: #6B7280; font-size: 0.9rem;">
        Don't have an account? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign Up</a>
    </p>
</div>
@endsection
