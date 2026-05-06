@extends('layouts.app')
@section('title', 'Contact Us — Parmesano Pasta')
@section('content')
    <div class="pp-page-header">
        <h1>Contattaci</h1>
        <p>We'd love to hear from you. Reservations, events, or just to say hello.</p>
        <div class="pp-breadcrumb"><a href="{{ route('home') }}">Home</a><span>/ Contact</span></div>
    </div>

    <section class="pp-section" style="background:var(--pp-cream);">
        <div class="container">
            <div class="row">
                <div class="col-md-5 mb-5 mb-md-0" data-aos="fade-right">
                    <span class="pp-eyebrow">Find Us</span>
                    <h2>Come See Us</h2>
                    <div class="pp-divider" style="margin-left:0;"></div>
                    <div style="display:flex; flex-direction:column; gap:24px; margin-top:30px;">
                        <div style="display:flex; gap:18px; align-items:flex-start;">
                            <div
                                style="width:50px; height:50px; background:var(--pp-olive); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; color:white;">
                                📍</div>
                            <div>
                                <div style="font-weight:700; color:var(--pp-text); margin-bottom:4px; font-size:16px;">
                                    Address</div>
                                <div style="color:var(--pp-text-light);">247 Mulberry Street<br>Little Italy, New York, NY
                                    10012</div>
                            </div>
                        </div>
                        <div style="display:flex; gap:18px; align-items:flex-start;">
                            <div
                                style="width:50px; height:50px; background:var(--pp-olive); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; color:white;">
                                📞</div>
                            <div>
                                <div style="font-weight:700; color:var(--pp-text); margin-bottom:4px; font-size:16px;">Phone
                                </div>
                                <div style="color:var(--pp-text-light);">(212) 555-0178<br>For reservations: (212) 555-PASTA
                                </div>
                            </div>
                        </div>
                        <div style="display:flex; gap:18px; align-items:flex-start;">
                            <div
                                style="width:50px; height:50px; background:var(--pp-olive); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; color:white;">
                                ✉️</div>
                            <div>
                                <div style="font-weight:700; color:var(--pp-text); margin-bottom:4px; font-size:16px;">Email
                                </div>
                                <div style="color:var(--pp-text-light);">
                                    orders@parmesanopasta.com<br>events@parmesanopasta.com</div>
                            </div>
                        </div>
                        <div style="display:flex; gap:18px; align-items:flex-start;">
                            <div
                                style="width:50px; height:50px; background:var(--pp-olive); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; color:white;">
                                🕐</div>
                            <div>
                                <div style="font-weight:700; color:var(--pp-text); margin-bottom:4px; font-size:16px;">
                                    Opening Hours</div>
                                <div style="color:var(--pp-text-light);">
                                    Mon–Thu: 11:30am – 10:00pm<br>
                                    Fri–Sat: 11:30am – 11:30pm<br>
                                    Sunday: 12:00pm – 9:00pm
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7" data-aos="fade-left">
                    <div
                        style="background:white; border-radius:16px; padding:40px; border:1px solid var(--pp-border); box-shadow: 0 8px 30px rgba(0,0,0,0.06);">
                        <h3 style="font-family:'Playfair Display',serif; margin-bottom:6px;">Send Us a Message</h3>
                        <p style="color:var(--pp-text-light); margin-bottom:30px;">Looking to make a reservation, ask about
                            private events, or just want to say you loved the Carbonara? We'd love to hear from you.</p>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Full Name</label>
                                    <input type="text" name="name" class="pp-input" placeholder="Your name" required
                                        value="{{ old('name') }}">
                                    @error('name')<span class="pp-error">{{ $message }}</span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Email Address</label>
                                    <input type="email" name="email" class="pp-input" placeholder="your@email.com" required
                                        value="{{ old('email') }}">
                                    @error('email')<span class="pp-error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Phone (Optional)</label>
                                    <input type="tel" name="phone" class="pp-input" placeholder="(212) 555-0000"
                                        value="{{ old('phone') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="pp-label">Subject</label>
                                    <select name="subject" class="pp-input">
                                        <option>Table Reservation</option>
                                        <option>Private Event / Party</option>
                                        <option>Catering Enquiry</option>
                                        <option>Feedback</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="pp-label">Message</label>
                                <textarea name="message" class="pp-input" rows="5"
                                    placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
                                @error('message')<span class="pp-error">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="pp-btn-primary w-100">Send Message ✉️</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MAP PLACEHOLDER -->
            <div class="mt-5" data-aos="fade-up">
                <div
                    style="background:#2d4a22; border-radius:16px; height:300px; display:flex; align-items:center; justify-content:center; flex-direction:column; color:white; position:relative; overflow:hidden;">
                    <div
                        style="position:absolute; inset:0; background: url('https://images.unsplash.com/photo-1524813686514-a57563d77965?w=1200') center/cover; opacity:0.3;">
                    </div>
                    <div style="position:relative; text-align:center;">
                        <div style="font-size:48px; margin-bottom:10px;">📍</div>
                        <h3 style="color:white; margin-bottom:5px;">247 Mulberry Street, Little Italy, NYC</h3>
                        <p style="color:rgba(255,255,255,0.7); margin-bottom:20px;">Situated in the heart of Manhattan's
                            historic Little Italy neighborhood</p>
                        <a href="https://maps.google.com/?q=247+Mulberry+St,+New+York,+NY" target="_blank"
                            class="pp-btn-primary">Open in Google Maps ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection