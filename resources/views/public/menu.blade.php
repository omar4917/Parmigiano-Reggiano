@extends('layouts.app')
@section('title', 'Our Menu — Parmesano Pasta')

@section('content')
    <div class="pp-page-header">
        <h1>La Nostra Carta</h1>
        <p>Authentically Italian. Passionately prepared. Every single day.</p>
        <div class="pp-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/ Menu</span>
        </div>
    </div>

    <section class="pp-section" style="background: var(--pp-cream);">
        <div class="container">
            <ul class="pp-cat-tabs">
                <li><a href="#" class="active {{ !request('category') ? 'active' : '' }}"
                        onclick="filterMenu(event, '')">All Dishes</a></li>
                @foreach($categories as $cat)
                    <li><a href="#" onclick="filterMenu(event, '{{ $cat->id }}')"
                            class="{{ request('category') == $cat->id ? 'active' : '' }}">{{ $cat->name }}</a></li>
                @endforeach
            </ul>

            <div class="row" id="menuGrid">
                @foreach($menuItems as $item)
                    <div class="col-md-6 col-lg-4 mb-4 menu-item-card" data-category="{{ $item->category_id }}"
                        data-aos="fade-up">
                        <div class="pp-menu-card" style="height:100%;">
                            <div class="pp-menu-card-img">
                                @if($item->photo_path && str_starts_with($item->photo_path, 'http'))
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
                                <a href="{{ route('item.show', $item) }}"
                                    style="position:absolute; bottom:10px; right:10px; background: rgba(255,255,255,0.9); color: var(--pp-olive); font-size:12px; font-weight:700; padding:6px 12px; border-radius:20px; text-decoration:none; text-transform:uppercase; letter-spacing:1px;">View
                                    Recipe</a>
                            </div>
                            <div class="pp-menu-card-body">
                                <div
                                    style="font-size: 12px; color: var(--pp-gold); font-weight:600; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:5px;">
                                    {{ $item->category->name ?? '' }}</div>
                                <h5>{{ $item->name }}</h5>
                                <p>{{ Str::limit($item->description, 90) }}</p>
                                <div class="pp-menu-card-footer">
                                    <div>
                                        <span class="pp-price">${{ number_format($item->price, 2) }}</span>
                                        @if($item->discount_price)
                                            <span
                                                style="text-decoration:line-through; color:var(--pp-text-light); font-size:14px; margin-left:6px;">${{ number_format($item->price, 2) }}</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-cart">
                                        @csrf
                                        <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                        <button type="submit" class="pp-add-btn" title="Add to cart">+</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function filterMenu(e, catId) {
            e.preventDefault();
            document.querySelectorAll('.pp-cat-tabs a').forEach(a => a.classList.remove('active'));
            e.target.classList.add('active');
            document.querySelectorAll('.menu-item-card').forEach(card => {
                if (!catId || card.dataset.category == catId) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
@endpush