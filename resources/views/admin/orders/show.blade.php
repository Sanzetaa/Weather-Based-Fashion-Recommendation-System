@extends('layouts.admin')

@section('admin_content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Order #{{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 0.875rem;">← Back to All Orders</a>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Order Items -->
        <div class="card">
            <h3 style="font-size: 1.1rem; font-weight: 800; color: #1E293B; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #F1F5F9;">Ordered Items</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($order->items as $item)
                    <div style="display: flex; align-items: center; gap: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #F8FAFC;">
                        <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/64' }}" alt="" style="width: 64px; height: 64px; border-radius: 0.5rem; object-fit: cover;">
                        <div style="flex: 1;">
                            <h4 style="font-size: 0.95rem; font-weight: 700; color: #1E293B;">{{ $item->product->name }}</h4>
                            <p style="font-size: 0.875rem; color: #64748B;">{{ $item->quantity }} x NPR {{ number_format($item->price, 2) }}</p>
                        </div>
                        <div style="font-weight: 700; color: #1E293B;">NPR {{ number_format($item->subtotal, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <!-- Pricing Breakdown -->
            <div style="margin-top: 2rem; padding: 1.5rem; background: #F8FAFC; border-radius: 0.75rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="display: flex; justify-content: space-between; color: #64748B; font-size: 0.95rem;">
                    <span>Subtotal</span>
                    <span>NPR {{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: #64748B; font-size: 0.95rem;">
                    <span>Shipping ({{ ucwords(str_replace('_', ' ', $order->location_type)) }})</span>
                    <span>+ NPR {{ number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 800; color: #1E293B; font-size: 1.25rem; margin-top: 0.5rem; padding-top: 0.5rem; border-top: 2px dashed #E2E8F0;">
                    <span>Total Amount</span>
                    <span style="color: var(--primary);">NPR {{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Order Info & Customer -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Status Manager -->
            <div class="card" style="border-top: 4px solid var(--primary);">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #1E293B; margin-bottom: 1.5rem;">Order Status</h3>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <select name="status" style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #E2E8F0; margin-bottom: 1rem; font-weight: 600; outline: none; background: white;">
                        <option value="initiated" {{ $order->status == 'initiated' ? 'selected' : '' }}>Initiated</option>
                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">Update Status</button>
                </form>
            </div>

            <!-- Shipping Info -->
            <div class="card">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #1E293B; margin-bottom: 1rem;">Shipping Information</h3>
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <img src="{{ $order->user->profile_image_url }}" alt="" style="width: 40px; height: 40px; border-radius: 50%; border: 2px solid #F1F5F9;">
                    <div>
                        <p style="font-weight: 700; color: #1E293B; font-size: 0.95rem; margin-bottom: 0.1rem;">{{ $order->user->name }}</p>
                        <p style="color: #64748B; font-size: 0.85rem;">{{ $order->user->email }}</p>
                    </div>
                </div>

                <div style="color: #475569; font-size: 0.95rem; line-height: 1.6;">
                    <p style="margin-bottom: 0.5rem;"><strong>Address:</strong><br>{{ $order->shipping_address }}</p>
                    <p style="margin-bottom: 0.5rem;"><strong>City:</strong> {{ $order->city }}</p>
                    <p style="margin-bottom: 0.5rem;"><strong>Zip:</strong> {{ $order->zip_code }}</p>
                    <p style="margin-bottom: 1.5rem;"><strong>Country:</strong> {{ $order->country }}</p>
                    
                    <div style="padding: 0.75rem; background: #F3F4FB; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <p style="color: var(--primary); font-weight: 700; font-size: 0.85rem;">LOCATION TYPE</p>
                        <p style="font-weight: 800; color: #1E293B; font-size: 1rem;">{{ ucwords(str_replace('_', ' ', $order->location_type)) }}</p>
                    </div>

                    <p style="font-size: 0.875rem;"><strong>Payment Method:</strong> <span style="text-transform: uppercase; font-weight: 700;">{{ $order->payment_method }}</span></p>
                </div>
            </div>
        </div>
    </div>
@endsection
