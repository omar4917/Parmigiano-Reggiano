@extends('layouts.app')
@section('title', 'Parmesano Pasta — Authentic Italian Cuisine in Little Italy')

@section('content')

    <!-- HERO SECTION -->
    <section class="pp-hero">
        <div class="pp-hero-bg"
            style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1600');"></div>
        <div class="pp-hero-overlay"></div>
        <div class="container">
            <div class="pp-hero-content" data-aos="fade-right">
                <div class="pp-hero-badge">✦ Est. 1987 — Little Italy, New York ✦</div>
                <h1>Where Every Pasta<br>Tells a Story of <em>Italia</em></h1>
                <p>Hand-rolled pasta, wood-fired perfection, and recipes passed down through four generations — welcome to
                    Parmesano.</p>
                <div>
                    <a href="{{ route('menu') }}" class="pp-btn-primary">Explore Our Menu</a>
                    <a href="{{ route('about') }}" class="pp-btn-outline">Our Story</a>
                </div>
            </div>
        </div>
        <div class="pp-hero-stats">
            <div class="container">
                <div class="pp-stat" data-aos="fade-up" data-aos-delay="0">
                    <span class="pp-stat-number">37</span>
                    <span class="pp-stat-label">Years of Passion</span>
                </div>
                <div class="pp-stat" data-aos="fade-up" data-aos-delay="100">
                    <span class="pp-stat-number">50+</span>
                    <span class="pp-stat-label">Authentic Dishes</span>
                </div>
                <div class="pp-stat" data-aos="fade-up" data-aos-delay="200">
                    <span class="pp-stat-number">12</span>
                    <span class="pp-stat-label">Awards Won</span>
                </div>
                <div class="pp-stat" data-aos="fade-up" data-aos-delay="300">
                    <span class="pp-stat-number">4</span>
                    <span class="pp-stat-label">Master Chefs</span>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="pp-section" style="background: white;">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Simple & Delizioso</span>
                <h2>Your Table Awaits</h2>
                <div class="pp-divider"></div>
            </div>
            <div class="row" data-aos="fade-up">
                <div class="col-md-3">
                    <div class="pp-step">
                        <div class="pp-step-number">1</div>
                        <h5>Browse Menu</h5>
                        <p>Explore 50+ authentic Italian dishes crafted with imported DOP ingredients.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pp-step">
                        <div class="pp-step-number">2</div>
                        <h5>Add to Cart</h5>
                        <p>Select your favorites — pasta, pizza, risotto, dolci, and everything in between.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pp-step">
                        <div class="pp-step-number">3</div>
                        <h5>Checkout</h5>
                        <p>Fast and secure checkout with multiple payment options. Dine-in or takeaway.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="pp-step">
                        <div class="pp-step-number">4</div>
                        <h5>Buon Appetito!</h5>
                        <p>Your handcrafted Italian meal arrives fresh, hot, and full of love.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED DISHES -->
    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Chef's Recommendations</span>
                <h2>Signature Dishes</h2>
                <div class="pp-divider"></div>
                <p>Each dish is a love letter to our Italian heritage — made with passion, patience, and the finest
                    ingredients.</p>
            </div>
            <div class="row">
                @foreach($featuredItems->take(8) as $item)
                    <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="pp-menu-card">
                            <div class="pp-menu-card-img">
                                @if($item->photo_path && (str_starts_with($item->photo_path, 'http') || str_starts_with($item->photo_path, '/')))
                                    <img src="{{ $item->photo_path }}" alt="{{ $item->name }}" loading="lazy">
                                @elseif($item->photo_path)
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}" loading="lazy">
                                @else
                                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400"
                                        alt="{{ $item->name }}" loading="lazy">
                                @endif
                                @if($item->is_special)
                                    <span class="pp-special-badge">Chef's Special</span>
                                @endif
                            </div>
                            <div class="pp-menu-card-body">
                                <h5>{{ $item->name }}</h5>
                                <p>{{ Str::limit($item->description, 70) }}</p>
                                <div class="pp-menu-card-footer">
                                    <span class="pp-price">${{ number_format($item->price, 2) }}</span>
                                    <div style="display:flex; gap:8px; align-items:center;">
                                        <a href="{{ route('item.show', $item) }}"
                                            style="font-size:12px; color: var(--pp-gold); text-decoration:none; font-weight:600;">Recipe
                                            ↗</a>
                                        <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-cart">
                                            @csrf
                                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                            <button type="submit" class="pp-add-btn" title="Add to cart">+</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4" data-aos="fade-up">
                <a href="{{ route('menu') }}" class="pp-btn-primary">View Full Menu</a>
            </div>
        </div>
    </section>

    <!-- OUR STORY SPLIT SECTION -->
    <section class="pp-section pp-story-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-right">
                    <div class="pp-story-img">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=700"
                            alt="Our restaurant story"
                            style="width:100%; height: 450px; object-fit: cover; border-radius: 12px;">
                    </div>
                </div>
                <div class="col-md-6 pl-md-5" data-aos="fade-left">
                    <span class="pp-eyebrow">La Nostra Storia</span>
                    <h2 style="font-size:40px; margin: 15px 0 20px;">A Recipe Passed<br>Down Through Time</h2>
                    <p>In 1987, Nonna Giulia Parmesano packed her handwritten recipe book and sailed from Naples to New
                        York, with nothing but a dream and the scent of fresh basil. She opened a tiny trattoria on Mulberry
                        Street with 12 seats and one unforgettable pasta.</p>
                    <p style="margin-top:15px;">Three generations later, Parmesano Pasta has grown into a beloved
                        institution — but our soul remains the same. Every dish still honors Nonna's original spirit:
                        respect for the ingredient, patience with the process, and love on every plate.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <div style="border-left: 3px solid var(--pp-gold); padding-left: 15px;">
                                <div
                                    style="font-family: 'Playfair Display', serif; font-size: 36px; color: var(--pp-gold-light); font-weight:700;">
                                    100%</div>
                                <div
                                    style="color: rgba(255,255,255,0.6); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                                    Imported DOP Ingredients</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="border-left: 3px solid var(--pp-gold); padding-left: 15px;">
                                <div
                                    style="font-family: 'Playfair Display', serif; font-size: 36px; color: var(--pp-gold-light); font-weight:700;">
                                    Daily</div>
                                <div
                                    style="color: rgba(255,255,255,0.6); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                                    Fresh Hand-Rolled Pasta</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('about') }}" class="pp-btn-primary d-inline-block mt-4">Read Full Story</a>
                </div>
            </div>
        </div>
    </section>

    <!-- DAILY SPECIALS -->
    <section class="pp-specials-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7" data-aos="fade-right">
                    <span class="pp-eyebrow">Oggi</span>
                    <h2 class="mb-3">Today's Chef Specials</h2>
                    <p style="color: rgba(255,255,255,0.8); font-size:16px; margin-bottom:30px;">Our specials change with
                        the seasons. Chef Marco creates limited dishes using the freshest market finds each morning.</p>
                    <div class="row">
                        @php $specials = \App\Models\MenuItem::where('is_special', true)->with('category')->take(3)->get(); @endphp
                        @foreach($specials as $special)
                            <div class="col-md-4 mb-3">
                                <div
                                    style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 12px; padding: 20px; border: 1px solid rgba(255,255,255,0.15);">
                                    <div
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--pp-gold-light); margin-bottom: 5px;">
                                        {{ $special->category->name ?? 'Special' }}</div>
                                    <h6 style="color: white; font-size: 16px; margin-bottom: 5px;">{{ $special->name }}</h6>
                                    <div style="color: var(--pp-gold-light); font-weight:700; font-size: 18px;">
                                        ${{ number_format($special->price, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('menu') }}" class="pp-btn-primary d-inline-block mt-2">Order Today's Specials</a>
                </div>
                <div class="col-md-5 d-none d-md-block" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=500" alt="Chef's daily specials"
                        style="width:100%; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                </div>
            </div>
        </div>
    </section>

    <!-- CATEGORY BROWSE -->
    <section class="pp-section" style="background: white;">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Explore By Category</span>
                <h2>What Are You Craving?</h2>
                <div class="pp-divider"></div>
            </div>
            <div class="row">
                @php
                    $catImages = [
                        'classic-pasta' => 'https://images.unsplash.com/photo-1612874742237-6526221588e7?w=400',
                        'seafood-pasta' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400',
                        'risotto' => 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=400',
                        'wood-fired-pizza' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400',
                        'antipasti' => 'https://images.unsplash.com/photo-1608897013039-887f21d8c804?w=400',
                        'insalata' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400',
                        'dolci' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400',
                        'bevande' => 'https://images.unsplash.com/photo-1560512823-829485b8bf24?w=400',
                    ];
                    $allCats = \App\Models\Category::active()->ordered()->withCount('activeMenuItems')->get();
                @endphp
                @foreach($allCats as $cat)
                    <div class="col-6 col-md-3 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <a href="{{ route('menu.category', $cat->slug) }}" style="text-decoration:none;">
                            <div style="border-radius: 12px; overflow: hidden; position: relative; height: 180px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.3s;"
                                onmouseover="this.style.transform='translateY(-6px)'"
                                onmouseout="this.style.transform='translateY(0)'">
                                <img src="{{ $catImages[$cat->slug] ?? 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400' }}"
                                    style="width:100%; height:100%; object-fit:cover;" alt="{{ $cat->name }}">
                                <div
                                    style="position:absolute; inset:0; background: linear-gradient(to top, rgba(26,26,26,0.85), transparent);">
                                </div>
                                <div style="position:absolute; bottom:0; left:0; right:0; padding:20px;">
                                    <div
                                        style="color:white; font-family:'Playfair Display',serif; font-size:16px; font-weight:600;">
                                        {{ $cat->name }}</div>
                                    <div style="color: var(--pp-gold-light); font-size:12px;">
                                        {{ $cat->active_menu_items_count }} dishes</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MEET THE CHEFS -->
    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Behind Every Dish</span>
                <h2>Meet Our Master Chefs</h2>
                <div class="pp-divider"></div>
                <p>Our team of culinary artists bring decades of Italian cooking tradition to every plate.</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="pp-chef-card">
                        <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=300" class="pp-chef-avatar"
                            alt="Chef Marco Parmesano">
                        <h4>Marco Parmesano</h4>
                        <div class="pp-role">Executive Chef & Owner</div>
                        <p>Third-generation pasta maestro trained at Le Cordon Bleu Rome. Marco leads with a philosophy:
                            only three ingredients can save any dish — quality, patience, and love.</p>
                        <div style="margin-top: 12px; display: flex; gap: 8px; justify-content: center;">
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Rome
                                Trained</span>
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">30+
                                Years</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pp-chef-card">
                        <img src="https://images.unsplash.com/photo-1607631568010-a87245c0daf9?w=300" class="pp-chef-avatar"
                            alt="Chef Sofia Rossi">
                        <h4>Sofia Rossi</h4>
                        <div class="pp-role">Pastry & Dolci Chef</div>
                        <p>Sicilian-born dessert virtuoso. Sofia's tiramisu has been called "the finest in New York" by the
                            Times. She transforms simple ingredients into edible art.</p>
                        <div style="margin-top: 12px; display: flex; gap: 8px; justify-content: center;">
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Palermo
                                Born</span>
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Award
                                Winner</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pp-chef-card">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=300" class="pp-chef-avatar"
                            alt="Chef Luca Ferrante">
                        <h4>Luca Ferrante</h4>
                        <div class="pp-role">Pasta & Risotto Specialist</div>
                        <p>Born in Bologna, Luca grew up in a pasta factory. His handmade pappardelle and porcini risotto
                            are legendary. He rolls pasta by hand every single morning.</p>
                        <div style="margin-top: 12px; display: flex; gap: 8px; justify-content: center;">
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Bologna
                                Born</span>
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Hand-Roll
                                Expert</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pp-chef-card">
                        <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=300" class="pp-chef-avatar"
                            alt="Chef Giulia Romano">
                        <h4>Giulia Romano</h4>
                        <div class="pp-role">Wood-Fire & Pizza Chef</div>
                        <p>Neapolitan pizza certified by the AVPN association, Giulia's 900°F wood-fire oven skills produce
                            the most perfectly blistered Margherita in the five boroughs.</p>
                        <div style="margin-top: 12px; display: flex; gap: 8px; justify-content: center;">
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">AVPN
                                Certified</span>
                            <span
                                style="font-size: 11px; background: var(--pp-warm); padding: 4px 12px; border-radius: 20px; color: var(--pp-text-light); border: 1px solid var(--pp-border);">Naples
                                Trained</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AWARDS & RECOGNITION -->
    <section class="pp-section" style="background: var(--pp-dark);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow" style="color: var(--pp-gold);">Recognition</span>
                <h2 style="color:white;">Awards & Honours</h2>
                <div class="pp-divider"></div>
                <p style="color: rgba(255,255,255,0.6);">Four decades of passion recognized by the world's most prestigious
                    culinary institutions.</p>
            </div>
            <div class="row">
                @php
                    $awards = [
                        ['🏆', 'Michelin Bib Gourmand', '2019, 2021, 2023 — Michelin Guide NYC', 'Awarded three consecutive Bib Gourmand distinctions for exceptional quality at a fair price.'],
                        ['⭐', 'New York Times — 3 Stars', '2022 — The New York Times', 'Pete Wells called our Carbonara "a perfect expression of Roman culinary genius."'],
                        ['🍝', 'Best Italian NYC', '2018–2024 — Zagat Guide', 'Seven consecutive years ranked #1 Best Italian Restaurant in New York City by Zagat.'],
                        ['🌿', 'James Beard Semifinalist', '2023 — James Beard Foundation', 'Marco Parmesano shortlisted for Best Chef: New York City by the James Beard Foundation.'],
                        ['📜', 'AVPN Certification', '1995 — Associazione Verace Pizza', 'Proudly certified by the Naples-based association for our authentic Neapolitan pizza.'],
                        ['❤️', "Eater's NY Essentials", '2020, 2022, 2024 — Eater NY', 'Named an essential NYC restaurant — "A pilgrimage worth making from anywhere in the world."'],
                    ];
                @endphp
                @foreach($awards as $award)
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(201,169,110,0.2); border-radius: 14px; padding: 30px; height:100%; transition: all 0.3s;"
                            onmouseover="this.style.borderColor='var(--pp-gold)'; this.style.background='rgba(201,169,110,0.05)'"
                            onmouseout="this.style.borderColor='rgba(201,169,110,0.2)'; this.style.background='rgba(255,255,255,0.04)'">
                            <div style="font-size: 36px; margin-bottom: 15px;">{{ $award[0] }}</div>
                            <h5
                                style="color: white; font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 6px;">
                                {{ $award[1] }}</h5>
                            <div
                                style="color: var(--pp-gold); font-size: 13px; font-weight:600; margin-bottom: 12px; letter-spacing: 0.5px;">
                                {{ $award[2] }}</div>
                            <p style="color: rgba(255,255,255,0.5); font-size: 14px; line-height: 1.6; margin:0;">
                                {{ $award[3] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MENU TABS PREVIEW -->
    <section class="pp-section" style="background: var(--pp-warm);">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">A Taste of Italy</span>
                <h2>Browse Our Menu</h2>
                <div class="pp-divider"></div>
            </div>
            @php $cats = \App\Models\Category::active()->ordered()->with(['activeMenuItems' => fn($q) => $q->take(4)])->take(4)->get(); @endphp
            <ul class="pp-cat-tabs" id="homeCatTabs">
                @foreach($cats as $i => $cat)
                    <li><a href="#cat-{{ $cat->id }}" class="{{ $i == 0 ? 'active' : '' }}"
                            onclick="switchCat(event, 'cat-{{ $cat->id }}')">{{ $cat->name }}</a></li>
                @endforeach
            </ul>
            @foreach($cats as $i => $cat)
                <div id="cat-{{ $cat->id }}" class="pp-cat-panel" style="{{ $i != 0 ? 'display:none;' : '' }}">
                    <div class="row">
                        @foreach($cat->activeMenuItems as $item)
                            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                                <div class="pp-menu-card">
                                    <div class="pp-menu-card-img">
                                        @if($item->photo_path && str_starts_with($item->photo_path, 'http'))
                                            <img src="{{ $item->photo_path }}" alt="{{ $item->name }}" loading="lazy">
                                        @elseif($item->photo_path)
                                            <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}"
                                                loading="lazy">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400"
                                                alt="{{ $item->name }}" loading="lazy">
                                        @endif
                                    </div>
                                    <div class="pp-menu-card-body">
                                        <h5>{{ $item->name }}</h5>
                                        <p>{{ Str::limit($item->description, 65) }}</p>
                                        <div class="pp-menu-card-footer">
                                            <span class="pp-price">${{ number_format($item->price, 2) }}</span>
                                            <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-cart">
                                                @csrf
                                                <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                                <button type="submit" class="pp-add-btn">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="text-center mt-3">
                <a href="{{ route('menu') }}" class="pp-btn-primary">View Full Menu</a>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="pp-section" style="background: white;">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">What Our Guests Say</span>
                <h2>A Thousand Stories, One Table</h2>
                <div class="pp-divider"></div>
            </div>
            <div class="row">
                @foreach($reviews as $review)
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="pp-testimonial">
                            <div class="pp-stars">★★★★★</div>
                            <p>"{{ $review->comment }}"</p>
                            <div class="pp-testimonial-author">
                                <div
                                    style="width:44px; height:44px; border-radius:50%; background: linear-gradient(135deg, var(--pp-olive), var(--pp-gold)); display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:18px; font-family:'Playfair Display',serif; flex-shrink:0;">
                                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $review->user->name }}</strong><br>
                                    <span>Verified Guest</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- GALLERY STRIP -->
    <div style="display: flex; overflow: hidden; height: 250px;">
        @php
            $galleryImgs = [
                'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400',
                'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=400',
                'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=400',
                'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400',
                'https://images.unsplash.com/photo-1608897013039-887f21d8c804?w=400',
                'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400',
            ];
        @endphp
        @foreach($galleryImgs as $img)
            <div style="flex: 1; overflow: hidden; position: relative;">
                <img src="{{ $img }}" style="width:100%; height:100%; object-fit:cover; transition: transform 0.5s;"
                    onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
            </div>
        @endforeach
    </div>

    <!-- CONTACT / RESERVATION CTA -->
    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-right">
                    <span class="pp-eyebrow">Prenota</span>
                    <h2 style="font-size: 38px;">Come Dine With Us</h2>
                    <div class="pp-divider" style="margin-left:0;"></div>
                    <p style="color: var(--pp-text-light); font-size: 16px; line-height: 1.8;">Reserve your table and let us
                        take you on a culinary journey through Italy. Our warmth, our food, our story — all waiting for you
                        on Mulberry Street.</p>
                    <div class="mt-4" style="display:flex; gap: 20px; flex-wrap: wrap;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div
                                style="width:50px; height:50px; border-radius:50%; background:var(--pp-olive); display:flex; align-items:center; justify-content:center; color:white; font-size:22px;">
                                📞</div>
                            <div>
                                <div
                                    style="font-size:12px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px;">
                                    Reservations</div>
                                <div style="font-size:18px; font-weight:700; color:var(--pp-olive);">(212) 555-PASTA</div>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div
                                style="width:50px; height:50px; border-radius:50%; background:var(--pp-olive); display:flex; align-items:center; justify-content:center; color:white; font-size:22px;">
                                📍</div>
                            <div>
                                <div
                                    style="font-size:12px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px;">
                                    Address</div>
                                <div style="font-size:16px; font-weight:600; color:var(--pp-text);">247 Mulberry St, NYC
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="pp-btn-primary d-inline-block mt-4">Get In Touch</a>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=600" alt="Restaurant ambiance"
                        style="width:100%; border-radius:16px; box-shadow: 0 20px 50px rgba(0,0,0,0.12);">
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        function switchCat(e, panelId) {
            e.preventDefault();
            document.querySelectorAll('.pp-cat-panel').forEach(p => p.style.display = 'none');
            document.querySelectorAll('#homeCatTabs a').forEach(a => a.classList.remove('active'));
            document.getElementById(panelId).style.display = 'block';
            e.target.classList.add('active');
        }
    </script>
@endpush