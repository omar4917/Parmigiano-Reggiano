@extends('layouts.app')
@section('title', 'Checkout — Parmesano Pasta')
@section('content')
    <div class="pp-page-header">
        <h1>Checkout</h1>
        <p>Complete your order — crafted by our chefs with love</p>
        <div class="pp-breadcrumb"><a href="{{ route('home') }}">Home</a><span>/ </span><a
                href="{{ route('cart') }}">Cart</a><span>/ Checkout</span></div>
    </div>

    <section class="pp-section" style="background:var(--pp-cream);">
        <div class="container">
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-7 mb-4">
                        <div style="background:white; border-radius:16px; border:1px solid var(--pp-border); padding:35px;">
                            <h4
                                style="font-family:'Playfair Display',serif; margin-bottom:25px; padding-bottom:15px; border-bottom:1px solid var(--pp-border);">
                                Your Details</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Full Name *</label>
                                    <input type="text" name="name" class="pp-input" required
                                        value="{{ old('name', auth()->user()->name ?? '') }}">
                                    @error('name')<span class="pp-error">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Email Address *</label>
                                    <input type="email" name="email" class="pp-input" required
                                        value="{{ old('email', auth()->user()->email ?? '') }}">
                                    @error('email')<span class="pp-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="pp-input" required value="{{ old('phone') }}">
                                    @error('phone')<span class="pp-error">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Order Type</label>
                                    <select name="order_type" class="pp-input" id="orderType" onchange="toggleDelivery()">
                                        <option value="delivery">Delivery</option>
                                        <option value="pickup">Pickup</option>
                                        <option value="dine_in">Dine-In</option>
                                    </select>
                                </div>
                            </div>

                            <div id="deliveryFields">
                                <h5
                                    style="font-family:'Playfair Display',serif; margin: 25px 0 15px; color:var(--pp-olive);">
                                    Delivery Address</h5>
                                <div class="mb-3">
                                    <label class="pp-label">Street Address *</label>
                                    <input type="text" name="address" class="pp-input" placeholder="123 Main Street"
                                        value="{{ old('address') }}">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="pp-label">City</label>
                                        <input type="text" name="city" class="pp-input" placeholder="New York"
                                            value="{{ old('city', 'New York') }}">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="pp-label">State</label>
                                        <input type="text" name="state" class="pp-input" placeholder="NY"
                                            value="{{ old('state', 'NY') }}">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="pp-label">Zip Code</label>
                                        <input type="text" name="zip" class="pp-input" placeholder="10001"
                                            value="{{ old('zip') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="pp-label">Special Instructions (Optional)</label>
                                <textarea name="notes" class="pp-input" rows="3"
                                    placeholder="Allergies, dietary preferences, special requests...">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div
                            style="background:white; border-radius:16px; border:1px solid var(--pp-border); padding:35px; margin-top:20px;">
                            <h4
                                style="font-family:'Playfair Display',serif; margin-bottom:25px; padding-bottom:15px; border-bottom:1px solid var(--pp-border);">
                                Payment Method</h4>
                            <div style="display:flex; flex-direction:column; gap:12px;">
                                <label
                                    style="display:flex; align-items:center; gap:15px; padding:18px 20px; border:2px solid var(--pp-olive); border-radius:12px; cursor:pointer;">
                                    <input type="radio" name="payment_method" value="cash" checked
                                        style="margin:0; width:18px; height:18px;">
                                    <span style="font-size:22px;">💵</span>
                                    <div>
                                        <div style="font-weight:700;">Cash on Delivery</div>
                                        <div style="font-size:13px; color:var(--pp-text-light);">Pay when you receive your
                                            order</div>
                                    </div>
                                </label>
                                <label
                                    style="display:flex; align-items:center; gap:15px; padding:18px 20px; border:2px solid var(--pp-border); border-radius:12px; cursor:pointer;">
                                    <input type="radio" name="payment_method" value="card"
                                        style="margin:0; width:18px; height:18px;">
                                    <span style="font-size:22px;">💳</span>
                                    <div>
                                        <div style="font-weight:700;">Credit / Debit Card</div>
                                        <div style="font-size:13px; color:var(--pp-text-light);">Visa, Mastercard, Amex
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div
                            style="background:white; border-radius:16px; border:1px solid var(--pp-border); padding:30px; position:sticky; top:100px;">
                            <h4
                                style="font-family:'Playfair Display',serif; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--pp-border);">
                                Order Summary</h4>
                            @foreach($cartItems as $id => $item)
                                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:15px;">
                                    <span>{{ $item['name'] }} <span
                                            style="color:var(--pp-text-light);">×{{ $item['quantity'] }}</span></span>
                                    <span
                                        style="font-weight:600;">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            @endforeach
                            <div style="border-top:1px solid var(--pp-border); margin:15px 0; padding-top:15px;">
                                <div
                                    style="display:flex; justify-content:space-between; margin-bottom:8px; color:var(--pp-text-light);">
                                    <span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div
                                    style="display:flex; justify-content:space-between; margin-bottom:8px; color:var(--pp-text-light);">
                                    <span>Delivery</span><span>${{ number_format($deliveryFee, 2) }}</span>
                                </div>
                                <div
                                    style="display:flex; justify-content:space-between; margin-bottom:8px; color:var(--pp-text-light);">
                                    <span>Tax</span><span>${{ number_format($tax, 2) }}</span>
                                </div>
                                @if(session('coupon'))
                                    <div style="display:flex; justify-content:space-between; color:#2e7d32; margin-bottom:8px;">
                                        <span>Discount</span><span>-${{ number_format(session('coupon.discount'), 2) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div
                                style="display:flex; justify-content:space-between; padding-top:15px; border-top:2px solid var(--pp-olive);">
                                <span
                                    style="font-family:'Playfair Display',serif; font-size:20px; font-weight:700;">Total</span>
                                <span
                                    style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:var(--pp-olive);">${{ number_format($total, 2) }}</span>
                            </div>
                            <button type="submit" class="pp-btn-primary w-100 d-block mt-4"
                                style="padding:18px; font-size:17px;">
                                Place Order 🍝
                            </button>
                            <p style="text-align:center; font-size:12px; color:var(--pp-text-light); margin-top:12px;">🔒
                                Your information is secure and encrypted</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function toggleDelivery() {
            const type = document.getElementById('orderType').value;
            document.getElementById('deliveryFields').style.display = (type === 'delivery') ? 'block' : 'none';
        }
    </script>
@endpush