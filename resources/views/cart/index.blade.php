@extends('layouts.app')
@section('title', 'Your Cart | Weather Fashion')

@section('content')
<div style="max-width: 900px; margin: 3rem auto;">
    <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 2rem;">Your Shopping Bag</h1>

    @if($items->isEmpty())
        <div style="background: white; padding: 4rem; border-radius: 1rem; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <p style="font-size: 1.2rem; color: #6B7280; margin-bottom: 2rem;">Your cart is empty.</p>
            <a href="/" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
            <!-- Items List -->
            <div style="background: white; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                @foreach($items as $item)
                    <div style="display: flex; gap: 1.5rem; padding: 1.5rem; border-bottom: 1px solid #F3F4F6;">
                        <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product->name }}" style="width: 100px; height: 100px; border-radius: 0.5rem; object-fit: cover;">
                        <div style="flex: 1;">
                            <h3 style="font-size: 1.1rem; font-weight: 700;">{{ $item->product->name }}</h3>
                            <p style="font-size: 0.9rem; color: #6B7280; margin-top: 0.2rem;">Size: <span style="font-weight: 600; color: #374151;">{{ $item->size }}</span></p>
                            
                            <form action="{{ route('cart.update', $item) }}" method="POST" style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 50px; padding: 0.3rem; border: 1px solid #DDD; border-radius: 0.3rem;">
                                <button type="submit" style="background: none; border: none; color: var(--primary); font-size: 0.8rem; cursor: pointer; text-decoration: underline; font-weight: 600;">Update</button>
                            </form>

                            <p style="font-weight: 700; margin-top: 0.5rem; color: var(--primary);">NPR {{ number_format($item->product->price * $item->quantity, 2) }}</p>
                        </div>
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #EF4444; font-size: 0.8rem; cursor: pointer; text-decoration: underline;">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 1.5rem; font-weight: 800; border-bottom: 2px solid #EEE; padding-bottom: 0.5rem; color: #1E293B;">Summary</h3>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: #475569;">
                    <span>Subtotal</span>
                    <span style="font-weight: 600; color: #1E293B;">NPR {{ number_format($total, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; color: #475569;">
                    <span>Estimated Shipping</span>
                    <span style="color: #94A3B8; font-size: 0.9rem;">Calculated at checkout</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; border-top: 1px solid #F1F5F9; padding-top: 1rem; color: #1E293B;">
                    <span>Order Total</span>
                    <span style="color: var(--primary);">NPR {{ number_format($total, 2) }}</span>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-primary" style="width: 100%; text-align: center; padding: 1.1rem; font-weight: 700; display: block; text-decoration: none;">Proceed to Checkout</a>
            </div>
        </div>
    @endif
</div>
@endsection
