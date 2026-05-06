@extends('layouts.app')
@section('title', 'Your Cart — Parmesano Pasta')
@section('content')
    <div class="pp-page-header">
        <h1>Il Tuo Carrello</h1>
        <p>Review your order and proceed to checkout</p>
        <div class="pp-breadcrumb"><a href="{{ route('home') }}">Home</a><span>/ Cart</span></div>
    </div>

    <section class="pp-section" style="background:var(--pp-cream);">
        <div class="container">
            @if(count($cartItems) > 0)
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div style="background:white; border-radius:16px; border:1px solid var(--pp-border); overflow:hidden;">
                            <div
                                style="padding:25px 30px; border-bottom:1px solid var(--pp-border); display:flex; justify-content:space-between; align-items:center;">
                                <h4 style="font-family:'Playfair Display',serif; margin:0;">Your Items ({{ count($cartItems) }})
                                </h4>
                                <a href="{{ route('cart.clear') }}"
                                    style="color:var(--pp-accent); font-size:14px; font-weight:600; text-decoration:none;"
                                    onclick="return confirm('Clear your entire cart?')">Clear Cart</a>
                            </div>
                            @foreach($cartItems as $id => $item)
                                <div style="display:flex; gap:20px; padding:25px 30px; border-bottom:1px solid var(--pp-border); align-items:center;"
                                    id="cart-item-{{ $id }}">
                                    <div style="width:90px; height:80px; border-radius:10px; overflow:hidden; flex-shrink:0;">
                                        @if(str_starts_with($item['photo'] ?? '', 'http'))
                                            <img src="{{ $item['photo'] }}" style="width:100%; height:100%; object-fit:cover;">
                                        @elseif($item['photo'] ?? null)
                                            <img src="{{ asset('storage/' . $item['photo']) }}"
                                                style="width:100%; height:100%; object-fit:cover;">
                                        @else
                                            <div
                                                style="background:var(--pp-warm); width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:30px;">
                                                🍝</div>
                                        @endif
                                    </div>
                                    <div style="flex:1;">
                                        <h5 style="font-family:'Playfair Display',serif; margin-bottom:4px; font-size:18px;">
                                            {{ $item['name'] }}</h5>
                                        <div style="font-size:14px; color:var(--pp-text-light);">
                                            ${{ number_format($item['price'], 2) }} each</div>
                                    </div>
                                    <div
                                        style="display:flex; align-items:center; gap:8px; border:1px solid var(--pp-border); border-radius:8px; overflow:hidden;">
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] - 1 }}">
                                            <button type="submit"
                                                style="background:var(--pp-warm); border:none; width:36px; height:36px; cursor:pointer; font-size:18px;">-</button>
                                        </form>
                                        <span
                                            style="min-width:30px; text-align:center; font-weight:700; font-size:16px;">{{ $item['quantity'] }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                            <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                                            <button type="submit"
                                                style="background:var(--pp-warm); border:none; width:36px; height:36px; cursor:pointer; font-size:18px;">+</button>
                                        </form>
                                    </div>
                                    <div
                                        style="font-family:'Playfair Display',serif; font-size:20px; font-weight:700; color:var(--pp-olive); width:80px; text-align:right;">
                                        ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="menu_item_id" value="{{ $id }}">
                                        <button type="submit"
                                            style="background:none; border:none; color:var(--pp-text-light); cursor:pointer; padding:5px; font-size:18px;"
                                            title="Remove item">✕</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('menu') }}"
                                style="color:var(--pp-olive); font-weight:600; text-decoration:none;">← Continue Browsing
                                Menu</a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div
                            style="background:white; border-radius:16px; border:1px solid var(--pp-border); padding:30px; position:sticky; top:100px;">
                            <h4 style="font-family:'Playfair Display',serif; margin-bottom:25px;">Order Summary</h4>
                            <div style="border-bottom:1px solid var(--pp-border); padding-bottom:20px; margin-bottom:20px;">
                                @foreach($cartItems as $item)
                                    <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-size:14px;">
                                        <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                                        <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span style="color:var(--pp-text-light);">Subtotal</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span style="color:var(--pp-text-light);">Delivery Fee</span>
                                <span>${{ number_format($deliveryFee, 2) }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                                <span style="color:var(--pp-text-light);">Tax ({{ $taxRate }}%)</span>
                                <span>${{ number_format($tax, 2) }}</span>
                            </div>

                            <!-- Coupon -->
                            @if(!session('coupon'))
                                <div style="margin: 20px 0; padding:15px; background:var(--pp-cream); border-radius:10px;">
                                    <form action="{{ route('cart.coupon') }}" method="POST" style="display:flex; gap:8px;">
                                        @csrf
                                        <input type="text" name="code" class="pp-input" placeholder="Coupon code"
                                            style="flex:1; margin:0; padding: 10px 14px; font-size:14px;">
                                        <button type="submit" class="pp-btn-primary" style="padding:10px 16px;">Apply</button>
                                    </form>
                                    @if(session('coupon_error'))
                                        <div style="color:var(--pp-accent); font-size:13px; margin-top:6px;">
                                    {{ session('coupon_error') }}</div>@endif
                                </div>
                            @else
                                <div
                                    style="margin:20px 0; padding:12px 15px; background:#e8f5e9; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
                                    <span style="color:#2e7d32; font-weight:600; font-size:14px;">✓ Coupon
                                        "{{ session('coupon.code') }}" applied —
                                        -${{ number_format(session('coupon.discount'), 2) }}</span>
                                    <a href="{{ route('cart.remove.coupon') }}"
                                        style="font-size:12px; color:var(--pp-accent);">Remove</a>
                                </div>
                            @endif

                            <div
                                style="border-top:2px solid var(--pp-olive); padding-top:20px; margin-top:5px; display:flex; justify-content:space-between; align-items:center;">
                                <span
                                    style="font-weight:700; font-size:18px; font-family:'Playfair Display',serif;">Total</span>
                                <span
                                    style="font-weight:700; font-size:24px; color:var(--pp-olive); font-family:'Playfair Display',serif;">${{ number_format($total, 2) }}</span>
                            </div>
                            <a href="{{ route('checkout') }}" class="pp-btn-primary w-100 d-block text-center mt-4"
                                style="padding:16px;">Proceed to Checkout →</a>
                            <p style="text-align:center; font-size:12px; color:var(--pp-text-light); margin-top:12px;">🔒 Secure
                                checkout · Free cancellation</p>
                        </div>
                    </div>
                </div>
            @else
                <div style="text-align:center; padding:80px 20px;">
                    <div style="font-size:80px; margin-bottom:20px;">🛒</div>
                    <h3 style="font-family:'Playfair Display',serif; color:var(--pp-olive); margin-bottom:10px;">Your cart is
                        empty</h3>
                    <p style="color:var(--pp-text-light); margin-bottom:30px;">Explore our authentic Italian menu and discover
                        your next favorite dish.</p>
                    <a href="{{ route('menu') }}" class="pp-btn-primary">Browse Our Menu</a>
                </div>
            @endif
        </div>
    </section>
@endsection