<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UCC IT Department Portal')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/ucc-logo.jpg') }}">
    @PwaHead
    <style>
        :root {
            --primary: #163254;
            --primary-dark: #0e223b;
            --accent: #0d9488;
            --accent-hover: #0f766e;
            --bg: #eef3f8;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #cbd5e1;
            --danger: #dc2626;
        }

        * { box-sizing: border-box; }

        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            line-height: 1.6;
            color: var(--text);
            background: var(--bg);
        }

        body {
            padding-bottom: 5rem;
        }

        svg { max-width: 24px; max-height: 24px; }

        /* Full-Width Header with Larger UCC Logo */
        header {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 1rem 2rem;
            display: grid;
            grid-template-columns: 120px 1fr 120px;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        header .logo-link {
            display: flex;
            align-items: center;
        }

        header img.site-logo {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            object-fit: contain;
            background: white;
            padding: 10px;
        }

        header h1 {
            margin: 0;
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* Full-Width Navigation Bar with Large Bold Links */
        nav {
            width: 100%;
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: 0.9rem 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem 1.5rem;
        }

        nav a, nav button.nav-logout {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.18rem;
            text-decoration: none;
            padding: 0.65rem 1.3rem;
            border-radius: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        nav a:hover, nav a.active {
            background-color: var(--primary);
            color: #ffffff;
        }

        nav button.nav-logout {
            color: var(--danger);
        }

        nav button.nav-logout:hover {
            background-color: var(--danger);
            color: #ffffff;
        }

        /* Centered Responsive Main Container */
        main {
            width: 92%;
            max-width: 1450px;
            margin: 2rem auto;
            padding: 0;
        }

        .card {
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.75rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
            margin-bottom: 1.5rem;
        }

        .grid-cards {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--card);
            border: 1px solid var(--border);
            border-top: 5px solid var(--primary);
            border-radius: 10px;
            padding: 1.65rem;
            text-decoration: none;
            color: var(--text);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(22, 50, 84, 0.14);
            border-top-color: var(--accent);
        }

        .feature-card h3 {
            margin: 0 0 0.5rem 0;
            color: var(--primary);
            font-size: 1.35rem;
        }

        .feature-card p {
            margin: 0 0 1.25rem 0;
            color: var(--muted);
            font-size: 1.05rem;
        }

        .feature-card span.card-link {
            display: inline-block;
            align-self: flex-start;
            background: #e6f4f1;
            color: var(--accent-hover);
            padding: 0.55rem 1rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1.08rem;
            transition: background 0.2s, color 0.2s;
        }

        .feature-card:hover span.card-link {
            background: var(--accent);
            color: #ffffff;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.4rem;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 1.05rem;
            transition: background 0.2s;
        }

        .btn:hover { background: var(--primary-dark); }
        .btn-accent { background: var(--accent); }
        .btn-accent:hover { background: var(--accent-hover); }
        .btn-danger { background: var(--danger); padding: 0.45rem 0.9rem; font-size: 0.9rem; }
        .btn-sm { padding: 0.45rem 0.9rem; font-size: 0.9rem; }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            background: var(--card);
            border: 1px solid #94a3b8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 1rem;
        }

        th {
            background: var(--primary);
            color: #ffffff;
            font-weight: 700;
            padding: 0.85rem 1rem;
            border: 1px solid #2b4c77;
        }

        td {
            padding: 0.85rem 1rem;
            border: 1px solid var(--border);
            vertical-align: middle;
            background: #ffffff;
        }

        tr:hover td { background: #f1f5f9; }

        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 700; margin-bottom: 0.35rem; color: var(--primary); font-size: 1.05rem; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="file"], textarea {
            width: 100%;
            padding: 0.7rem 0.9rem;
            border: 1px solid #94a3b8;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 0.85rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .email-fab {
            position: fixed;
            right: 1.75rem;
            bottom: 1.75rem;
            padding: 0.95rem 1.45rem;
            border-radius: 999px;
            color: white;
            font-weight: 700;
            font-size: 1.08rem;
            background: var(--accent);
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: background 0.2s, transform 0.2s;
            z-index: 20;
        }

        .email-fab:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            header {
                grid-template-columns: 75px 1fr 10px;
                padding: 0.75rem 1rem;
            }
            header img.site-logo {
                width: 65px;
                height: 65px;
                padding: 6px;
            }
            header h1 {
                font-size: 1.35rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ url('/') }}" class="logo-link">
            <img src="{{ asset('images/ucc-logo.jpg') }}" alt="UCC IT Department Portal Logo" class="site-logo">
        </a>
        <h1>@yield('header-title', 'UCC IT Department Portal')</h1>
        <div></div>
    </header>

        <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
        <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">Staff</a>
        <a href="{{ route('admissions') }}" class="{{ request()->routeIs('admissions') ? 'active' : '' }}">Admissions</a>
        <a href="{{ route('social-media') }}" class="{{ request()->routeIs('social-media') ? 'active' : '' }}">Social Media</a>
        <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact</a>

        @auth
            @can('manage-portal')
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.courses.index') }}" class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Manage Courses</a>
                <a href="{{ route('admin.staff.index') }}" class="{{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">Manage Staff</a>
                <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">Messages</a>
            @endcan

            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                @csrf
                <button type="submit" class="nav-logout">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Admin Login</a>
        @endauth
    </nav>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <a href="mailto:donna.lbrown@myschool.edu.jm?subject=IT%20Department%20Inquiry" class="email-fab">&#9993; Email HOD</a>
    @RegisterServiceWorkerScript
</body>
</html>


