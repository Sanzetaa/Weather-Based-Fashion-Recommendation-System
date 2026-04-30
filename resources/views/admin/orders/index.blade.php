@extends('layouts.admin')

@section('admin_content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Manage Orders</h1>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #EEE;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Order #</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Customer</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Total</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Status</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 1rem; font-weight: 700; color: var(--primary);">{{ $order->order_number }}</td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="{{ $order->user->profile_image_url }}" alt="{{ $order->user->name }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid #F1F5F9;">
                                <span style="font-weight: 600; color: #1E293B;">{{ $order->user->name }}</span>
                            </div>
                        </td>
                        <td style="padding: 1rem; font-weight: 600; color: #1E293B;">NPR {{ number_format($order->total, 2) }}</td>
                        <td style="padding: 1rem;">
                            <span style="
                                padding: 0.3rem 0.8rem; 
                                border-radius: 2rem; 
                                font-size: 0.75rem; 
                                font-weight: 700; 
                                text-transform: uppercase;
                                background: {{ in_array($order->status, ['initiated', 'pending']) ? '#FEF3C7' : ($order->status == 'cancelled' || $order->status == 'failed' ? '#FEE2E2' : '#D1FAE5') }};
                                color: {{ in_array($order->status, ['initiated', 'pending']) ? '#92400E' : ($order->status == 'cancelled' || $order->status == 'failed' ? '#991B1B' : '#065F46') }};
                            ">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td style="padding: 1rem; font-size: 0.9rem; color: #64748B;">{{ $order->created_at->format('M d, Y') }}</td>
                        <td style="padding: 1rem;">
                            <a href="{{ route('admin.orders.show', $order) }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">View Details</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: #94A3B8;">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
