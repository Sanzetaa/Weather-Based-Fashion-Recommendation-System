@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 5rem auto; text-align: center; background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <div style="font-size: 4rem; color: #10B981; margin-bottom: 1rem;">&#10004;</div>
    <h1 style="font-weight: 800; margin-bottom: 1rem; font-size: 2rem;">Payment Successful!</h1>
    <p style="color: #64748B; margin-bottom: 2rem; font-size: 1.1rem;">Thank you! Your payment for Order #{{ $order->order_number }} has been received via eSewa.</p>
    @if(isset($refId))
        <p style="background: #F3F4F6; padding: 0.5rem; border-radius: 0.5rem; display: inline-block; font-size: 0.9rem; color: #4B5563;">eSewa Ref ID: {{ $refId }}</p>
    @endif
    <div style="margin-top: 1rem;"></div>
    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary" style="padding: 1rem 2rem; text-decoration: none;">View Order Details</a>
</div>
@endsection
