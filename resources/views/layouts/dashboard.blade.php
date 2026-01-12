<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - Sleepy Panda')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-dark: #1a1a2e;
            --secondary-dark: #16213e;
            --card-dark: #1f2937;
            --card-darker: #111827;
            --accent-teal: #14b8a6;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-orange: #f97316;
            --accent-pink: #ec4899;
            --text-primary: #ffffff;
            --text-secondary: #9ca3af;
            --border-color: #374151;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Top Header */
        .top-header {
            background-color: var(--secondary-dark);
            padding: 12px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .hamburger-btn {
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-img {
            width: 36px;
            height: 36px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .search-box {
            position: relative;
            margin-left: 20px;
        }

        .search-box input {
            background-color: var(--card-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 8px 15px 8px 38px;
            color: var(--text-primary);
            width: 200px;
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: var(--text-secondary);
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 14px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background-color: var(--card-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--border-color);
        }

        .user-greeting {
            font-size: 13px;
            color: var(--text-primary);
        }

        /* Main Content */
        .main-content {
            padding: 20px 25px;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background-color: var(--card-dark);
            z-index: 999;
            transition: left 0.3s ease;
            padding: 20px;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 600;
        }

        .sidebar-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 24px;
            cursor: pointer;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-menu a, .sidebar-menu button {
            display: block;
            width: 100%;
            padding: 10px 15px;
            background-color: var(--secondary-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 13px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover, .sidebar-menu button:hover,
        .sidebar-menu a.active {
            background-color: var(--accent-teal);
            border-color: var(--accent-teal);
        }

        /* Stat Cards */
        .stat-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px 18px;
            border: 1px solid var(--border-color);
        }

        .stat-card .stat-label {
            font-size: 11px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .stat-card .stat-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-card .stat-icon {
            font-size: 24px;
            color: var(--text-secondary);
        }

        .stat-card .stat-value {
            font-size: 24px;
            font-weight: 700;
        }

        /* Chart Cards */
        .chart-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid var(--border-color);
            height: 100%;
        }

        .chart-card .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .chart-card .card-title {
            font-size: 13px;
            font-weight: 500;
            margin: 0;
        }

        .chart-legend {
            display: flex;
            gap: 12px;
            font-size: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 10px 12px;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 500;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 12px;
        }

        .data-table tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: 500;
        }

        .status-badge.active {
            background-color: var(--accent-teal);
            color: white;
        }

        .status-badge.inactive {
            background-color: var(--accent-red);
            color: white;
        }

        /* Buttons */
        .btn-outline-custom {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            background: transparent;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--accent-teal);
            color: var(--accent-teal);
        }

        /* Dropdown */
        .dropdown-custom {
            background-color: transparent;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 6px 14px;
            color: var(--text-primary);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        /* Info Cards for Jurnal */
        .info-card {
            background-color: var(--card-darker);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .info-card .date {
            font-size: 11px;
            color: var(--accent-teal);
            margin-bottom: 12px;
        }

        .info-card .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-item .label {
            font-size: 9px;
            color: var(--text-secondary);
            margin-bottom: 3px;
        }

        .info-item .value {
            font-size: 13px;
            font-weight: 500;
        }

        /* Alert Card */
        .alert-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 8px;
            display: flex;
            gap: 10px;
        }

        .alert-icon {
            width: 28px;
            height: 28px;
            background-color: rgba(239, 68, 68, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-red);
            flex-shrink: 0;
            font-size: 14px;
        }

        .alert-content {
            flex: 1;
        }

        .alert-content .user-id {
            font-size: 11px;
            color: var(--text-secondary);
        }

        .alert-content .alert-details {
            font-size: 10px;
            color: var(--text-secondary);
            margin-top: 3px;
        }

        .alert-time {
            font-size: 9px;
            color: var(--text-secondary);
            text-align: right;
        }

        .page-title {
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .search-box {
                display: none;
            }
            
            .main-content {
                padding: 15px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-title">Admin Site</span>
            <button class="sidebar-close" id="sidebarClose">&times;</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('dashboard.journal.daily') }}" class="{{ request()->routeIs('dashboard.journal.*') ? 'active' : '' }}">Jurnal</a></li>
            <li><a href="{{ route('dashboard') }}">Report</a></li>
            <li><a href="{{ route('dashboard.users') }}" class="{{ request()->routeIs('dashboard.users*') || request()->routeIs('dashboard.user.*') ? 'active' : '' }}">Database User</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Top Header -->
    <header class="top-header">
        <div class="header-left">
            <button class="hamburger-btn" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div class="logo-section">
                <img src="{{ asset('images/image.png') }}" alt="Logo" class="logo-img">
                <span class="logo-text">Sleepy Panda</span>
            </div>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search">
            </div>
        </div>
        <div class="header-right">
            <div class="user-avatar">
                <i class="bi bi-person"></i>
            </div>
            <span class="user-greeting">Halo, {{ explode('@', Auth::user()->email ?? 'Admin')[0] }}</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar Toggle
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarClose = document.getElementById('sidebarClose');

        hamburgerBtn.addEventListener('click', () => {
            sidebar.classList.add('active');
            sidebarOverlay.classList.add('active');
        });

        sidebarClose.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    </script>
    
    @stack('scripts')
</body>
</html>
