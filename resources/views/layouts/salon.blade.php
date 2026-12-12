<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Salon Booking')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:ital,wght@0,500;0,700;1,500;1,700&display=swap" rel="stylesheet">
    <style>
        /* ---------- Pink salon theme (shared by every page) ---------- */
        :root {
            --rose: #DD7089;
            --rose-dark: #D6567A;
            --rose-deep: #C0446A;
            --rose-soft: #FDE8EC;
            --rose-mid: #FBD3DC;
            --rose-line: #F8CCD6;
            --cream: #FFF8F6;
            --ink: #4A2630;
            --muted: #8A6A72;
            --sage: #8FAF9A;
            --bs-body-bg: var(--cream);
            --bs-body-color: var(--ink);
            --bs-border-color: var(--rose-line);
            --bs-link-color: var(--rose-dark);
            --bs-link-hover-color: var(--rose-deep);
        }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--ink);
            background-color: var(--cream);
            min-height: 100vh;
        }
        /* soft decorative waves in the corners */
        body::before {
            content: "";
            position: fixed; inset: 0; z-index: -1; pointer-events: none;
            background:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 200'%3E%3Cpath d='M0 200 L0 90 C70 80 130 150 240 170 C300 180 360 190 400 200 Z' fill='%23F9C3CF' fill-opacity='.55'/%3E%3Cpath d='M0 200 L0 140 C80 130 160 190 260 200 Z' fill='%23F4A6B7' fill-opacity='.5'/%3E%3C/svg%3E") left bottom / min(420px, 40vw) no-repeat,
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 160'%3E%3Cpath d='M300 0 L300 120 C240 130 190 70 120 40 C80 22 40 10 0 0 Z' fill='%23FBD3DC' fill-opacity='.45'/%3E%3C/svg%3E") right top / min(320px, 30vw) no-repeat,
                radial-gradient(circle at 100% 100%, #FDE8EC 0, transparent 35%);
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand { font-family: 'Playfair Display', Georgia, serif; }
        .text-muted { color: var(--muted) !important; }

        /* ---------- Navbar ---------- */
        .salon-nav { background: linear-gradient(90deg, #DA6C86 0%, #E27E95 100%); padding-top: .9rem; padding-bottom: .9rem; box-shadow: 0 4px 14px rgba(221,112,137,.25); }
        .salon-nav .navbar-brand { display: flex; align-items: center; gap: .6rem; font-style: italic; font-weight: 700; font-size: 1.9rem; color: #fff; line-height: 1; }
        .salon-nav .nav-link { color: rgba(255,255,255,.88); font-size: .95rem; letter-spacing: .03em; text-transform: uppercase; padding: .4rem .9rem; }
        .salon-nav .nav-link:hover { color: #fff; }
        .salon-nav .nav-link.active { color: #fff; font-weight: 700; box-shadow: inset 0 -2px 0 #fff; }
        @media (min-width: 768px) {
            .salon-nav .navbar-brand { padding-right: 1.5rem; margin-right: 1.5rem; border-right: 1px solid rgba(255,255,255,.65); }
        }
        .nav-user { display: flex; align-items: center; gap: .5rem; color: #fff; white-space: nowrap; font-size: .95rem; }
        .btn-logout { display: inline-flex; align-items: center; gap: .4rem; white-space: nowrap; color: #fff; border: 1.5px solid #fff; background: transparent; border-radius: 10px; padding: .35rem .9rem; }
        .btn-logout:hover { background: rgba(255,255,255,.18); color: #fff; }

        /* ---------- Page titles: bold serif with a pink bar ---------- */
        main h3 { font-weight: 700; font-size: 2.1rem; color: var(--ink); display: flex; align-items: center; }
        main h3::before { content: ""; display: inline-block; width: 6px; height: 2.4rem; border-radius: 4px; background: var(--rose); margin-right: .8rem; }

        /* ---------- Cards, tables ---------- */
        .card { border: 1px solid var(--rose-line); border-radius: 18px; background: #fff; box-shadow: 0 6px 18px rgba(221,112,137,.12); overflow: hidden; }
        .card-header { background: linear-gradient(90deg, #FDDDE4, #FDE8EC); border-bottom: 1px solid var(--rose-line); padding: .9rem 1.2rem; }
        .table { --bs-table-bg: transparent; --bs-table-hover-bg: var(--rose-soft); --bs-table-border-color: var(--rose-line); }
        .table thead th { background: #FDE3E9; color: var(--rose-dark); font-size: .85rem; letter-spacing: .1em; text-transform: uppercase; font-weight: 700; border-bottom: 1px solid var(--rose-line); padding: .85rem 1.1rem; }
        .table td { padding: .8rem 1.1rem; }

        /* ---------- Buttons ---------- */
        .btn { border-radius: 10px; }
        .btn-primary { --bs-btn-bg: var(--rose-dark); --bs-btn-border-color: var(--rose-dark); --bs-btn-color: #fff;
            --bs-btn-hover-bg: var(--rose-deep); --bs-btn-hover-border-color: var(--rose-deep); --bs-btn-hover-color: #fff;
            --bs-btn-active-bg: #A93A5E; --bs-btn-active-border-color: #A93A5E; --bs-btn-active-color: #fff;
            box-shadow: 0 3px 8px rgba(214,86,122,.3); }
        .btn-outline-primary { --bs-btn-color: var(--rose-dark); --bs-btn-border-color: var(--rose);
            --bs-btn-hover-bg: var(--rose-dark); --bs-btn-hover-border-color: var(--rose-dark); --bs-btn-hover-color: #fff;
            --bs-btn-active-bg: var(--rose-deep); --bs-btn-active-border-color: var(--rose-deep); --bs-btn-active-color: #fff; }
        .btn-success { --bs-btn-bg: var(--sage); --bs-btn-border-color: var(--sage); --bs-btn-color: #fff;
            --bs-btn-hover-bg: #7A9C86; --bs-btn-hover-border-color: #7A9C86; --bs-btn-hover-color: #fff; }
        .btn-secondary { --bs-btn-bg: #B58A96; --bs-btn-border-color: #B58A96; --bs-btn-color: #fff;
            --bs-btn-hover-bg: #A07683; --bs-btn-hover-border-color: #A07683; --bs-btn-hover-color: #fff; }
        .btn-outline-secondary { --bs-btn-color: var(--muted); --bs-btn-border-color: #E3C5CD;
            --bs-btn-hover-bg: #B58A96; --bs-btn-hover-border-color: #B58A96; --bs-btn-hover-color: #fff; }
        .btn-outline-danger { --bs-btn-color: #C0405A; --bs-btn-border-color: #EBA6B3;
            --bs-btn-hover-bg: #C0405A; --bs-btn-hover-border-color: #C0405A; --bs-btn-hover-color: #fff; }

        /* ---------- Forms ---------- */
        .form-label { font-size: .85rem; color: var(--muted); }
        .form-control, .form-select { border-color: var(--rose-line); border-radius: 10px; background-color: #fff; }
        .form-control:focus, .form-select:focus { border-color: var(--rose); box-shadow: 0 0 0 .25rem rgba(221,112,137,.25); }

        /* ---------- Status badges ---------- */
        .badge { font-weight: 500; padding: .45em .85em; border-radius: 999px; }
        .text-bg-warning { background-color: #FCE3D2 !important; color: #8A4B2A !important; }
        .text-bg-success { background-color: #DCEBE1 !important; color: #3C6A50 !important; }
        .text-bg-secondary { background-color: #F0E1E5 !important; color: #735660 !important; }

        /* ---------- Alerts, pagination ---------- */
        .alert-success { background: #EEF5F0; border-color: #CFE3D6; color: #3C6A50; border-radius: 12px; }
        .alert-danger { background: #FCEEEE; border-color: #F0C9C8; color: #9B3F3C; border-radius: 12px; }
        .page-link { color: var(--rose-dark); border-color: var(--rose-line); }
        .page-link:hover { color: var(--rose-deep); background: var(--rose-soft); }
        .page-item.active .page-link { background: var(--rose-dark); border-color: var(--rose-dark); color: #fff; }

        /* ---------- Dashboard ---------- */
        .stat-card { position: relative; overflow: hidden; height: 100%; padding: 1.1rem 1.2rem 1rem; border: 1px solid var(--rose-line); border-radius: 20px; background: linear-gradient(160deg, #fff 55%, #FEEFF2); box-shadow: 0 6px 18px rgba(221,112,137,.14); }
        .stat-card::after { content: ""; position: absolute; right: 0; bottom: 0; width: 72%; height: 58%; pointer-events: none;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 80' preserveAspectRatio='none'%3E%3Cpath d='M0 80 C60 72 110 20 200 8 L200 80 Z' fill='%23FBD9E0' fill-opacity='.75'/%3E%3C/svg%3E") right bottom / 100% 100% no-repeat; }
        .stat-top, .stat-value { position: relative; z-index: 1; }
        .stat-top { display: flex; align-items: center; gap: .8rem; }
        .stat-icon { flex: 0 0 auto; width: 54px; height: 54px; border-radius: 50%; background: var(--rose-mid); color: var(--rose-dark); display: grid; place-items: center; }
        .stat-label { color: var(--muted); font-size: .95rem; line-height: 1.2; }
        .stat-value { font-family: 'Playfair Display', Georgia, serif; font-weight: 700; font-size: 2.8rem; line-height: 1; margin-top: .6rem; padding-left: .2rem; color: var(--ink); }

        .schedule-title { display: flex; align-items: center; gap: .6rem; font-weight: 700; font-size: 1.2rem; font-family: 'DM Sans', sans-serif; color: var(--ink); }
        .schedule-title svg { color: var(--rose-dark); }
        .empty-state { text-align: center; padding: 2.2rem 1rem 2rem; }
        .empty-state .empty-text { display: flex; align-items: center; justify-content: center; gap: 1rem; color: var(--muted); font-size: 1.15rem; margin-top: .5rem; }
        .empty-state .empty-text::before, .empty-state .empty-text::after { content: ""; flex: 0 1 140px; height: 1px; background: var(--rose-line); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark salon-nav mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="rgba(255,255,255,.75)"><path d="M12 1.5l2.2 7.3 7.3 2.2-7.3 2.2L12 20.5l-2.2-7.3L2.5 11l7.3-2.2z"/></svg>
            Salon Booking
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">Appointments</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Clients</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
            </ul>
            <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center flex-nowrap gap-3 mt-2 mt-md-0">
                @csrf
                <span class="nav-user">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="8" r="4.2"/><path d="M3.5 21c0-4.6 3.8-7.5 8.5-7.5s8.5 2.9 8.5 7.5z"/></svg>
                    <span>{{ auth()->user()->name }}</span>
                </span>
                <button class="btn-logout">
                    Logout
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>