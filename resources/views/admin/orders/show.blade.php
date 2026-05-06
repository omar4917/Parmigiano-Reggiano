@extends('layouts.admin')
@section('page-title', 'Order #' . str_pad($order->id, 5, '0', STR_PAD_LEFT))
@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="admin-table mb-4">
                <h6 style="font-family:'Playfair Display',serif; margin-bottom:15px;">Order Items</h6>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->item_name ?? ($item->menuItem->name ?? 'Item') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                <td>${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="border-top:2px solid var(--pp-olive, #2d4a22); padding-top:12px; text-align:right;">
                    <div>Subtotal: ${{ number_format($order->subtotal ?? 0, 2) }}</div>
                    <div>Delivery: ${{ number_format($order->delivery_fee ?? 0, 2) }}</div>
                    <div>Tax: ${{ number_format($order->tax ?? 0, 2) }}</div>
                    @if($order->discount > 0)
                    <div style="color:green;">Discount: -${{ number_format($order->discount, 2) }}</div>@endif
                    <div style="font-size:20px; font-weight:700; margin-top:8px;">Total:
                        ${{ number_format($order->total, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-table mb-4">
                <h6 style="font-family:'Playfair Display',serif; margin-bottom:15px;">Customer Details</h6>
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $order->order_type ?? '—')) }}</p>
                <p><strong>Payment:</strong> {{ ucfirst($order->payment_method ?? '—') }}</p>
                @if($order->delivery_address)
                <p><strong>Address:</strong> {{ $order->delivery_address }}</p>@endif
                @if($order->notes)
                <p><strong>Notes:</strong> {{ $order->notes }}</p>@endif
            </div>
            <div class="admin-table">
                <h6 style="font-family:'Playfair Display',serif; margin-bottom:15px;">Update Status</h6>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-olive w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection