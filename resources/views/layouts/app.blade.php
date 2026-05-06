<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'Parmesano Pasta') | Authentic Italian Cuisine</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="Parmesano Pasta — Authentic Italian cuisine crafted with passion in the heart of Little Italy" />

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Lato:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/ionicons/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/flaticon/font/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --pp-dark: #1a1a1a;
            --pp-olive: #2d4a22;
            --pp-olive-light: #3d6b2e;
            --pp-gold: #c9a96e;
            --pp-gold-light: #e0c992;
            --pp-cream: #faf6f0;
            --pp-warm: #f5efe6;
            --pp-text: #2c2c2c;
            --pp-text-light: #6b6b6b;
            --pp-accent: #8b1a1a;
            --pp-border: #e5ddd0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif !important;
            background: var(--pp-cream) !important;
            color: var(--pp-text);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .heading,
        .pp-heading {
            font-family: 'Playfair Display', serif !important;
            font-weight: 600 !important;
        }

        /* ============================================
           TOP BAR 
        ============================================ */
        .pp-topbar {
            background: var(--pp-dark);
            padding: 8px 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 0.5px;
        }

        .pp-topbar a {
            color: var(--pp-gold);
            text-decoration: none;
        }

        .pp-topbar a:hover {
            color: var(--pp-gold-light);
        }

        /* ============================================
           NAVIGATION 
        ============================================ */
        .pp-navbar {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.06);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--pp-border);
        }

        .pp-navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .pp-logo {
            font-family: 'Playfair Display', serif !important;
            font-size: 32px;
            font-weight: 700;
            color: var(--pp-olive) !important;
            text-decoration: none !important;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .pp-logo span {
            color: var(--pp-gold);
            font-style: italic;
        }

        .pp-logo:hover {
            color: var(--pp-olive) !important;
            text-decoration: none !important;
        }

        .pp-nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pp-nav-links a {
            color: var(--pp-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            padding: 5px 0;
            transition: color 0.3s;
        }

        .pp-nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--pp-gold);
            transition: width 0.3s;
        }

        .pp-nav-links a:hover,
        .pp-nav-links a.active {
            color: var(--pp-olive);
        }

        .pp-nav-links a:hover::after,
        .pp-nav-links a.active::after {
            width: 100%;
        }

        .pp-nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .pp-cart-btn {
            position: relative;
            background: var(--pp-olive);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .pp-cart-btn:hover {
            background: var(--pp-olive-light);
            color: white;
            text-decoration: none;
        }

        .pp-cart-badge {
            background: var(--pp-gold);
            color: var(--pp-dark);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            position: absolute;
            top: -6px;
            right: -6px;
        }

        /* Mobile Toggle */
        .pp-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 28px;
            color: var(--pp-olive);
            cursor: pointer;
        }

        @media (max-width: 991px) {
            .pp-nav-links {
                display: none;
            }

            .pp-menu-toggle {
                display: block;
            }
        }

        /* ============================================
           HERO SECTION 
        ============================================ */
        .pp-hero {
            position: relative;
            height: 85vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d4a22 100%);
        }

        .pp-hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.3;
        }

        .pp-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(45, 74, 34, 0.9) 0%, rgba(26, 26, 26, 0.85) 100%);
        }

        .pp-hero-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 680px;
        }

        .pp-hero-badge {
            display: inline-block;
            background: rgba(201, 169, 110, 0.15);
            border: 1px solid rgba(201, 169, 110, 0.5);
            padding: 8px 22px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--pp-gold-light);
            margin-bottom: 25px;
        }

        .pp-hero h1 {
            font-size: 64px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 25px;
            font-family: 'Playfair Display', serif !important;
        }

        .pp-hero h1 em {
            color: var(--pp-gold-light);
            font-style: italic;
        }

        .pp-hero p {
            font-size: 18px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 35px;
        }

        .pp-btn-primary {
            display: inline-block;
            background: var(--pp-gold);
            color: var(--pp-dark) !important;
            padding: 15px 40px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none !important;
            transition: all 0.3s;
            border: 2px solid var(--pp-gold);
        }

        .pp-btn-primary:hover {
            background: transparent;
            color: var(--pp-gold) !important;
        }

        .pp-btn-outline {
            display: inline-block;
            background: transparent;
            color: white !important;
            padding: 15px 40px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none !important;
            transition: all 0.3s;
            border: 2px solid rgba(255, 255, 255, 0.4);
            margin-left: 15px;
        }

        .pp-btn-outline:hover {
            border-color: var(--pp-gold);
            color: var(--pp-gold) !important;
        }

        /* Hero Floating Stats */
        .pp-hero-stats {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 3;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .pp-hero-stats .container {
            display: flex;
            justify-content: center;
            gap: 80px;
            padding: 30px 0;
        }

        .pp-stat {
            text-align: center;
            color: white;
        }

        .pp-stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            color: var(--pp-gold-light);
            display: block;
            line-height: 1;
            margin-bottom: 5px;
        }

        .pp-stat-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255, 255, 255, 0.6);
        }

        /* ============================================
           SECTION STYLES 
        ============================================ */
        .pp-section {
            padding: 100px 0;
        }

        .pp-section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .pp-section-header .pp-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--pp-gold);
            margin-bottom: 15px;
        }

        .pp-section-header h2 {
            font-size: 44px;
            color: var(--pp-text);
            margin-bottom: 15px;
        }

        .pp-section-header p {
            font-size: 17px;
            color: var(--pp-text-light);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .pp-divider {
            width: 60px;
            height: 3px;
            background: var(--pp-gold);
            margin: 20px auto;
        }

        /* ============================================
           MENU ITEM CARDS 
        ============================================ */
        .pp-menu-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid var(--pp-border);
        }

        .pp-menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
            border-color: var(--pp-gold);
        }

        .pp-menu-card-img {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .pp-menu-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .pp-menu-card:hover .pp-menu-card-img img {
            transform: scale(1.08);
        }

        .pp-special-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--pp-accent);
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pp-menu-card-body {
            padding: 22px;
        }

        .pp-menu-card-body h5 {
            font-family: 'Playfair Display', serif !important;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--pp-text);
        }

        .pp-menu-card-body p {
            color: var(--pp-text-light);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
            min-height: 44px;
        }

        .pp-menu-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pp-price {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--pp-olive);
        }

        .pp-add-btn {
            background: var(--pp-olive);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pp-add-btn:hover {
            background: var(--pp-gold);
            color: var(--pp-dark);
        }

        /* ============================================
           CATEGORY TABS 
        ============================================ */
        .pp-cat-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 50px;
            list-style: none;
            padding: 0;
        }

        .pp-cat-tabs a {
            padding: 10px 25px;
            border-radius: 30px;
            background: white;
            color: var(--pp-text);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--pp-border);
            transition: all 0.3s;
        }

        .pp-cat-tabs a:hover,
        .pp-cat-tabs a.active {
            background: var(--pp-olive);
            color: white;
            border-color: var(--pp-olive);
        }

        /* ============================================
           CHEF CARDS 
        ============================================ */
        .pp-chef-card {
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: 16px;
            border: 1px solid var(--pp-border);
            transition: all 0.4s;
        }

        .pp-chef-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .pp-chef-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--pp-gold);
            margin-bottom: 20px;
        }

        .pp-chef-card h4 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .pp-chef-card .pp-role {
            color: var(--pp-gold);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .pp-chef-card p {
            color: var(--pp-text-light);
            font-size: 15px;
            margin-top: 15px;
            line-height: 1.6;
        }

        /* ============================================
           AWARDS SECTION 
        ============================================ */
        .pp-award-item {
            text-align: center;
            padding: 30px 20px;
        }

        .pp-award-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--pp-gold) 0%, var(--pp-gold-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
        }

        .pp-award-item h5 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .pp-award-item p {
            color: var(--pp-text-light);
            font-size: 14px;
        }

        /* ============================================
           TESTIMONIALS 
        ============================================ */
        .pp-testimonial {
            background: white;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid var(--pp-border);
            position: relative;
        }

        .pp-testimonial::before {
            content: '\201C';
            font-family: 'Playfair Display', serif;
            font-size: 80px;
            color: var(--pp-gold);
            opacity: 0.3;
            position: absolute;
            top: 10px;
            left: 25px;
            line-height: 1;
        }

        .pp-testimonial p {
            font-size: 16px;
            line-height: 1.8;
            color: var(--pp-text);
            margin-bottom: 20px;
            font-style: italic;
        }

        .pp-testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pp-testimonial-author strong {
            color: var(--pp-text);
            font-size: 15px;
        }

        .pp-testimonial-author span {
            color: var(--pp-gold);
            font-size: 13px;
        }

        .pp-stars {
            color: var(--pp-gold);
            font-size: 16px;
            margin-bottom: 15px;
        }

        /* ============================================
           STORY / ABOUT SPLIT 
        ============================================ */
        .pp-story-section {
            background: var(--pp-dark);
            color: white;
        }

        .pp-story-section h2 {
            color: white;
        }

        .pp-story-section p {
            color: rgba(255, 255, 255, 0.75);
        }

        .pp-story-section .pp-eyebrow {
            color: var(--pp-gold);
        }

        .pp-story-img {
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            min-height: 400px;
        }

        .pp-story-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ============================================
           SPECIALS BANNER 
        ============================================ */
        .pp-specials-banner {
            background: linear-gradient(135deg, var(--pp-olive) 0%, var(--pp-olive-light) 50%, var(--pp-olive) 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .pp-specials-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(201, 169, 110, 0.1);
        }

        .pp-specials-banner h2 {
            color: white;
            font-size: 38px;
        }

        .pp-specials-banner .pp-eyebrow {
            color: var(--pp-gold-light);
        }

        /* ============================================
           NEWSLETTER 
        ============================================ */
        .pp-newsletter {
            background: var(--pp-dark);
            padding: 80px 0;
            color: white;
        }

        .pp-newsletter h2 {
            color: white;
            font-size: 36px;
        }

        .pp-newsletter p {
            color: rgba(255, 255, 255, 0.7);
        }

        /* ============================================
           FOOTER 
        ============================================ */
        .pp-footer {
            background: #111;
            color: rgba(255, 255, 255, 0.7);
            padding: 80px 0 30px;
        }

        .pp-footer h4 {
            color: white;
            font-size: 20px;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
        }

        .pp-footer h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--pp-gold);
        }

        .pp-footer a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s;
        }

        .pp-footer a:hover {
            color: var(--pp-gold);
        }

        .pp-footer-links {
            list-style: none;
            padding: 0;
        }

        .pp-footer-links li {
            margin-bottom: 10px;
        }

        .pp-footer-links li a {
            font-size: 14px;
        }

        .pp-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 25px;
            margin-top: 50px;
            text-align: center;
            font-size: 13px;
        }

        .pp-footer-social {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .pp-footer-social a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.3s;
        }

        .pp-footer-social a:hover {
            background: var(--pp-gold);
            border-color: var(--pp-gold);
            color: var(--pp-dark);
        }

        /* ============================================
           HOW IT WORKS 
        ============================================ */
        .pp-step {
            text-align: center;
            padding: 30px 20px;
            position: relative;
        }

        .pp-step-number {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            background: var(--pp-olive);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
        }

        .pp-step h5 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .pp-step p {
            color: var(--pp-text-light);
            font-size: 14px;
            line-height: 1.6;
        }

        /* ============================================
           TOAST NOTIFICATIONS 
        ============================================ */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 10000;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: slideInRight 0.4s ease;
            max-width: 400px;
        }

        .toast-success {
            background: linear-gradient(135deg, var(--pp-olive) 0%, var(--pp-olive-light) 100%);
            color: white;
        }

        .toast-error {
            background: linear-gradient(135deg, #dc3545 0%, #ff6b6b 100%);
            color: white;
        }

        .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            flex-shrink: 0;
        }

        .toast-message {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
        }

        .toast-link {
            color: white;
            text-decoration: underline;
            font-weight: 600;
            white-space: nowrap;
        }

        .toast-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Cart Modal */
        .cart-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .cart-modal {
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 480px;
            width: 90%;
            position: relative;
            animation: slideUp 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .cart-modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #f0f0f0;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-modal-content {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .cart-modal-icon {
            width: 40px;
            height: 40px;
            background: var(--pp-olive);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .cart-modal-text {
            flex: 1;
        }

        .cart-modal-text p {
            margin: 0;
            font-size: 16px;
            color: #333;
        }

        .cart-modal-text .item-name {
            color: var(--pp-olive);
            font-weight: 600;
        }

        .cart-modal-info {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            padding: 10px 15px;
            background: var(--pp-warm);
            border-radius: 8px;
            font-size: 14px;
        }

        .cart-modal-actions {
            display: flex;
            gap: 12px;
        }

        .btn-modal {
            flex: 1;
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-view-cart {
            background: var(--pp-olive);
            color: white;
        }

        .btn-view-cart:hover {
            background: var(--pp-olive-light);
            color: white;
        }

        .btn-checkout {
            background: white;
            color: #333;
            border: 2px solid var(--pp-border);
        }

        .btn-checkout:hover {
            border-color: var(--pp-gold);
            color: var(--pp-olive);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* ============================================
           FLOATING CART 
        ============================================ */
        .floating-cart-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--pp-olive) 0%, var(--pp-olive-light) 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            cursor: pointer;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            box-shadow: 0 8px 30px rgba(45, 74, 34, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .floating-cart-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(45, 74, 34, 0.5);
            color: white;
            text-decoration: none;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--pp-gold);
            color: var(--pp-dark);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .cart-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* ============================================
           ITEM DETAIL PAGE 
        ============================================ */
        .pp-item-hero {
            background: var(--pp-warm);
            padding: 60px 0;
        }

        .pp-item-img {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .pp-item-img img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .pp-recipe-section {
            background: white;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid var(--pp-border);
            margin-top: 30px;
        }

        .pp-recipe-section h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--pp-olive);
        }

        .pp-ingredient-list {
            list-style: none;
            padding: 0;
        }

        .pp-ingredient-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--pp-border);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
        }

        .pp-ingredient-list li::before {
            content: '•';
            color: var(--pp-gold);
            font-size: 20px;
        }

        .pp-instructions ol {
            padding-left: 20px;
        }

        .pp-instructions li {
            padding: 8px 0;
            font-size: 15px;
            line-height: 1.7;
            color: var(--pp-text-light);
        }

        /* ============================================
           PAGE HEADERS 
        ============================================ */
        .pp-page-header {
            background: linear-gradient(135deg, var(--pp-olive) 0%, var(--pp-dark) 100%);
            padding: 80px 0 60px;
            text-align: center;
            color: white;
        }

        .pp-page-header h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .pp-page-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 17px;
        }

        .pp-breadcrumb {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            font-size: 14px;
        }

        .pp-breadcrumb a {
            color: var(--pp-gold);
            text-decoration: none;
        }

        .pp-breadcrumb span {
            color: rgba(255, 255, 255, 0.5);
        }

        /* ============================================
           RESPONSIVE OVERRIDES 
        ============================================ */
        @media (max-width: 768px) {
            .pp-hero h1 {
                font-size: 38px;
            }

            .pp-hero-stats .container {
                gap: 30px;
                flex-wrap: wrap;
            }

            .pp-section {
                padding: 60px 0;
            }

            .pp-section-header h2 {
                font-size: 32px;
            }
        }

        /* Override old theme styles */
        .site-header,
        .site-menu,
        .site-nav-toggle,
        .js-site-nav-toggle,
        .section-newsletter,
        .ftco-footer,
        #loader {
            display: none !important;
        }

        .main-wrap {
            padding: 0;
        }

        .cover_1 {
            display: none;
        }

        .section {
            padding: 0;
        }

        .bg-light {
            background: transparent !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Top Bar -->
    <div class="pp-topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span>📍 247 Mulberry Street, Little Italy, New York</span>
                    <span class="ml-4">📞 <a href="tel:+12125557278">(212) 555-PASTA</a></span>
                </div>
                <div class="col-md-6 text-right d-none d-md-block">
                    <span>🕐 Mon-Thu: 11:30AM–10PM | Fri-Sat: 11:30AM–11PM | Sun: 12PM–9PM</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="pp-navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="pp-logo">Parmesano<span>.</span></a>

            <ul class="pp-nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('menu') }}" class="{{ request()->routeIs('menu*') ? 'active' : '' }}">Menu</a>
                </li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Our
                        Story</a></li>
                <li><a href="{{ route('contact') }}"
                        class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
                @auth
                    @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                        <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @else
                        <li><a href="{{ route('user.dashboard') }}">My Account</a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>

            <div class="pp-nav-right">
                <a href="{{ route('cart') }}" class="pp-cart-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                    Cart
                    <span class="pp-cart-badge"
                        id="cartBadgeCount">{{ app(\App\Services\CartService::class)->getCount() }}</span>
                </a>
                <button class="pp-menu-toggle"
                    onclick="document.querySelector('.pp-nav-links').classList.toggle('show')">☰</button>
            </div>
        </div>
    </nav>

    <!-- Toast Notifications -->
    @if(session('success') || session('cart_added'))
        <div class="toast-notification toast-success" id="toastNotification">
            <span class="toast-icon">✓</span>
            <span class="toast-message">{{ session('success') ?: session('cart_added') . ' added to cart' }}</span>
            <a href="{{ route('cart') }}" class="toast-link">View Cart →</a>
            <button class="toast-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    @if(session('error'))
        <div class="toast-notification toast-error" id="toastNotification">
            <span class="toast-icon">!</span>
            <span class="toast-message">{{ session('error') }}</span>
            <button class="toast-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <div class="main-wrap">
        @yield('content')
    </div>

    <!-- Newsletter -->
    <div class="pp-newsletter">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 style="font-size: 32px;">Join La Famiglia</h2>
                    <p class="mb-0">Subscribe for exclusive recipes, seasonal specials, and a 10% welcome discount.</p>
                </div>
                <div class="col-md-6">
                    <form onsubmit="event.preventDefault(); alert('Benvenuto! You\'re now part of the family.');">
                        <div class="d-flex">
                            <input type="email" class="form-control" placeholder="Your email address"
                                style="height: 50px; border-radius: 6px 0 0 6px; border: none;">
                            <button type="submit"
                                style="height: 50px; border-radius: 0 6px 6px 0; background: var(--pp-gold); color: var(--pp-dark); border: none; padding: 0 30px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 13px; white-space: nowrap;">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="pp-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-5">
                    <a href="{{ route('home') }}" class="pp-logo"
                        style="font-size: 28px; display: inline-block; margin-bottom: 20px;">Parmesano<span>.</span></a>
                    <p style="line-height: 1.8;">Authentic Italian cuisine crafted with passion, tradition, and the
                        finest imported ingredients. Every dish tells a story of Italy.</p>
                    <div class="pp-footer-social">
                        <a href="#"><span class="fa fa-facebook"></span></a>
                        <a href="#"><span class="fa fa-instagram"></span></a>
                        <a href="#"><span class="fa fa-twitter"></span></a>
                        <a href="#"><span class="fa fa-tripadvisor"></span></a>
                    </div>
                </div>
                <div class="col-md-2 mb-5">
                    <h4>Quick Links</h4>
                    <ul class="pp-footer-links">
                        <li><a href="{{ route('menu') }}">Our Menu</a></li>
                        <li><a href="{{ route('about') }}">Our Story</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('cart') }}">Cart</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-5">
                    <h4>Hours</h4>
                    <p><strong>Lunch:</strong> 11:30 AM — 3:00 PM</p>
                    <p><strong>Dinner:</strong> 5:00 PM — 10:00 PM</p>
                    <p><strong>Fri & Sat:</strong> Until 11:00 PM</p>
                    <p><strong>Sunday Brunch:</strong> 10:00 AM — 3:00 PM</p>
                </div>
                <div class="col-md-3 mb-5">
                    <h4>Contact</h4>
                    <p>📍 247 Mulberry Street<br>Little Italy, New York<br>NY 10012</p>
                    <p>📞 (212) 555-PASTA</p>
                    <p>✉️ info@parmesanopasta.com</p>
                </div>
            </div>
            <div class="pp-footer-bottom">
                <p>&copy; {{ date('Y') }} Parmesano Pasta. All rights reserved. Made with ❤️ in Little Italy.</p>
            </div>
        </div>
    </footer>

    <!-- Floating Cart -->
    <a href="{{ route('cart') }}" class="floating-cart-btn">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
        </svg>
        <span class="cart-badge" id="cartBadgeCount2">{{ app(\App\Services\CartService::class)->getCount() }}</span>
        <span class="cart-label">CART</span>
    </a>

    <script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/aos.js') }}"></script>
    <script>AOS.init({ duration: 800, once: true });</script>

    <script>
        $(document).ready(function () {
            $(document).on('submit', 'form[action*="cart/add"]', function (e) {
                e.preventDefault();
                var form = $(this);
                var btn = form.find('button[type="submit"]');
                var originalText = btn.html();
                btn.html('Adding...').prop('disabled', true);
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (response) {
                        showCartModal(response.item_name, response.cart);
                        if (response.cart && response.cart.count !== undefined) {
                            $('#cartBadgeCount, #cartBadgeCount2').text(response.cart.count);
                        }
                        btn.html('✓ Added!');
                        setTimeout(function () { btn.html(originalText).prop('disabled', false); }, 1500);
                    },
                    error: function () {
                        btn.html(originalText).prop('disabled', false);
                        alert('Error adding to cart');
                    }
                });
            });

            function showCartModal(itemName, cart) {
                $('.cart-modal-overlay').remove();
                var modal = $('<div class="cart-modal-overlay" onclick="if(event.target===this)$(this).remove()">' +
                    '<div class="cart-modal">' +
                    '<button class="cart-modal-close" onclick="$(this).closest(\'.cart-modal-overlay\').remove()">×</button>' +
                    '<div class="cart-modal-content">' +
                    '<div class="cart-modal-icon">✓</div>' +
                    '<div class="cart-modal-text">' +
                    '<p>Added <span class="item-name">' + itemName + '</span> to your cart!</p>' +
                    '<div class="cart-modal-info">' +
                    '<div><span>Items:</span> <strong>' + cart.count + '</strong></div>' +
                    '<div><span>Total:</span> <strong>$' + Math.round(cart.subtotal) + '</strong></div>' +
                    '</div>' +
                    '</div>' +
                    '</div>' +
                    '<div class="cart-modal-actions">' +
                    '<a href="{{ route("cart") }}" class="btn-modal btn-view-cart">View Cart</a>' +
                    '<a href="{{ route("checkout") }}" class="btn-modal btn-checkout">Checkout</a>' +
                    '</div>' +
                    '</div>' +
                    '</div>');
                $('body').append(modal);
            }

            var existingToast = document.getElementById('toastNotification');
            if (existingToast) {
                setTimeout(function () {
                    existingToast.style.opacity = '0';
                    existingToast.style.transform = 'translateX(100%)';
                    setTimeout(function () { existingToast.remove(); }, 300);
                }, 4000);
            }
        });
    </script>

    @stack('scripts')
    @include('public.partials.item_modal')
</body>

</html>