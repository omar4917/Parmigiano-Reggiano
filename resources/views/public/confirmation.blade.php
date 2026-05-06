@extends('layouts.app')
@section('title', 'Order Confirmed — Parmesano Pasta')
@section('content')
    <section class="pp-section" style="background: var(--pp-cream); min-height: 60vh;">
        <div class="container text-center">
            <div data-aos="fade-up" style="max-width:600px; margin:0 auto; padding: 20px;">
                <div style="font-size:80px; margin-bottom:20px;">🍝</div>
                <div
                    style="width:80px; height:80px; background:var(--pp-olive); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 25px; font-size:36px; color:white;">
                    ✓</div>
                <h1
                    style="font-family:'Playfair Display',serif; color:var(--pp-olive); font-size:40px; margin-bottom:10px;">
                    Grazie Mille!</h1>
                <p style="font-size:18px; color:var(--pp-text-light); margin-bottom:30px;">Your order has been placed
                    successfully. Our chefs are now lovingly preparing your meal.</p>

                @if($order)
                    <div
                        style="background:white; border-radius:16px; border:1px solid var(--pp-border); padding:30px; text-align:left; margin-bottom:30px;">
                        <div
                            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid var(--pp-border);">
                            <div>
                                <div
                                    style="font-size:12px; text-transform:uppercase; letter-spacing:2px; color:var(--pp-text-light);">
                                    Order Number</div>
                                <div
                                    style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:var(--pp-olive);">
                                    #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                            </div>
                            <span
                                style="background:var(--pp-olive); color:white; padding:8px 18px; border-radius:20px; font-size:14px; font-weight:600;">{{ ucfirst($order->status) }}</span>
                        </div>
                        @if($order->orderItems)
                            @foreach($order->orderItems as $orderItem)
                                <div
                                    style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--pp-border);">
                                    <span>{{ $orderItem->item_name ?? ($orderItem->menuItem->name ?? 'Item') }} ×
                                        {{ $orderItem->quantity }}</span>
                                    <span
                                        style="font-weight:600;">${{ number_format($orderItem->unit_price * $orderItem->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        @endif
                        <div style="margin-top:15px;">
                            <div
                                style="display:flex; justify-content:space-between; color:var(--pp-text-light); margin-bottom:6px;">
                                <span>Subtotal</span><span>${{ number_format($order->subtotal ?? 0, 2) }}</span>
                            </div>
                            <div
                                style="display:flex; justify-content:space-between; color:var(--pp-text-light); margin-bottom:6px;">
                                <span>Delivery</span><span>${{ number_format($order->delivery_fee ?? 0, 2) }}</span>
                            </div>
                            <div
                                style="display:flex; justify-content:space-between; color:var(--pp-text-light); margin-bottom:6px;">
                                <span>Tax</span><span>${{ number_format($order->tax ?? 0, 2) }}</span>
                            </div>
                            <div
                                style="display:flex; justify-content:space-between; font-family:'Playfair Display',serif; font-size:20px; font-weight:700; color:var(--pp-olive); border-top:2px solid var(--pp-olive); padding-top:12px; margin-top:8px;">
                                <span>Total</span><span>${{ number_format($order->total ?? 0, 2) }}</span>
                            </div>
                        </div>
                        <div
                            style="margin-top:20px; padding:15px; background:var(--pp-cream); border-radius:10px; font-size:14px; color:var(--pp-text-light);">
                            <strong>Accepted at:</strong> {{ $order->created_at->format('D, d M Y — g:ia') }}<br>
                            <strong>Payment:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'cash')) }}
                        </div>
                    </div>
                @endif

                <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap;">
                    <a href="{{ route('home') }}" class="pp-btn-outline">Back to Home</a>
                    <a href="{{ route('menu') }}" class="pp-btn-primary">Order More →</a>
                </div>
                <p style="margin-top:25px; color:var(--pp-text-light); font-size:14px;">Questions? Call us at <strong>(212)
                        555-PASTA</strong></p>
            </div>
        </div>
    </section>
@endsection