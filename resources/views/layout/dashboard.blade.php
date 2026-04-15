<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        :root {
            --bg: #f8fafc;
            --card: rgba(255, 255, 255, 0.9);
            --border: rgba(226, 232, 240, 0.8);
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-soft: #dbeafe;
            --danger: #dc2626;
            --success: #16a34a;
            --warning: #ca8a04;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.08), transparent 35%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.08), transparent 30%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ───────── NAVBAR ───────── */
        nav {
            position: sticky;
            top: 0;
            z-index: 999;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.75);
            border-bottom: 1px solid rgba(226, 232, 240, 0.7);
            padding: 0 32px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: var(--text);
        }

        .nav-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .role-badge {
            margin-left: 12px;
            padding: 5px 10px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 11px;
            font-weight: 600;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            position: relative;
            padding: 10px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(241, 245, 249, 0.9);
            color: var(--text);
        }

        .nav-link.active {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary);
            font-weight: 600;
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: var(--border);
            margin: 0 4px;
        }

        .nav-link.logout {
            color: var(--danger);
            border: 1px solid rgba(220, 38, 38, 0.15);
            background: rgba(254, 242, 242, 0.6);
        }

        .nav-link.logout:hover {
            background: rgba(254, 226, 226, 0.9);
        }

        /* ───────── MAIN ───────── */
        main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 36px 28px;
        }

        /* ───────── ALERT ───────── */
        .alert-success,
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 500;
            box-shadow: var(--shadow);
        }

        .alert-success {
            background: rgba(240, 253, 244, 0.95);
            border: 1px solid rgba(187, 247, 208, 0.8);
            color: var(--success);
        }

        .alert-error {
            background: rgba(254, 242, 242, 0.95);
            border: 1px solid rgba(254, 202, 202, 0.8);
            color: var(--danger);
        }

        /* ───────── PAGE HEADER ───────── */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ───────── CARD ───────── */
        .card {
            background: var(--card);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(241, 245, 249, 0.9);
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
        }

        /* ───────── FORM ───────── */
        form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        label {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        select,
        input[type="date"],
        input[type="text"],
        input[type="email"],
        input[type="number"] {
            height: 44px;
            padding: 0 14px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            color: var(--text);
            outline: none;
            transition: all 0.2s ease;
        }

        select:focus,
        input:focus {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
        }

        button {
            height: 44px;
            padding: 0 18px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.18);
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.25);
        }

        button.btn-secondary {
            background: rgba(248, 250, 252, 0.9);
            color: #334155;
            border: 1px solid var(--border);
            box-shadow: none;
        }

        button.btn-secondary:hover {
            background: rgba(241, 245, 249, 1);
        }

        /* ───────── TABLE ───────── */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 18px;
            border: 1px solid rgba(241, 245, 249, 0.8);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            background: white;
        }

        th {
            background: #f8fafc;
            text-align: left;
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 16px;
            font-size: 13px;
            color: #1e293b;
            border-bottom: 1px solid #f8fafc;
        }

        tbody tr {
            transition: background 0.15s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ───────── BADGE ───────── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(220, 252, 231, 0.9);
            color: var(--success);
        }

        .badge-danger {
            background: rgba(254, 226, 226, 0.9);
            color: var(--danger);
        }

        .badge-warning {
            background: rgba(254, 249, 195, 0.9);
            color: var(--warning);
        }

        /* ───────── EMPTY STATE ───────── */
        .empty {
            padding: 60px 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        /* ───────── RESPONSIVE ───────── */
        @media (max-width: 900px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
                height: auto;
                padding: 18px 20px;
                gap: 16px;
            }

            .nav-links {
                width: 100%;
                flex-wrap: wrap;
            }

            main {
                padding: 24px 18px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                font-size: 24px;
            }

            .card {
                padding: 20px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('dashboard') }}" class="nav-brand">
            <div class="nav-brand-icon">✈</div>

            <div class="brand-text">
                <div class="brand-title">
                    AirTicket
                    @auth
                        <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                    @endauth
                </div>
                <div class="brand-subtitle">Flight Booking Dashboard</div>
            </div>
        </a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('schedule.index') }}"
                        class="nav-link {{ request()->routeIs('schedule.*') ? 'active' : '' }}">
                        Manage Schedules
                    </a>

                    <a href="{{ route('user.index') }}"
                        class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                        Manage Users
                    </a>
                @endif

                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('customer.history.index') }}"
                        class="nav-link {{ request()->routeIs('customer.history.*') ? 'active' : '' }}">
                        History
                    </a>
                @endif

                <div class="nav-divider"></div>

                <a href="{{ route('logout') }}" class="nav-link logout">
                    Logout
                </a>
            @endauth
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="alert-success">
                ✔ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                ✖ {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>