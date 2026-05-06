@extends('layouts.app')
@section('title', 'My Account — Parmesano Pasta')
@section('content')
    <section class="pp-section" style="background:var(--pp-cream);">
        <div class="container">
            <div style="max-width:800px; margin:0 auto;">
                <h1 style="font-family:'Playfair Display',serif; color:var(--pp-olive); margin-bottom:5px;">Welcome,
                    {{ auth()->user()->name }} 👋</h1>
                <p style="color:var(--pp-text-light);">Manage your orders and account settings</p>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div style="background:white; border-radius:16px; padding:25px; border:1px solid var(--pp-border);">
                            <div
                                style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:var(--pp-text-light); margin-bottom:8px;">
                                Total Orders</div>
                            <div
                                style="font-family:'Playfair Display',serif; font-size:36px; font-weight:700; color:var(--pp-olive);">
                                {{ $orders->count() }}</div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div style="background:white; border-radius:16px; padding:25px; border:1px solid var(--pp-border);">
                            <div
                                style="font-size:11px; text-transform:uppercase; letter-spacing:2px; color:var(--pp-text-light); margin-bottom:8px;">
                                Member Since</div>
                            <div
                                style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:var(--pp-olive);">
                                {{ auth()->user()->created_at->format('M Y') }}</div>
                        </div>
                    </div>
                </div>

                <div style="background:white; border-radius:16px; padding:30px; border:1px solid var(--pp-border);">
                    <h4 style="font-family:'Playfair Display',serif; margin-bottom:20px;">Recent Orders</h4>
                    @if($orders->isEmpty())
                        <p style="color:var(--pp-text-light);">No orders yet. <a href="{{ route('menu') }}"
                                style="color:var(--pp-olive); font-weight:600;">Browse our menu</a></p>
                    @else
                        @foreach($orders as $order)
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; padding:15px 0; border-bottom:1px solid var(--pp-border);">
                                <div>
                                    <strong style="color:var(--pp-olive);">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong>
                                    <span
                                        style="color:var(--pp-text-light); margin-left:12px;">{{ $order->created_at->format('d M Y') }}</span>
                                </div>
                                <div style="display:flex; align-items:center; gap:15px;">
                                    <span
                                        style="background:var(--pp-olive); color:white; padding:4px 12px; border-radius:20px; font-size:12px;">{{ ucfirst($order->status) }}</span>
                                    <strong>${{ number_format($order->total, 2) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div style="margin-top:20px; display:flex; gap:15px;">
                    <a href="{{ route('menu') }}" class="pp-btn-primary">Order Again →</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="pp-btn-outline">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection