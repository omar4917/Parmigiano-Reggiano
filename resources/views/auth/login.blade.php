@extends('layouts.app')
@section('title', 'Login — Parmesano Pasta')
@section('content')
    <section class="pp-section" style="background:var(--pp-cream); min-height:80vh; display:flex; align-items:center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div
                        style="background:white; border-radius:20px; padding:45px; border:1px solid var(--pp-border); box-shadow:0 8px 40px rgba(0,0,0,0.08);">
                        <div class="text-center mb-4">
                            <div
                                style="font-family:'Playfair Display',serif; font-size:32px; font-weight:700; color:var(--pp-olive);">
                                Parmesano</div>
                            <div
                                style="font-size:13px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:3px;">
                                Pasta</div>
                            <h3 style="margin-top:20px;">Welcome Back</h3>
                            <p style="color:var(--pp-text-light);">Sign in to your account to continue</p>
                        </div>
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="pp-label">Email Address</label>
                                <input type="email" name="email" class="pp-input" placeholder="your@email.com" required
                                    value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="pp-label">Password</label>
                                <input type="password" name="password" class="pp-input" placeholder="Your password"
                                    required>
                            </div>
                            <div
                                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                                <label style="display:flex; align-items:center; gap:8px; font-size:14px; cursor:pointer;">
                                    <input type="checkbox" name="remember"> Remember me
                                </label>
                            </div>
                            <button type="submit" class="pp-btn-primary w-100" style="padding:14px;">Sign In →</button>
                        </form>
                        <p class="text-center mt-3" style="color:var(--pp-text-light); font-size:14px;">
                            Don't have an account? <a href="{{ route('register') }}"
                                style="color:var(--pp-olive); font-weight:600;">Register here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection