@extends('layouts.app')
@section('title', 'Order #' . $order->order_number . ' | Weather Fashion')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 class="section-title">Order Details <span style="font-weight: 400; font-size: 1.25rem;">#{{ $order->order_number }}</span></h2>
            <a href="{{ route('orders.index') }}" class="btn btn-primary" style="background-color: #64748B; border: none; font-size:0.9rem;">&larr; Back to My Orders</a>
        </div>

        <div style="background: white; border-radius: 1rem; border: 1px solid #EEE; padding: 2rem;">
            <div style="display: flex; justify-content: space-between; gap: 2rem; margin-bottom: 2.5rem; border-bottom: 1px solid #F1F5F9; padding-bottom: 1.5rem;">
                <div style="flex: 1;">
                    <p style="font-weight: 700; color: #475569; margin-bottom: 0.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.025em;">Shipping Address</p>
                    <p style="color: #64748B; font-size: 1.1rem; line-height: 1.5;">
                        {{ $order->shipping_address }}<br>
                        {{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}<br>
                        {{ $order->country }}
                    </p>
                </div>
                <div style="text-align: right;">
                    <p style="font-weight: 700; color: #475569; margin-bottom: 0.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.025em;">Order Info</p>
                    <p style="color: #64748B; font-size: 1.1rem; line-height: 1.5;">
                        Date: {{ $order->created_at->format('M d, Y') }}<br>
                        Status: <span style="font-weight: 700; color: var(--primary);">{{ strtoupper($order->status) }}</span><br>
                        Payment: {{ strtoupper($order->payment_method) }}
                    </p>
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <p style="font-weight: 700; color: #475569; margin-bottom: 1.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.025em;">Items Purchased</p>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                            <th style="padding: 1rem; text-align: left; font-weight: 700; color: #475569;">Item</th>
                            <th style="padding: 1rem; text-align: center; font-weight: 700; color: #475569;">Quantity</th>
                            <th style="padding: 1rem; text-align: right; font-weight: 700; color: #475569;">Price</th>
                            <th style="padding: 1rem; text-align: right; font-weight: 700; color: #475569;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr style="border-bottom: 1px solid #F1F5F9;">
                            <td style="padding: 1rem;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="" style="width: 50px; height: 50px; border-radius: 0.5rem; object-fit: cover;">
                                    @endif
                                    <div>
                                        <span style="font-weight: 600; display: block;">{{ $item->product ? $item->product->name : 'Unknown Product' }}</span>
                                        @if($item->size)
                                            <span style="font-size: 0.8rem; color: #64748B;">Size: {{ $item->size }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 1rem; text-align: center; font-weight: 600;">{{ $item->quantity }}</td>
                            <td style="padding: 1rem; text-align: right;">NPR {{ number_format($item->price, 2) }}</td>
                            <td style="padding: 1rem; text-align: right; font-weight: 700;">NPR {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <div style="width: 300px; background: #F8FAFC; padding: 1.5rem; border-radius: 1rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: #64748B;">
                        <span>Subtotal</span>
                        <span>NPR {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->tax > 0)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: #64748B;">
                        <span>Tax</span>
                        <span>NPR {{ number_format($order->tax, 2) }}</span>
                    </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; border-top: 2px solid white; padding-top: 0.5rem; margin-top: 0.5rem; font-weight: 800; font-size: 1.25rem; color: var(--primary);">
                        <span>Total Amount</span>
                        <span>NPR {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
            
            @if($order->notes)
            <div style="margin-top: 2rem; padding: 1.5rem; background: #FFF9EB; border: 1px solid #FEF3C7; border-radius: 1rem;">
                <p style="font-weight: 700; color: #B45309; font-size: 0.8rem; text-transform: uppercase;">Order Notes</p>
                <p style="color: #64748B; font-size: 0.95rem; margin-top: 0.25rem;">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
