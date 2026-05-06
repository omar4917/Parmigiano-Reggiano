@extends('layouts.app')
@section('title', 'Register — Parmesano Pasta')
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
                            <h3 style="margin-top:20px;">Join Us</h3>
                            <p style="color:var(--pp-text-light);">Create your account and enjoy Italian dining</p>
                        </div>
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="pp-label">Full Name</label>
                                <input type="text" name="name" class="pp-input" placeholder="Your full name" required
                                    value="{{ old('name') }}">
                            </div>
                            <div class="mb-3">
                                <label class="pp-label">Email Address</label>
                                <input type="email" name="email" class="pp-input" placeholder="your@email.com" required
                                    value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label class="pp-label">Password</label>
                                <input type="password" name="password" class="pp-input" placeholder="Minimum 8 characters"
                                    required>
                            </div>
                            <div class="mb-4">
                                <label class="pp-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="pp-input"
                                    placeholder="Repeat your password" required>
                            </div>
                            <button type="submit" class="pp-btn-primary w-100" style="padding:14px;">Create Account
                                →</button>
                        </form>
                        <p class="text-center mt-3" style="color:var(--pp-text-light); font-size:14px;">
                            Already have an account? <a href="{{ route('login') }}"
                                style="color:var(--pp-olive); font-weight:600;">Sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection