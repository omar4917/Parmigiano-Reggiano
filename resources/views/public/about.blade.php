@extends('layouts.app')
@section('title', 'Our Story — Parmesano Pasta')

@section('content')
    <div class="pp-page-header">
        <h1>La Nostra Storia</h1>
        <p>Three generations of passion. One unforgettable table.</p>
        <div class="pp-breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>/ Our Story</span>
        </div>
    </div>

    <!-- FOUNDING STORY -->
    <section class="pp-section" style="background: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=700" alt="Our restaurant"
                        style="width:100%; border-radius:16px; box-shadow: 0 20px 50px rgba(0,0,0,0.1);">
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <span class="pp-eyebrow">Est. 1987</span>
                    <h2>From Naples to New York</h2>
                    <div class="pp-divider" style="margin-left:0;"></div>
                    <p style="font-size:16px; line-height:1.9; color:var(--pp-text-light);">In the summer of 1987, a
                        determined young woman named Giulia Parmesano stepped off a boat in New York harbour with a battered
                        suitcase, a grandmother's handwritten recipe book, and a burning dream: to bring the true taste of
                        Neapolitan cooking to America.</p>
                    <p style="font-size:16px; line-height:1.9; color:var(--pp-text-light); margin-top:15px;">She found a
                        tiny space on Mulberry Street in Little Italy — barely 12 seats — and painted the sign herself. The
                        first night, she served only one dish: her grandmother Rosaria's Spaghetti al Pomodoro. Within a
                        week, there was a line out the door.</p>
                    <p style="font-size:16px; line-height:1.9; color:var(--pp-text-light); margin-top:15px;">Today,
                        Parmesano Pasta is beloved institution, run by Giulia's grandson Marco. But we still serve that same
                        Spaghetti al Pomodoro every single night — and it still fills the room with the scent of home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- HERITAGE TIMELINE -->
    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Our Journey</span>
                <h2>Milestones Through the Years</h2>
                <div class="pp-divider"></div>
            </div>
            @php
                $timeline = [
                    ['1987', 'Founded', 'Giulia Parmesano opens a 12-seat trattoria on Mulberry Street with recipes from Naples.'],
                    ['1990', 'First Review', 'The New York Times calls it "the best simple pasta in Manhattan." Lines stretch around the block.'],
                    ['1995', 'Pizza Certification', 'Awarded authentic Neapolitan pizza certification by the AVPN in Naples.'],
                    ['2001', 'Second Generation', 'Giulia\'s son Antonio joins as co-chef. The menu expands with his modern Italian touch.'],
                    ['2012', 'Major Renovation', 'The restaurant expands to 80 seats with a wood-fire oven and open kitchen.'],
                    ['2019', 'Michelin Bib Gourmand', 'Awarded Bib Gourmand distinction for exceptional quality at fair price — held every year since.'],
                    ['2022', '3-Star NYT Review', 'Pete Wells reviews Parmesano Pasta: "A rare place where every dish tells the truth."'],
                    ['2024', 'Marco Takes Over', 'Third generation Marco Parmesano becomes Executive Chef, continuing Nonna Giulia\'s legacy.'],
                ];
            @endphp
            <div class="row">
                @foreach($timeline as $i => $event)
                    <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 100 }}">
                        <div style="display:flex; gap:20px; align-items:flex-start;">
                            <div
                                style="flex-shrink:0; width:80px; height:80px; border-radius:12px; background:var(--pp-olive); display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                <span
                                    style="font-family:'Playfair Display',serif; font-size:18px; font-weight:700; color:var(--pp-gold-light); line-height:1;">{{ $event[0] }}</span>
                            </div>
                            <div>
                                <h5
                                    style="font-family:'Playfair Display',serif; font-size:18px; margin-bottom:6px; color:var(--pp-olive);">
                                    {{ $event[1] }}</h5>
                                <p style="color:var(--pp-text-light); font-size:15px; line-height:1.6; margin:0;">
                                    {{ $event[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PHILOSOPHY -->
    <section class="pp-section pp-story-section">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Our Belief</span>
                <h2>The Parmesano Philosophy</h2>
                <div class="pp-divider"></div>
            </div>
            <div class="row">
                @php
                    $philosophy = [
                        ['🌿', 'DOP Ingredients Only', 'We import Parmigiano-Reggiano DOP, San Marzano DOP tomatoes, Prosciutto di Parma DOP, and extra virgin olive oil from Italy every two weeks. Quality ingredients require no disguise.'],
                        ['🤲', 'Made By Hand', 'Our pasta is hand-rolled fresh every morning by Chef Luca. Our pizza dough rests 24 hours. Our ragù simmers for three hours minimum. There are no shortcuts.'],
                        ['📚', 'Respect Tradition', 'We follow the authentic recipes of each region. Our Carbonara has no cream. Our Neapolitan pizza is wood-fired at 450°C. Tradition is not stubbornness — it is wisdom passed down.'],
                        ['❤️', 'Cook With Love', 'Nonna Giulia always said: the most important ingredient is the one you cannot see. Every dish at Parmesano is cooked with the same love she put into feeding her family in Naples.'],
                    ];
                @endphp
                @foreach($philosophy as $p)
                    <div class="col-md-6 mb-4" data-aos="fade-up">
                        <div
                            style="background:rgba(255,255,255,0.06); border:1px solid rgba(201,169,110,0.2); border-radius:16px; padding:35px;">
                            <div style="font-size:40px; margin-bottom:15px;">{{ $p[0] }}</div>
                            <h4 style="color:white; margin-bottom:12px;">{{ $p[1] }}</h4>
                            <p style="color:rgba(255,255,255,0.65); line-height:1.7; margin:0;">{{ $p[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MEET CHEFS FULL -->
    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">The Artists</span>
                <h2>Our Culinary Team</h2>
                <div class="pp-divider"></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <div
                        style="display:flex; gap:25px; background:white; border-radius:16px; padding:30px; border:1px solid var(--pp-border);">
                        <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=200"
                            style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid var(--pp-gold); flex-shrink:0;">
                        <div>
                            <h4 style="font-family:'Playfair Display',serif; margin-bottom:3px;">Marco Parmesano</h4>
                            <div
                                style="color:var(--pp-gold); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">
                                Executive Chef & Grandson</div>
                            <p style="color:var(--pp-text-light); font-size:14px; line-height:1.7;">Le Cordon Bleu Rome
                                graduate. Staged under Massimo Bottura at Osteria Francescana. Returned to Mulberry Street
                                to honor Nonna Giulia's legacy with modern precision and timeless soul.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-left">
                    <div
                        style="display:flex; gap:25px; background:white; border-radius:16px; padding:30px; border:1px solid var(--pp-border);">
                        <img src="https://images.unsplash.com/photo-1607631568010-a87245c0daf9?w=200"
                            style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid var(--pp-gold); flex-shrink:0;">
                        <div>
                            <h4 style="font-family:'Playfair Display',serif; margin-bottom:3px;">Sofia Rossi</h4>
                            <div
                                style="color:var(--pp-gold); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">
                                Pastry Chef</div>
                            <p style="color:var(--pp-text-light); font-size:14px; line-height:1.7;">Born in Palermo to a
                                family of pastry makers. Trained at the Scuola di Pasticceria in Florence. Her Tiramisu was
                                called "definitive" by Eater NY in 2023. Never skips the Marsala.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <div
                        style="display:flex; gap:25px; background:white; border-radius:16px; padding:30px; border:1px solid var(--pp-border);">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=200"
                            style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid var(--pp-gold); flex-shrink:0;">
                        <div>
                            <h4 style="font-family:'Playfair Display',serif; margin-bottom:3px;">Luca Ferrante</h4>
                            <div
                                style="color:var(--pp-gold); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">
                                Pasta Chef</div>
                            <p style="color:var(--pp-text-light); font-size:14px; line-height:1.7;">Raised in Bologna, Luca
                                spent his childhood in his family's pasta factory. He rolls every strand of pasta by hand
                                each morning at 6am. His mission: to make pasta that tastes like memory.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-left">
                    <div
                        style="display:flex; gap:25px; background:white; border-radius:16px; padding:30px; border:1px solid var(--pp-border);">
                        <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=200"
                            style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid var(--pp-gold); flex-shrink:0;">
                        <div>
                            <h4 style="font-family:'Playfair Display',serif; margin-bottom:3px;">Giulia Romano</h4>
                            <div
                                style="color:var(--pp-gold); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:12px;">
                                Wood-Fire Pizza Chef</div>
                            <p style="color:var(--pp-text-light); font-size:14px; line-height:1.7;">Born and trained in
                                Naples. AVPN certified. Giulia mastered the art of Neapolitan pizza at Sorbillo before
                                coming to New York. She believes a 90-second bake is a spiritual experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection