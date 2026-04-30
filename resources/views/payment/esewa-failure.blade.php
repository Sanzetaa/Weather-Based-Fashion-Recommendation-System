@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 5rem auto; text-align: center; background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <div style="font-size: 4rem; color: #EF4444; margin-bottom: 1rem;">&#10008;</div>
    <h1 style="font-weight: 800; margin-bottom: 1rem; font-size: 2rem;">Payment Failed!</h1>
    <p style="color: #64748B; margin-bottom: 2rem; font-size: 1.1rem;">Unfortunately, your payment via eSewa was not successful. Your order status remains Pending.</p>
    
    <a href="{{ route('orders.index') }}" class="btn btn-primary" style="padding: 1rem 2rem; text-decoration: none; background: #64748B; border: none;">Back to My Orders</a>
</div>
@endsection
