@extends('layouts.admin')
@section('title', 'Admin Dashboard | Weather Fashion')

@section('admin_content')
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #1E293B;">Dashboard Overview</h1>
        <p style="color: #64748B;">Welcome back, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Stats Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card" style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="background: rgba(79, 70, 229, 0.1); color: #4F46E5; width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p style="color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Total Users</p>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">{{ number_format($stats['users']) }}</h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="background: rgba(16, 185, 129, 0.1); color: #10B981; width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-box"></i>
            </div>
            <div>
                <p style="color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Products</p>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">{{ number_format($stats['products']) }}</h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="background: rgba(249, 115, 22, 0.1); color: #F97316; width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div>
                <p style="color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Orders</p>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">{{ number_format($stats['orders']) }}</h3>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6; width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                <i class="fas fa-star"></i>
            </div>
            <div>
                <p style="color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Reviews</p>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">{{ number_format($stats['reviews']) }}</h3>
            </div>
        </div>


    </div>

    <!-- Recent Orders Table -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-size: 1.25rem; font-weight: 800; color: #1E293B;">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" style="color: #4F46E5; text-decoration: none; font-weight: 600; font-size: 0.875rem;">View All</a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #F1F5F9;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Order #</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Customer</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Status</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Total</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr style="border-bottom: 1px solid #F1F5F9;">
                            <td style="padding: 1rem; font-weight: 700; color: #4F46E5;">{{ $order->order_number }}</td>
                            <td style="padding: 1rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <img src="{{ $order->user->profile_image_url }}" alt="" style="width: 32px; height: 32px; border-radius: 50%; border: 1.5px solid #F1F5F9;">
                                    <span style="font-weight: 600; color: #1E293B;">{{ $order->user->name }}</span>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="
                                    padding: 0.25rem 0.75rem; 
                                    border-radius: 2rem; 
                                    font-size: 0.75rem; 
                                    font-weight: 700; 
                                    text-transform: uppercase;
                                    background: {{ $order->status == 'pending' ? '#FEF3C7' : ($order->status == 'cancelled' ? '#FEE2E2' : '#D1FAE5') }};
                                    color: {{ $order->status == 'pending' ? '#92400E' : ($order->status == 'cancelled' ? '#991B1B' : '#065F46') }};
                                ">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td style="padding: 1rem; font-weight: 700; color: #1E293B;">NPR {{ number_format($order->total, 2) }}</td>
                            <td style="padding: 1rem; font-size: 0.875rem; color: #64748B;">{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
