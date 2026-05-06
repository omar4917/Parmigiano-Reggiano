@extends('layouts.app')
@section('title', 'My Orders — Parmesano Pasta')
@section('content')
    <section class="pp-section" style="background:var(--pp-cream);">
        <div class="container">
            <div style="max-width:900px; margin:0 auto;">
                <h1 style="font-family:'Playfair Display',serif; color:var(--pp-olive);">My Orders</h1>
                <p style="color:var(--pp-text-light); margin-bottom:30px;">View all your past orders</p>

                @foreach($orders as $order)
                    <div
                        style="background:white; border-radius:16px; padding:25px; border:1px solid var(--pp-border); margin-bottom:15px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                            <div>
                                <strong
                                    style="font-family:'Playfair Display',serif; font-size:18px; color:var(--pp-olive);">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong>
                                <span
                                    style="color:var(--pp-text-light); margin-left:15px;">{{ $order->created_at->format('D, d M Y — g:ia') }}</span>
                            </div>
                            <span
                                style="background:var(--pp-olive); color:white; padding:6px 16px; border-radius:20px; font-size:13px;">{{ ucfirst($order->status) }}</span>
                        </div>
                        @foreach($order->orderItems as $item)
                            <div
                                style="display:flex; justify-content:space-between; padding:8px 0; border-top:1px solid var(--pp-border);">
                                <span>{{ $item->item_name ?? 'Item' }} × {{ $item->quantity }}</span>
                                <span>${{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                        <div
                            style="display:flex; justify-content:flex-end; font-family:'Playfair Display',serif; font-size:18px; font-weight:700; color:var(--pp-olive); padding-top:10px; border-top:2px solid var(--pp-olive); margin-top:10px;">
                            Total: ${{ number_format($order->total, 2) }}
                        </div>
                    </div>
                @endforeach

                {{ $orders->links() }}
            </div>
        </div>
    </section>
@endsection