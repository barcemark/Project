<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Redlion Developments Inc.</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            color: #171717;
            background: #f5f6fb;
            transition: background .25s ease, color .25s ease;
        }

        body.dark-mode {
            color: #f1f5f9;
            background: #101827;
        }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 18px;
            padding: 4px;
        }

        .sidebar {
            position: sticky;
            top: 4px;
            height: calc(100vh - 8px);
            padding: 18px 16px;
            border-radius: 0 16px 16px 0;
            background: #fff;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .07);
            display: flex;
            flex-direction: column;
        }

        body.dark-mode .sidebar,
        body.dark-mode .topbar,
        body.dark-mode .card,
        body.dark-mode .property,
        body.dark-mode .search,
        body.dark-mode .small-search,
        body.dark-mode .pill,
        body.dark-mode .icon-btn {
            background: #1b2638;
            color: #f1f5f9;
            border-color: #334155;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .25);
        }

        body.dark-mode .nav a,
        body.dark-mode .stat p,
        body.dark-mode .trend,
        body.dark-mode .month,
        body.dark-mode .location,
        body.dark-mode .meta,
        body.dark-mode .search,
        body.dark-mode .small-search {
            color: #d5deea;
        }

        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode h3,
        body.dark-mode .property h3 {
            color: #ffffff;
        }

        body.dark-mode .metric,
        body.dark-mode .price {
            color: #5eead4;
        }

        body.dark-mode .panel h2,
        body.dark-mode .property-head h2,
        body.dark-mode .stat h3 {
            color: #ffffff;
        }

        body.dark-mode .axis,
        body.dark-mode .legend,
        body.dark-mode .property-body,
        body.dark-mode .table td {
            color: #e2e8f0;
        }

        body.dark-mode .property-img {
            background: #263247;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 12px;
        }

        .brand strong {
            display: block;
            color: #d00000;
            font-size: 18px;
            line-height: 1;
            font-weight: 900;
        }

        .brand span {
            display: block;
            margin-top: 4px;
            color: #d00000;
            font-size: 11px;
            font-weight: 800;
        }

        .nav {
            display: grid;
            gap: 9px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            padding: 0 14px;
            border-radius: 9px;
            color: #353b45;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav a span {
            width: 20px;
            font-size: 17px;
            line-height: 1;
            text-align: center;
        }

        .nav a.active {
            color: #fff;
            background: linear-gradient(135deg, #e00000, #b90000);
            box-shadow: 0 12px 22px rgba(208, 0, 0, .28);
        }

        .help {
            margin-top: auto;
            padding: 18px;
            border-radius: 16px;
            background: linear-gradient(180deg, #fff6f6, #fff);
        }

        .help h4 {
            margin: 0 0 8px;
            color: #e00000;
            font-size: 13px;
        }

        .help p {
            margin: 0 0 16px;
            color: #5f6571;
            font-size: 11px;
            line-height: 1.6;
        }

        .help-actions {
            display: flex;
            gap: 8px;
        }

        .help button {
            border: 0;
            border-radius: 999px;
            padding: 9px 12px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .help button:first-child {
            background: #fff;
            color: #3f4652;
        }

        .help button:last-child {
            background: #d00000;
            color: #fff;
        }

        .main {
            padding: 0 0 18px;
            overflow: hidden;
        }

        .topbar {
            min-height: 76px;
            padding: 16px 20px;
            border-radius: 0 0 18px 18px;
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(16px);
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .06);
        }

        .search {
            width: min(360px, 38vw);
            height: 48px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 16px;
            border: 1px solid #e4e7ef;
            border-radius: 24px;
            background: #fff;
            color: #687080;
            font-size: 13px;
        }

        .assistant {
            color: #4a5160;
            font-size: 14px;
            font-weight: 600;
        }

        .top-actions {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .settings-menu {
            position: relative;
        }

        .settings-dropdown {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 20;
            width: 220px;
            padding: 10px;
            border: 1px solid #e2e6ef;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .14);
            display: none;
        }

        .settings-dropdown.open {
            display: block;
        }

        .settings-dropdown a,
        .settings-dropdown button {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: 11px;
            background: transparent;
            color: #353b45;
            padding: 0 12px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
        }

        .settings-dropdown a:hover,
        .settings-dropdown button:hover {
            background: #fff1f2;
            color: #d00000;
        }

        body.dark-mode .settings-dropdown {
            background: #1b2638;
            border-color: #334155;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .32);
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

        .icon-btn {
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 50%;
            background: #fff;
            color: #202632;
            font-size: 20px;
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .07);
            cursor: pointer;
        }

        .dark-toggle {
            background: #111827;
            color: #facc15;
        }

        body.dark-mode .dark-toggle {
            background: #f8fafc;
            color: #111827;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, #facc15, #dc2626);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .content {
            padding: 26px 22px 0;
        }

        .title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        h1 {
            margin: 0;
            font-size: 29px;
            font-weight: 900;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pill {
            height: 44px;
            border: 1px solid #e2e6ef;
            border-radius: 999px;
            background: #fff;
            color: #3f4652;
            padding: 0 18px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .add-btn {
            height: 44px;
            border: 0;
            border-radius: 999px;
            padding: 0 22px;
            background: linear-gradient(135deg, #dc0000, #ba0000);
            color: #fff;
            font-weight: 800;
            box-shadow: 0 12px 25px rgba(208, 0, 0, .28);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 18px;
        }

        .card {
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 16px 35px rgba(15, 23, 42, .06);
        }

        .stat {
            min-height: 156px;
            padding: 22px;
            position: relative;
            overflow: hidden;
        }

        .stat h3 {
            margin: 0 0 8px;
            font-size: 28px;
            font-weight: 900;
        }

        .stat p {
            margin: 0;
            color: #4d5563;
            font-size: 13px;
            font-weight: 600;
        }

        .badge {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 17px;
            font-weight: 900;
        }

        .trend {
            position: absolute;
            left: 22px;
            bottom: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
        }

        .trend span {
            padding: 7px 10px;
            border-radius: 999px;
            font-size: 11px;
        }

        .mini-bars,
        .mini-wave {
            position: absolute;
            right: 22px;
            bottom: 22px;
            height: 62px;
            width: 92px;
            display: flex;
            align-items: end;
            gap: 7px;
        }

        .mini-bars i,
        .mini-wave i {
            width: 13px;
            border-radius: 6px 6px 0 0;
            background: #e5eefc;
        }

        .mini-wave i {
            width: 7px;
            border-radius: 999px;
            background: #8b5cf6;
        }

        .gauge {
            position: absolute;
            right: 28px;
            bottom: 24px;
            width: 88px;
            height: 44px;
            border-radius: 88px 88px 0 0;
            background: conic-gradient(from 270deg, #10b981 0 56%, #d1fae5 56% 100%);
        }

        .gauge:after {
            content: "";
            position: absolute;
            inset: 18px 18px 0;
            background: #fff;
            border-radius: 80px 80px 0 0;
        }

        .analytics {
            display: grid;
            grid-template-columns: 37% 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .panel {
            padding: 22px;
            min-height: 300px;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .panel h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 900;
        }

        .donut-wrap {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
        }

        .donut {
            width: 178px;
            height: 178px;
            border-radius: 50%;
            background: conic-gradient(#7c3aed 0 36%, #fbbf24 36% 66%, #1677ff 66% 100%);
            position: relative;
            box-shadow: inset 0 0 0 6px #fff, 0 12px 30px rgba(15, 23, 42, .12);
        }

        .donut:after {
            content: "";
            position: absolute;
            inset: 48px;
            border-radius: 50%;
            background: #fff;
        }

        .legend {
            display: grid;
            gap: 16px;
            font-size: 12px;
            color: #3f4652;
            font-weight: 700;
        }

        .dot {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
        }

        .chart {
            height: 218px;
            display: grid;
            grid-template-columns: 48px 1fr;
            gap: 12px;
        }

        .axis {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #475569;
            font-size: 12px;
            padding-bottom: 20px;
        }

        .bars {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 14px;
            align-items: end;
            border-bottom: 1px solid #e8ecf3;
            padding-top: 8px;
        }

        .month {
            display: grid;
            gap: 8px;
            justify-items: center;
            color: #525a68;
            font-size: 12px;
            font-weight: 600;
        }

        .bar {
            width: 38px;
            height: var(--h);
            border-radius: 12px 12px 0 0;
            background: linear-gradient(180deg, #a7e5d8 0 35%, #36bd9b 35% 100%);
        }

        .properties {
            padding: 22px;
        }

        .property-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }

        .property-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .small-search {
            width: 170px;
            height: 40px;
            border: 1px solid #e2e6ef;
            border-radius: 999px;
            display: flex;
            align-items: center;
            padding: 0 14px;
            color: #687080;
            font-size: 12px;
            background: #fff;
        }

        .property-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        .property {
            border: 1px solid #edf0f5;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .05);
        }

        .property-img {
            height: 136px;
            position: relative;
            overflow: hidden;
            background: #dbe3ef;
        }

        .property-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .view {
            position: absolute;
            right: 10px;
            top: 10px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(59, 130, 246, .82);
            color: #fff;
            font-size: 18px;
            font-weight: 900;
        }

        .property-body {
            padding: 13px 14px 14px;
        }

        .property h3 {
            margin: 0 0 7px;
            font-size: 13px;
            font-weight: 900;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .location {
            color: #667085;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .price {
            color: #10a876;
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 14px;
        }

        .meta {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            color: #667085;
            font-size: 11px;
            font-weight: 700;
        }

        @media (max-width: 1200px) {
            .stats,
            .property-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .analytics {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 820px) {
            .page {
                grid-template-columns: 1fr;
                padding: 0;
            }

            .sidebar {
                position: static;
                height: auto;
                border-radius: 0 0 18px 18px;
            }

            .nav {
                grid-template-columns: repeat(2, 1fr);
            }

            .help {
                display: none;
            }

            .topbar,
            .title-row,
            .property-head {
                flex-wrap: wrap;
            }

            .search {
                width: 100%;
                order: 3;
            }

            .stats,
            .property-grid {
                grid-template-columns: 1fr;
            }

            .bar {
                width: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <aside class="sidebar">
            <div class="brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="Redlion Logo">
                <div>
                    <strong>REDLION</strong>
                    <span>DEVELOPMENTS INC.</span>
                </div>
            </div>

            <nav class="nav">
                <a class="active" href="{{ route('dashboard') }}"><span>▣</span> Dashboard</a>
                <a href="{{ route('property') }}"><span>⌂</span> My Property</a>
                <a href="{{ route('management') }}"><span>▦</span> Management</a>
                <a href="{{ route('analytics') }}"><span>▧</span> Analytics</a>
                <a href="{{ route('transaction') }}"><span>↔</span> Transaction</a>
                <a href="{{ route('cashflow') }}"><span>▤</span> Cashflow</a>
                <a href="{{ route('customer') }}"><span>☷</span> Customer</a>
                <a href="{{ route('message') }}"><span>✉</span> Message</a>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
               
                <div class="top-actions">
                    <button class="icon-btn" type="button" title="Notifications">🔔</button>
                    <button id="darkModeToggle" class="icon-btn dark-toggle" type="button" title="Dark mode">☾</button>
                    <div class="settings-menu">
                        <button id="settingsToggle" class="icon-btn" type="button" title="Settings" aria-expanded="false">⚙</button>
                        <div id="settingsDropdown" class="settings-dropdown">
                            <a href="{{ route('profile.edit') }}">⚙ Profile Settings</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">↪ Log Out</button>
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
                    <h1>Dashboard Overview</h1>
                    <div class="toolbar">
                        <div class="pill" id="calendarPill">▦ <span id="calendarDate"></span></div>
                        <div class="pill">Export ⇩</div>
                        <button class="add-btn" type="button">⊕ Add Property</button>
                    </div>
                </div>

                <section class="stats">
                    <div class="card stat">
                        <div class="badge" style="background:#d1fae5;color:#10b981;">⌂</div>
                        <h3>1,250</h3>
                        <p>Properties Managed</p>
                        <div class="trend"><span style="background:#d1fae5;color:#10b981;">↗ 85%</span> Last year</div>
                        <div class="gauge"></div>
                    </div>

                    <div class="card stat">
                        <div class="badge" style="background:#dbeafe;color:#1677ff;">♙</div>
                        <h3>₱850M</h3>
                        <p>Asset Value</p>
                        <div class="trend"><span style="background:#dbeafe;color:#1677ff;">↗ 72%</span> Last year</div>
                        <div class="mini-bars">
                            <i style="height:24px"></i><i style="height:36px"></i><i style="height:30px"></i><i style="height:42px"></i><i style="height:58px;background:#1677ff"></i>
                        </div>
                    </div>

                    <div class="card stat">
                        <div class="badge" style="background:#fef3c7;color:#f59e0b;">◈</div>
                        <h3>320</h3>
                        <p>Properties Sold</p>
                        <div class="trend"><span style="background:#fef3c7;color:#f59e0b;">↗ 44.2%</span> Last year</div>
                        <div class="mini-bars">
                            <i style="height:54px;background:#fbbf24"></i><i style="height:40px;background:#fde68a"></i><i style="height:28px;background:#fef3c7"></i>
                        </div>
                    </div>

                    <div class="card stat">
                        <div class="badge" style="background:#f3e8ff;color:#8b5cf6;">♚</div>
                        <h3>210</h3>
                        <p>New Clients</p>
                        <div class="trend"><span style="background:#f3e8ff;color:#8b5cf6;">↗ 70%</span> Last year</div>
                        <div class="mini-wave">
                            <i style="height:28px"></i><i style="height:18px"></i><i style="height:42px"></i><i style="height:24px"></i><i style="height:55px"></i><i style="height:20px"></i><i style="height:34px"></i>
                        </div>
                    </div>
                </section>

                <section class="analytics">
                    <div class="card panel">
                        <div class="panel-head">
                            <h2>Status Analysis ⓘ</h2>
                            <div class="pill">Last year⌄</div>
                        </div>
                        <div class="donut-wrap">
                            <div class="donut"></div>
                            <div class="legend">
                                <div><span class="dot" style="background:#7c3aed"></span>Accepted <strong>1037</strong></div>
                                <div><span class="dot" style="background:#fbbf24"></span>Rejected <strong>128</strong></div>
                                <div><span class="dot" style="background:#1677ff"></span>Counter <strong>85</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="card panel">
                        <div class="panel-head">
                            <h2>Revenue Generation (Mindanao Projects) ⓘ</h2>
                            <div class="legend" style="display:flex;gap:16px;">
                                <div><span class="dot" style="background:#9ee4d5"></span>Deals</div>
                                <div><span class="dot" style="background:#36bd9b"></span>Deal value</div>
                                <div class="pill">Last year⌄</div>
                            </div>
                        </div>
                        <div class="chart">
                            <div class="axis"><span>₱100M</span><span>₱80M</span><span>₱60M</span><span>₱40M</span><span>₱20M</span><span>₱0</span></div>
                            <div class="bars">
                                <div class="month"><div class="bar" style="--h:112px"></div><span>Jan</span></div>
                                <div class="month"><div class="bar" style="--h:132px"></div><span>Feb</span></div>
                                <div class="month"><div class="bar" style="--h:96px"></div><span>Mar</span></div>
                                <div class="month"><div class="bar" style="--h:142px"></div><span>Apr</span></div>
                                <div class="month"><div class="bar" style="--h:116px"></div><span>May</span></div>
                                <div class="month"><div class="bar" style="--h:76px"></div><span>Jun</span></div>
                                <div class="month"><div class="bar" style="--h:108px"></div><span>Jul</span></div>
                                <div class="month"><div class="bar" style="--h:136px"></div><span>Aug</span></div>
                                <div class="month"><div class="bar" style="--h:160px"></div><span>Sep</span></div>
                                <div class="month"><div class="bar" style="--h:128px"></div><span>Oct</span></div>
                                <div class="month"><div class="bar" style="--h:82px"></div><span>Nov</span></div>
                                <div class="month"><div class="bar" style="--h:106px"></div><span>Dec</span></div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card properties">
                    <div class="property-head">
                        <h2>Properties in Mindanao ⓘ</h2>
                        <div class="property-actions">
                            <div class="small-search">⌕ Search...</div>
                            <div class="pill">☷ Filter</div>
                        </div>
                    </div>

                    <div class="property-grid">
                        <article class="property">
                            <div class="property-img"><img src="{{ asset('images/final.png') }}" alt="Villa de Oro Heights"><span class="view">⊙</span></div>
                            <div class="property-body">
                                <h3>Villa de Oro Heights</h3>
                                <div class="location">⌾ Cagayan de Oro City</div>
                                <div class="price">₱3,500,000</div>
                                <div class="meta"><span>▱ 3</span><span>♨ 2</span><span>▦ 1200 sqft</span></div>
                            </div>
                        </article>

                        <article class="property">
                            <div class="property-img"><img src="{{ asset('images/hotel.png') }}" alt="Davao Prime Residences"><span class="view">⊙</span></div>
                            <div class="property-body">
                                <h3>Davao Prime Residences</h3>
                                <div class="location">⌾ Davao City</div>
                                <div class="price">₱5,800,000</div>
                                <div class="meta"><span>▱ 4</span><span>♨ 3</span><span>▦ 1800 sqft</span></div>
                            </div>
                        </article>

                        <article class="property">
                            <div class="property-img"><img src="{{ asset('images/cagayan.jpg') }}" alt="Bukidnon Green Estate"><span class="view">⊙</span></div>
                            <div class="property-body">
                                <h3>Bukidnon Green Estate</h3>
                                <div class="location">⌾ Malaybalay City</div>
                                <div class="price">₱2,200,000</div>
                                <div class="meta"><span>▱ 3</span><span>♨ 2</span><span>▦ 1100 sqft</span></div>
                            </div>
                        </article>

                        <article class="property">
                            <div class="property-img"><img src="{{ asset('images/hotel2.jpg') }}" alt="Iligan Coastal Homes"><span class="view">⊙</span></div>
                            <div class="property-body">
                                <h3>Iligan Coastal Homes</h3>
                                <div class="location">⌾ Iligan City</div>
                                <div class="price">₱4,100,000</div>
                                <div class="meta"><span>▱ 3</span><span>♨ 2</span><span>▦ 1400 sqft</span></div>
                            </div>
                        </article>

                        <article class="property">
                            <div class="property-img"><img src="{{ asset('images/hotel3.jpg') }}" alt="Santos View Residences"><span class="view">⊙</span></div>
                            <div class="property-body">
                                <h3>Santos View Residences</h3>
                                <div class="location">⌾ General Santos City</div>
                                <div class="price">₱3,250,000</div>
                                <div class="meta"><span>▱ 3</span><span>♨ 2</span><span>▦ 1300 sqft</span></div>
                            </div>
                        </article>
                    </div>
                </section>
            </section>
        </main>
    </div>
    <script>
        // Real-time calendar and time update
        function updateCalendarPill() {
            const calendarDate = document.getElementById('calendarDate');
            if (!calendarDate) return;
            const now = new Date();
            const day = now.getDate().toString().padStart(2, '0');
            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const month = monthNames[now.getMonth()];
            const year = now.getFullYear();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            calendarDate.textContent = `${day} ${month} ${year} ${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateCalendarPill, 1000);
        updateCalendarPill();

        const darkModeToggle = document.getElementById('darkModeToggle');
        const savedTheme = localStorage.getItem('redlion-dashboard-theme');

        if (savedTheme === 'dark') {
            document.body.classList.add('dark-mode');
            darkModeToggle.textContent = '☀';
        }

        darkModeToggle.addEventListener('click', () => {
            const isDark = document.body.classList.toggle('dark-mode');
            darkModeToggle.textContent = isDark ? '☀' : '☾';
            localStorage.setItem('redlion-dashboard-theme', isDark ? 'dark' : 'light');
        });

        const settingsToggle = document.getElementById('settingsToggle');
        const settingsDropdown = document.getElementById('settingsDropdown');

        settingsToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = settingsDropdown.classList.toggle('open');
            settingsToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', (event) => {
            if (!settingsDropdown.contains(event.target) && event.target !== settingsToggle) {
                settingsDropdown.classList.remove('open');
                settingsToggle.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>
