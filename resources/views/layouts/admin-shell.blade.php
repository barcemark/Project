<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Redlion Developments Inc.</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, sans-serif; color: #171717; background: #f5f6fb; transition: background .25s ease, color .25s ease; }
        body.dark-mode { color: #f1f5f9; background: #101827; }
        .page { min-height: 100vh; display: grid; grid-template-columns: 230px 1fr; gap: 18px; padding: 4px; }
        .sidebar { position: sticky; top: 4px; height: calc(100vh - 8px); padding: 18px 16px; border-radius: 0 16px 16px 0; background: #fff; box-shadow: 0 18px 45px rgba(15,23,42,.07); }
        .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 26px; }
        .brand img { width: 48px; height: 48px; object-fit: cover; border-radius: 12px; }
        .brand strong { display: block; color: #d00000; font-size: 18px; line-height: 1; font-weight: 900; }
        .brand span { display: block; margin-top: 4px; color: #d00000; font-size: 11px; font-weight: 800; }
        .nav { display: grid; gap: 9px; }
        .nav a { display: flex; align-items: center; gap: 12px; min-height: 43px; padding: 0 14px; border-radius: 9px; color: #353b45; text-decoration: none; font-size: 14px; font-weight: 700; }
        .nav a span { width: 20px; font-size: 17px; line-height: 1; text-align: center; }
        .nav a.active { color: #fff; background: linear-gradient(135deg,#e00000,#b90000); box-shadow: 0 12px 22px rgba(208,0,0,.28); }
        .main { padding: 0 0 18px; overflow: hidden; }
        .topbar { min-height: 76px; padding: 16px 20px; border-radius: 0 0 18px 18px; background: rgba(255,255,255,.9); backdrop-filter: blur(16px); display: flex; align-items: center; gap: 18px; box-shadow: 0 18px 45px rgba(15,23,42,.06); }
        .search { width: min(360px, 38vw); height: 48px; display: flex; align-items: center; gap: 10px; padding: 0 16px; border: 1px solid #e4e7ef; border-radius: 24px; background: #fff; color: #687080; font-size: 13px; }
        .top-actions { margin-left: auto; display: flex; align-items: center; gap: 14px; }
        .icon-btn { width: 44px; height: 44px; border: 0; border-radius: 50%; background: #fff; color: #202632; font-size: 20px; font-weight: 800; box-shadow: 0 8px 18px rgba(15,23,42,.07); cursor: pointer; }
        .notification-menu { position: relative; }
        .notification-badge { position: absolute; top: -3px; right: -3px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 999px; display: grid; place-items: center; background: #dc2626; color: #fff; border: 2px solid #fff; font-size: 11px; font-weight: 900; }
        .notification-dropdown { position: absolute; top: calc(100% + 12px); right: 0; z-index: 20; width: 340px; max-width: calc(100vw - 28px); padding: 12px; border: 1px solid #e2e6ef; border-radius: 16px; background: #fff; box-shadow: 0 18px 45px rgba(15,23,42,.14); display: none; }
        .notification-dropdown.open { display: block; }
        .notification-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; font-size: 13px; font-weight: 900; color: #111827; }
        .notification-heading a { color: #dc2626; text-decoration: none; font-size: 12px; }
        .notification-item { display: block; padding: 11px 12px; border-radius: 12px; color: #334155; text-decoration: none; }
        .notification-item:hover { background: #fff1f2; }
        .notification-item strong { display: block; color: #111827; font-size: 13px; }
        .notification-item span { display: block; margin-top: 4px; color: #64748b; font-size: 12px; line-height: 1.4; }
        .notification-read-form { margin: 6px 0 10px; padding: 0 12px; }
        .notification-read-form button { min-height: 30px; border: 0; border-radius: 999px; background: #111827; color: #fff; padding: 0 10px; font-size: 11px; font-weight: 900; cursor: pointer; }
        .notification-empty { padding: 12px; color: #64748b; font-size: 13px; }
        .dark-toggle { background: #111827; color: #facc15; }
        .settings-menu { position: relative; }
        .settings-dropdown { position: absolute; top: calc(100% + 12px); right: 0; z-index: 20; width: 220px; padding: 10px; border: 1px solid #e2e6ef; border-radius: 16px; background: #fff; box-shadow: 0 18px 45px rgba(15,23,42,.14); display: none; }
        .settings-dropdown.open { display: block; }
        .settings-dropdown a,
        .settings-dropdown button { width: 100%; min-height: 44px; display: flex; align-items: center; gap: 10px; border: 0; border-radius: 11px; background: transparent; color: #353b45; padding: 0 12px; font: inherit; font-size: 14px; font-weight: 700; text-align: left; text-decoration: none; cursor: pointer; }
        .settings-dropdown a:hover,
        .settings-dropdown button:hover { background: #fff1f2; color: #d00000; }
        .avatar { width: 44px; height: 44px; border-radius: 50%; padding: 3px; background: linear-gradient(135deg, #facc15, #dc2626); flex: 0 0 auto; }
        .avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 2px solid #fff; display: block; }
        .content { padding: 26px 22px 0; }
        .title-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
        h1,
        .page-heading { margin: 0; font-size: 29px; font-weight: 900; }
        .pill { height: 44px; border: 1px solid #e2e6ef; border-radius: 999px; background: #fff; color: #3f4652; padding: 0 18px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 9px; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .card { border-radius: 12px; background: #fff; padding: 14px; box-shadow: 0 10px 24px rgba(15,23,42,.055); }
        .card-icon { width: 30px; height: 30px; border-radius: 8px; display: grid; place-items: center; margin-bottom: 8px; background: linear-gradient(135deg, #fee2e2, #fef3c7); color: #b91c1c; font-size: 15px; font-weight: 900; box-shadow: 0 6px 14px rgba(220,38,38,.10); }
        .card h2 { margin: 0 0 6px; font-size: 15px; font-weight: 900; }
        .card p { margin: 0; color: #667085; line-height: 1.45; font-size: 12px; }
        .metric { font-size: 24px; font-weight: 900; color: #d00000; margin-bottom: 4px; }
        .table { width: 100%; border-collapse: collapse; overflow: hidden; border-radius: 16px; background: #fff; box-shadow: 0 16px 35px rgba(15,23,42,.06); }
        .table th,
        .table td { padding: 16px 18px; border-bottom: 1px solid #eef2f7; text-align: left; font-size: 14px; }
        .table th { color: #475569; background: #fafbfe; font-weight: 900; }
        .status { display: inline-flex; align-items: center; min-height: 30px; padding: 0 11px; border-radius: 999px; background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 900; }
        .danger { background: #fee2e2; color: #b91c1c; }
        .warning { background: #fef3c7; color: #b45309; }
        body.dark-mode .sidebar,
        body.dark-mode .topbar,
        body.dark-mode .card,
        body.dark-mode .table,
        body.dark-mode .search,
        body.dark-mode .pill,
        body.dark-mode .icon-btn {
            background: #1b2638;
            color: #f1f5f9;
            border-color: #334155;
            box-shadow: 0 18px 45px rgba(0,0,0,.25);
        }
        body.dark-mode .nav a,
        body.dark-mode .search,
        body.dark-mode .pill,
        body.dark-mode .card p,
        body.dark-mode .table td {
            color: #d5deea;
        }
        body.dark-mode h1,
        body.dark-mode .page-heading,
        body.dark-mode .card h2 {
            color: #ffffff;
        }
        body.dark-mode .table th {
            background: #223047;
            color: #ffffff;
        }
        body.dark-mode .table th,
        body.dark-mode .table td {
            border-bottom-color: #334155;
        }
        body.dark-mode .metric {
            color: #5eead4;
        }
        body.dark-mode .card-icon {
            background: linear-gradient(135deg, rgba(250,204,21,.2), rgba(220,38,38,.24));
            color: #facc15;
            box-shadow: 0 14px 28px rgba(0,0,0,.22);
        }
        body.dark-mode .table td {
            color: #e2e8f0;
        }
        body.dark-mode .dark-toggle {
            background: #f8fafc;
            color: #111827;
        }
        body.dark-mode .settings-dropdown {
            background: #1b2638;
            border-color: #334155;
            box-shadow: 0 18px 45px rgba(0,0,0,.32);
        }
        body.dark-mode .notification-dropdown {
            background: #1b2638;
            border-color: #334155;
            box-shadow: 0 18px 45px rgba(0,0,0,.32);
        }
        body.dark-mode .notification-heading,
        body.dark-mode .notification-item strong {
            color: #f8fafc;
        }
        body.dark-mode .notification-item,
        body.dark-mode .notification-item span,
        body.dark-mode .notification-empty {
            color: #cbd5e1;
        }
        body.dark-mode .notification-item:hover {
            background: #2b3a52;
        }
        body.dark-mode .settings-dropdown a,
        body.dark-mode .settings-dropdown button {
            color: #f1f5f9;
        }
        body.dark-mode .settings-dropdown a:hover,
        body.dark-mode .settings-dropdown button:hover {
            background: #2b3a52;
            color: #fecaca;
        }
        @media (max-width: 900px) {
            .page { grid-template-columns: 1fr; padding: 0; }
            .sidebar { position: static; height: auto; border-radius: 0 0 18px 18px; }
            .nav,
            .grid { grid-template-columns: 1fr; }
            .topbar,
            .title-row { flex-wrap: wrap; }
            .search { width: 100%; order: 3; }
        }
    </style>
</head>
<body>
    <div class="page">
        <aside class="sidebar">
            <div class="brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Logo">
                <div><strong>REDLION</strong><span>DEVELOPMENTS INC.</span></div>
            </div>
            <nav class="nav">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>&#9635;</span> Dashboard</a>
                <a class="{{ request()->routeIs('property') ? 'active' : '' }}" href="{{ route('property') }}"><span>&#8962;</span> Property</a>
                <a class="{{ request()->routeIs('management') ? 'active' : '' }}" href="{{ route('management') }}"><span>&#9638;</span> Management</a>
                <a class="{{ request()->routeIs('analytics') ? 'active' : '' }}" href="{{ route('analytics') }}"><span>&#9639;</span> Analytics</a>
                <a class="{{ request()->routeIs('transaction') ? 'active' : '' }}" href="{{ route('transaction') }}"><span>&#8596;</span> Transaction</a>
                <a class="{{ request()->routeIs('cashflow') ? 'active' : '' }}" href="{{ route('cashflow') }}"><span>&#9636;</span> Cashflow</a>
                <a class="{{ request()->routeIs('customer') ? 'active' : '' }}" href="{{ route('customer') }}"><span>&#9775;</span> Customer</a>
                <a class="{{ request()->routeIs('message') ? 'active' : '' }}" href="{{ route('message') }}"><span>&#9993;</span> Message</a>
            </nav>
        </aside>
        <main class="main">
            <header class="topbar">
                <div class="top-actions">
                    <div class="notification-menu">
                        <button id="notificationToggle" class="icon-btn" type="button" title="Notifications" aria-expanded="false">
                            &#128276;
                            @if (($inquiryCount + $billCount) > 0)
                                <span class="notification-badge">{{ $inquiryCount + $billCount }}</span>
                            @endif
                        </button>
                        <div id="notificationDropdown" class="notification-dropdown">
                            <div class="notification-heading">
                                <span>Inquiry Messages</span>
                                <a href="{{ route('message') }}">Open inbox</a>
                            </div>
                            @forelse ($latestInquiries as $inquiry)
                                <a class="notification-item" href="{{ route('message') }}">
                                    <strong>{{ $inquiry->name }} - {{ $inquiry->property_interest }}</strong>
                                    <span>{{ \Illuminate\Support\Str::limit($inquiry->message ?: 'New website inquiry', 72) }}</span>
                                </a>
                                @if ($inquiry->status !== 'read')
                                    <form class="notification-read-form" method="POST" action="{{ route('inquiries.read', $inquiry) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Mark message read</button>
                                    </form>
                                @endif
                            @empty
                                <div class="notification-empty">No inquiry notifications.</div>
                            @endforelse

                            <div class="notification-heading" style="margin-top:10px;">
                                <span>Transaction Bills</span>
                                <a href="{{ route('transaction') }}">Open bills</a>
                            </div>
                            @forelse ($latestBills as $bill)
                                <a class="notification-item" href="{{ route('transaction') }}">
                                    <strong>{{ $bill->reference }} - &#8369;{{ number_format((float) $bill->amount, 2) }}</strong>
                                    <span>{{ $bill->client_name }} / {{ ucfirst($bill->status) }} bill notification</span>
                                </a>
                                @if (!$bill->read_at)
                                    <form class="notification-read-form" method="POST" action="{{ route('transaction-notifications.read', $bill) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit">Mark bill read</button>
                                    </form>
                                @endif
                            @empty
                                <div class="notification-empty">No transaction bill notifications.</div>
                            @endforelse
                        </div>
                    </div>
                    <button id="darkModeToggle" class="icon-btn dark-toggle" type="button" title="Dark mode">&#9790;</button>
                    <div class="settings-menu">
                        <button id="settingsToggle" class="icon-btn" type="button" title="Settings" aria-expanded="false">&#9881;</button>
                        <div id="settingsDropdown" class="settings-dropdown">
                            <a href="{{ route('profile.edit') }}">&#9881; Profile Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">&#8617; Log Out</button>
                            </form>
                        </div>
                    </div>
                    <div class="avatar">
                        <img src="{{ Auth::user()?->avatar ? asset('storage/'.Auth::user()->avatar) : asset('images/logo.jpg') }}" alt="User Avatar">
                    </div>
                </div>
            </header>
            <section class="content">
                <div class="title-row">
                    <div class="page-heading">@yield('page_title')</div>
                    <div class="pill">@yield('page_action', 'Redlion Workspace')</div>
                </div>
                @yield('content')
            </section>
        </main>
    </div>
    <script>
        const darkModeToggle = document.getElementById('darkModeToggle');
        const notificationToggle = document.getElementById('notificationToggle');
        const notificationDropdown = document.getElementById('notificationDropdown');
        const settingsToggle = document.getElementById('settingsToggle');
        const settingsDropdown = document.getElementById('settingsDropdown');
        const savedTheme = localStorage.getItem('redlion-dashboard-theme');

        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '&#9728;';
        }

        darkModeToggle.addEventListener('click', () => {
            const isDark = document.body.classList.toggle('dark-mode');
            darkModeToggle.innerHTML = isDark ? '&#9728;' : '&#9790;';
            localStorage.setItem('redlion-dashboard-theme', isDark ? 'dark' : 'light');
        });

        notificationToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            settingsDropdown.classList.remove('open');
            const isOpen = notificationDropdown.classList.toggle('open');
            notificationToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        settingsToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            notificationDropdown.classList.remove('open');
            const isOpen = settingsDropdown.classList.toggle('open');
            settingsToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', (event) => {
            if (!notificationDropdown.contains(event.target) && !notificationToggle.contains(event.target)) {
                notificationDropdown.classList.remove('open');
                notificationToggle.setAttribute('aria-expanded', 'false');
            }

            if (!settingsDropdown.contains(event.target) && !settingsToggle.contains(event.target)) {
                settingsDropdown.classList.remove('open');
                settingsToggle.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>
