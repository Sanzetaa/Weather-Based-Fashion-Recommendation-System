@extends('layouts.app')
@section('title', 'My Orders | Weather Fashion')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="section-title">My Orders</h2>
        
        @if($orders->isEmpty())
            <div style="background: white; padding: 3rem; border-radius: 1rem; text-align: center; border: 1px solid #EEE;">
                <p style="color: #666; font-size: 1.1rem; margin-bottom: 2rem;">You haven't placed any orders yet.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Start Shopping</a>
            </div>
        @else
            <div style="background: white; border-radius: 1rem; border: 1px solid #EEE; overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #F8FAFC; border-bottom: 1px solid #EEE;">
                            <th style="padding: 1rem; text-align: left; font-weight: 700;">Order ID</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 700;">Date</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 700;">Items</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 700;">Total</th>
                            <th style="padding: 1rem; text-align: left; font-weight: 700;">Status</th>
                            <th style="padding: 1rem; text-align: right; font-weight: 700;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="padding: 1rem; font-weight: 600; color: var(--primary);">#{{ $order->order_number }}</td>
                                <td style="padding: 1rem; color: #64748B;">{{ $order->created_at->format('M d, Y') }}</td>
                                <td style="padding: 1rem;">
                                    @php
                                        $items = $order->items->take(2);
                                        $remaining = $order->items->count() - 2;
                                    @endphp
                                    @foreach($items as $item)
                                        <span style="font-size: 0.85rem; display: block;">{{ $item->product ? $item->product->name : 'Unknown Product' }} (x{{ $item->quantity }})</span>
                                    @endforeach
                                    @if($remaining > 0)
                                        <span style="font-size: 0.8rem; color: #94A3B8;">+{{ $remaining }} more...</span>
                                    @endif
                                </td>
                                <td style="padding: 1rem; font-weight: 700;">NPR {{ number_format($order->total, 2) }}</td>
                                <td style="padding: 1rem;">
                                    @php
                                        $statusColors = [
                                            'initiated'  => '#64748B',
                                            'pending'    => '#64748B',
                                            'paid'       => '#10B981',
                                            'failed'     => '#EF4444',
                                            'processing' => '#3B82F6',
                                            'shipped'    => '#F59E0B',
                                            'delivered'  => '#10B981',
                                            'cancelled'  => '#EF4444'
                                        ];
                                        $color = $statusColors[strtolower($order->status)] ?? '#64748B';
                                    @endphp
                                    <span style="background: {{ $color }}; color: white; padding: 0.25rem 0.6rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td style="padding: 1rem; text-align: right;">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary" style="font-size: 0.8rem; padding: 0.4rem 0.8rem;">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
