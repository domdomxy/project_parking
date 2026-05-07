<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Parking') — ParkSmart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0d0f14;
            --surface: #161920;
            --surface2: #1e2230;
            --border: #2a2f3d;
            --accent: #f5c842;
            --accent2: #3b82f6;
            --danger: #ef4444;
            --success: #22c55e;
            --text: #e8eaf0;
            --muted: #6b7280;
            --radius: 10px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            top: 0; left: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-logo h1 {
            font-family: 'Space Mono', monospace;
            font-size: 18px;
            color: var(--accent);
            letter-spacing: -0.5px;
        }

        .sidebar-logo span {
            font-size: 11px;
            color: var(--muted);
            display: block;
            margin-top: 2px;
        }

        .nav-section {
            padding: 16px 12px 8px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--muted);
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin: 2px 8px;
            border-radius: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all .15s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: var(--surface2);
            color: var(--text);
        }

        .sidebar nav a.active { color: var(--accent); }

        .sidebar nav a .icon { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--muted);
        }

        .sidebar-footer a {
            color: var(--danger);
            text-decoration: none;
            font-weight: 500;
        }

        /* MAIN */
        .main {
            margin-left: 240px;
            flex: 1;
            padding: 32px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-header h2 {
            font-family: 'Space Mono', monospace;
            font-size: 22px;
            font-weight: 700;
        }

        /* CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            margin-bottom: 20px;
        }

        /* ALERTS */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3); color: var(--success); }
        .alert-danger  { background: rgba(239,68,68,.12);  border: 1px solid rgba(239,68,68,.3);  color: var(--danger); }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .15s;
        }

        .btn-primary  { background: var(--accent);  color: #000; }
        .btn-primary:hover  { background: #e6b800; }
        .btn-blue     { background: var(--accent2); color: #fff; }
        .btn-blue:hover     { background: #2563eb; }
        .btn-danger   { background: var(--danger);  color: #fff; }
        .btn-danger:hover   { background: #dc2626; }
        .btn-ghost    { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-ghost:hover    { background: var(--border); }
        .btn-sm       { padding: 5px 10px; font-size: 12px; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }

        th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            font-family: 'Space Mono', monospace;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid rgba(255,255,255,.04);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,.02); }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-green  { background: rgba(34,197,94,.15);  color: var(--success); }
        .badge-red    { background: rgba(239,68,68,.15);  color: var(--danger); }
        .badge-yellow { background: rgba(245,200,66,.15); color: var(--accent); }
        .badge-blue   { background: rgba(59,130,246,.15); color: var(--accent2); }

        /* FORMS */
        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 6px;
        }

        input, select {
            width: 100%;
            padding: 10px 14px;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            transition: border-color .15s;
        }

        input:focus, select:focus { border-color: var(--accent); }

        .invalid-feedback {
            color: var(--danger);
            font-size: 12px;
            margin-top: 4px;
        }

        /* GRID */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
        }

        .stat-card .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .stat-card .value {
            font-family: 'Space Mono', monospace;
            font-size: 32px;
            font-weight: 700;
        }

        .stat-card .value.accent { color: var(--accent); }
        .stat-card .value.green  { color: var(--success); }
        .stat-card .value.red    { color: var(--danger); }
        .stat-card .value.blue   { color: var(--accent2); }

        /* PAGINATION */
        .pagination { display: flex; gap: 4px; margin-top: 16px; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            color: var(--muted);
            border: 1px solid var(--border);
            background: var(--surface);
            text-decoration: none;
        }
        .pagination .active span { background: var(--accent); color: #000; border-color: var(--accent); }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <h1>🅿 ParkSmart</h1>
        <span>Gestion de Parking</span>
    </div>

    <div class="nav-section">Navigation</div>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">📊</span> Tableau de bord
        </a>
        <a href="{{ route('places.index') }}" class="{{ request()->routeIs('places.*') ? 'active' : '' }}">
            <span class="icon">🅿</span> Places
        </a>
        <a href="{{ route('vehicules.index') }}" class="{{ request()->routeIs('vehicules.*') ? 'active' : '' }}">
            <span class="icon">🚗</span> Véhicules
        </a>
        <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}">
            <span class="icon">🎫</span> Réservations
        </a>
    </nav>

    <div class="sidebar-footer">
        <span>{{ Auth::user()->name }}</span><br>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:6px;">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--danger);font-size:13px;font-weight:600;padding:0;">
                ⏻ Déconnexion
            </button>
        </form>
    </div>
</aside>

<main class="main">
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">✕ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>
