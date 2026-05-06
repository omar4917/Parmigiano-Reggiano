<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Parmesano Pasta</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        :root {
            --pp-olive: #2d4a22;
            --pp-gold: #c9a96e;
            --pp-dark: #1a1a1a;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: #f8f7f5;
        }

        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--pp-dark);
            position: fixed;
            top: 0;
            left: 0;
        }

        .admin-sidebar .logo {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-sidebar .logo .brand {
            font-family: 'Playfair Display', serif;
            color: var(--pp-gold);
            font-size: 22px;
            font-weight: 700;
        }

        .admin-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            padding: 13px 25px;
            font-size: 15px;
            transition: all 0.2s;
        }

        .admin-sidebar nav a:hover,
        .admin-sidebar nav a.active {
            background: rgba(201, 169, 110, 0.12);
            color: var(--pp-gold);
            border-left: 3px solid var(--pp-gold);
        }

        .admin-main {
            margin-left: 260px;
            padding: 30px;
        }

        .admin-topbar {
            background: white;
            border-radius: 12px;
            padding: 18px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            border: 1px solid #e8e6e0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: var(--pp-olive);
        }

        .admin-table {
            background: white;
            border-radius: 14px;
            padding: 25px;
            border: 1px solid #e8e6e0;
        }

        .btn-olive {
            background: var(--pp-olive);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-olive:hover {
            background: #1f3318;
            color: white;
        }

        .btn-gold {
            background: var(--pp-gold);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-preparing {
            background: #cce5ff;
            color: #004085;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="admin-sidebar">
        <div class="logo">
            <div class="brand">Parmesano ✦</div>
            <div
                style="color:rgba(255,255,255,0.4); font-size:11px; text-transform:uppercase; letter-spacing:2px; margin-top:4px;">
                Admin Panel</div>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">🛍
                Orders</a>
            <a href="{{ route('admin.items.index') }}"
                class="{{ request()->routeIs('admin.items*') ? 'active' : '' }}">🍝 Menu Items</a>
            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">📂 Categories</a>
            <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">⭐
                Reviews</a>
            <a href="{{ route('admin.settings') }}"
                class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">⚙️ Settings</a>
            <div style="border-top: 1px solid rgba(255,255,255,0.08); margin: 15px 0;"></div>
            <a href="{{ route('home') }}">🌐 View Site</a>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" style="width:100%; text-align:left; background:none; border:none;"
                    class="d-flex align-items-center gap-3 px-4 py-3"
                    style="color:rgba(255,255,255,0.65); font-size:15px; cursor:pointer;">🚪 Logout</button>
            </form>
        </nav>
    </div>
    <div class="admin-main">
        <div class="admin-topbar">
            <h5 style="margin:0; font-family:'Playfair Display',serif;">@yield('page-title', 'Dashboard')</h5>
            <div style="display:flex; align-items:center; gap:15px;">
                <div
                    style="width:36px; height:36px; background:var(--pp-olive); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <span style="font-weight:600;">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>