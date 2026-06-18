<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wartel Al Fattah') - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Default Dark Mode (Original) */
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-dark: #0f172a;
            --bg-card: #1e293b;
            --bg-card-hover: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border: #334155;
            --sidebar-width: 260px;
            --sidebar-bg: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }

        [data-theme="light"] {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --secondary: #0284c7;
            --bg-dark: #f8fafc;
            --bg-card: #ffffff;
            --bg-card-hover: #f1f5f9;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --sidebar-bg: #ffffff;
        }

        [data-theme="semi-dark"] {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #0ea5e9;
            --bg-dark: #1e293b;
            --bg-card: #2dd4bf0a; /* Slight teal tint */
            --bg-card-hover: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #64748b;
            --border: #475569;
            --sidebar-bg: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 1.5rem 0;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1rem;
        }

        .sidebar-brand h1 {
            font-size: 1.25rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-brand p {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            margin: 0.125rem 0;
        }

        .nav-item:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: var(--primary-light);
            border-left-color: var(--primary);
        }

        .nav-item i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        .nav-item span {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .nav-section {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            font-weight: 700;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .topbar h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s;
        }

        .card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .stat-card.purple::before { background: linear-gradient(90deg, var(--primary), var(--primary-light)); }
        .stat-card.blue::before { background: linear-gradient(90deg, var(--secondary), #38bdf8); }
        .stat-card.green::before { background: linear-gradient(90deg, var(--success), #34d399); }
        .stat-card.yellow::before { background: linear-gradient(90deg, var(--warning), #fbbf24); }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            margin: 0.5rem 0;
        }

        .stat-card.purple .stat-value { color: var(--primary-light); }
        .stat-card.blue .stat-value { color: var(--secondary); }
        .stat-card.green .stat-value { color: var(--success); }
        .stat-card.yellow .stat-value { color: var(--warning); }

        /* Device Grid */
        .device-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .device-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .device-card .device-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .device-name {
            font-size: 1rem;
            font-weight: 700;
        }

        .device-status {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-online { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .status-offline { background: rgba(100, 116, 139, 0.15); color: var(--text-muted); }
        .status-in_use { background: rgba(99, 102, 241, 0.15); color: var(--primary-light); }

        .device-timer {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            padding: 1rem 0;
            font-variant-numeric: tabular-nums;
            color: var(--primary-light);
            letter-spacing: 0.05em;
        }

        .device-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--text-secondary);
            border-top: 1px solid var(--border);
            padding-top: 1rem;
            margin-top: 0.5rem;
        }

        /* Tables */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(99, 102, 241, 0.1);
            padding: 0.75rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
        }

        td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            border-top: 1px solid var(--border);
        }

        tr:hover td {
            background: rgba(99, 102, 241, 0.05);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-active { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .badge-depleted { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
        .badge-disabled { background: rgba(100, 116, 139, 0.15); color: var(--text-muted); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-secondary);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary-light);
            background: rgba(99, 102, 241, 0.1);
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.6rem 1rem;
            background: var(--bg-dark);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        /* Alert */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--success);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--danger);
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 0.25rem;
            margin-top: 1.5rem;
            justify-content: center;
        }

        .pagination a, .pagination span {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }

        .pagination a:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
        }

        .pagination .active span {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Pulse animation for active */
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .pulse-dot.active {
            background: var(--success);
            animation: pulse-dot 1.5s ease-in-out infinite;
        }

        .pulse-dot.inactive {
            background: var(--text-muted);
        }

        /* Flex utilities */
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 0.5rem; }
        .gap-4 { gap: 1rem; }
        .mt-4 { margin-top: 1rem; }
        .mb-4 { margin-bottom: 1rem; }
        .text-right { text-align: right; }

        .logout-btn {
            background: none;
            border: none;
            color: var(--danger);
            padding: 0.75rem 1.5rem;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            margin: 0.125rem 0;
            border-left: 3px solid transparent;
        }
        
        .logout-btn i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
        }

        /* Theme Switcher */
        .theme-switcher {
            position: relative;
            display: inline-block;
        }

        .theme-btn {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .theme-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .theme-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 110%;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-width: 160px;
            z-index: 1000;
            overflow: hidden;
        }

        .theme-dropdown.show {
            display: block;
        }

        .theme-option {
            padding: 0.75rem 1rem;
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .theme-option:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
        }

        .theme-option.active {
            color: var(--primary);
            background: rgba(99, 102, 241, 0.05);
            font-weight: 500;
        }
    </style>
    <script>
        // Apply theme immediately to prevent flash
        const savedTheme = localStorage.getItem('wartel_theme') || 'dark';
        if (savedTheme !== 'dark') {
            document.documentElement.setAttribute('data-theme', savedTheme);
        }
    </script>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1><i class="fas fa-phone-alt"></i> Wartel</h1>
            <p>Al Fattah Digital Billing</p>
        </div>

        <div class="nav-section">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
        </a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.vouchers.index') }}" class="nav-item {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
                <i class="fas fa-ticket-alt"></i>
                <span>Voucher</span>
            </a>
            <a href="{{ route('admin.santris.index') }}" class="nav-item {{ request()->routeIs('admin.santris.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i>
                <span>Santri</span>
            </a>
            <a href="{{ route('admin.school-classes.index') }}" class="nav-item {{ request()->routeIs('admin.school-classes.*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i>
                <span>Kelas</span>
            </a>
            <a href="{{ route('admin.academic-years.index') }}" class="nav-item {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Tahun Ajaran</span>
            </a>
        @endif

        @if(auth()->user()->isAdmin())
            <div class="nav-section">Perangkat</div>
            <a href="{{ route('admin.devices.index') }}" class="nav-item {{ request()->routeIs('admin.devices.*') ? 'active' : '' }}">
                <i class="fas fa-tablet-alt"></i>
                <span>Tablet</span>
            </a>
        @endif

        @if(auth()->user()->isKasir())
            <div class="nav-section">Kasir Menu</div>
            <a href="{{ route('kasir.pos.index') }}" class="nav-item {{ request()->routeIs('kasir.pos.*') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i>
                <span>Jual Voucher (POS)</span>
            </a>
            <a href="{{ route('kasir.transactions.index') }}" class="nav-item {{ request()->routeIs('kasir.transactions.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i>
                <span>Riwayat Penjualan</span>
            </a>
        @endif

        <div class="nav-section">Riwayat</div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.sessions.index') }}" class="nav-item {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span>Sesi Panggilan</span>
            </a>
            <a href="{{ route('admin.transactions.index') }}" class="nav-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i>
                <span>Semua Transaksi</span>
            </a>
            
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan Global</span>
            </a>
            <a href="{{ route('admin.password.edit') }}" class="nav-item {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                <i class="fas fa-key"></i>
                <span>Ubah Password</span>
            </a>
        @endif

        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border);">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="topbar">
            <div>
                <h2>@yield('page-title', 'Dashboard')</h2>
            </div>
            <div class="topbar-actions">
                <div class="theme-switcher">
                    <button class="theme-btn" onclick="document.getElementById('themeDropdown').classList.toggle('show')">
                        <i class="fas fa-palette"></i> Tema
                    </button>
                    <div class="theme-dropdown" id="themeDropdown">
                        <div class="theme-option" onclick="setTheme('light')">
                            <i class="fas fa-sun"></i> Terang
                        </div>
                        <div class="theme-option" onclick="setTheme('semi-dark')">
                            <i class="fas fa-moon" style="opacity: 0.7;"></i> Semi Gelap
                        </div>
                        <div class="theme-option" onclick="setTheme('dark')">
                            <i class="fas fa-moon"></i> Gelap
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.theme-btn') && !event.target.closest('.theme-btn')) {
                var dropdowns = document.getElementsByClassName("theme-dropdown");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        function setTheme(themeName) {
            document.documentElement.setAttribute('data-theme', themeName);
            localStorage.setItem('wartel_theme', themeName);
            document.getElementById('themeDropdown').classList.remove('show');
            updateActiveThemeOption(themeName);
        }

        function updateActiveThemeOption(themeName) {
            document.querySelectorAll('.theme-option').forEach(el => el.classList.remove('active'));
            const options = document.querySelectorAll('.theme-option');
            if(themeName === 'light') options[0].classList.add('active');
            else if(themeName === 'semi-dark') options[1].classList.add('active');
            else options[2].classList.add('active');
        }

        // Initialize active state
        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = localStorage.getItem('wartel_theme') || 'dark';
            updateActiveThemeOption(currentTheme);
        });
    </script>
    @yield('scripts')
</body>
</html>
