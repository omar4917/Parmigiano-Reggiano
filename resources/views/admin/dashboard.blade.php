@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('content')
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#888; margin-bottom:8px;">
                    Total Orders</div>
                <div class="stat-number">{{ $totalOrders }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#888; margin-bottom:8px;">
                    Pending Orders</div>
                <div class="stat-number" style="color:#e67e22;">{{ $pendingOrders }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#888; margin-bottom:8px;">
                    Total Revenue</div>
                <div class="stat-number">${{ number_format($totalRevenue, 0) }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#888; margin-bottom:8px;">
                    Menu Items</div>
                <div class="stat-number">{{ $totalItems }}</div>
            </div>
        </div>
    </div>

    <div class="admin-table">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h5 style="font-family:'Playfair Display',serif; margin:0;">Recent Orders</h5>
            <a href="{{ route('admin.orders') }}" class="btn-olive">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td><strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td><span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span></td>
                            <td>{{ $order->created_at->diffForHumans() }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn-olive"
                                    style="padding:5px 12px; font-size:12px;">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection