<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Stock Opname'))</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0,1" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f9f9f9;
            color: #1a1a1a;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .font-display { font-family: 'Playfair Display', serif; }

        .app-layout { display: flex; min-height: 100vh; }

        .sidebar {
            display: none;
            width: 240px;
            background: white;
            border-right: 1px solid #e5e5e5;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            padding: 28px 16px;
        }
        .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: #2d3e50;
            margin-bottom: 32px;
            padding-bottom: 16px;
            border-bottom: 2px solid #2d3e50;
        }
        .sidebar-nav { display: flex; flex-direction: column; gap: 4px; }
        .sidebar-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 14px; border: none; background: none;
            color: #666; font-family: 'Inter', sans-serif;
            font-size: 14px; font-weight: 500; cursor: pointer;
            border-radius: 10px; transition: all 0.2s;
            text-align: left; width: 100%; text-decoration: none;
        }
        .sidebar-item:hover { background: #f0f2f5; }
        .sidebar-item.active { background: #2d3e50; color: white; }
        .sidebar-item .material-symbols-outlined { font-size: 22px; }

        .main-content { flex: 1; min-width: 0; padding-bottom: 80px; }
        .page-container { max-width: 720px; margin: 0 auto; padding: 16px; }

        .page { animation: fadeIn 0.25s ease; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (min-width: 768px) {
            .sidebar { display: block; }
            .main-content { padding-bottom: 0; }
            .page-container { max-width: 800px; padding: 32px 24px; }
            .bottom-nav { display: none !important; }
        }

        .bottom-nav {
            position: fixed; bottom: 0; left: 0; width: 100%;
            background: white; border-top: 1px solid #e5e5e5;
            display: flex; justify-content: space-around; align-items: center;
            padding: 6px 0 10px; z-index: 100;
        }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; gap: 2px;
            cursor: pointer; padding: 4px 16px; border: none; background: none;
            color: #888; transition: color 0.2s; font-size: 11px; font-weight: 500;
            text-decoration: none;
        }
        .nav-item .material-symbols-outlined { font-size: 26px; font-variation-settings: 'FILL' 0; }
        .nav-item.active { color: #2d3e50; }
        .nav-item.active .material-symbols-outlined { font-variation-settings: 'FILL' 1; }

        .card {
            background: white; border: 1px solid #e5e5e5;
            border-radius: 12px; padding: 16px; margin-bottom: 16px;
        }

        .form-group { margin-bottom: 14px; }
        .form-label {
            display: block; font-size: 12px; font-weight: 600; color: #555;
            margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 12px 14px; border: 1px solid #e5e5e5;
            border-radius: 8px; font-family: 'Inter', sans-serif;
            font-size: 15px; background: white; transition: border 0.2s;
            -webkit-appearance: none;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: #2d3e50;
            box-shadow: 0 0 0 3px rgba(45,62,80,0.08);
        }
        .form-textarea { resize: vertical; min-height: 60px; }

        .btn-primary {
            width: 100%; padding: 14px; background: #2d3e50; color: white;
            border: none; border-radius: 10px; font-family: 'Inter', sans-serif;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: all 0.2s; display: flex; align-items: center;
            justify-content: center; gap: 8px;
        }
        .btn-primary:active { background: #1f2d3a; transform: scale(0.98); }
        .btn-primary .material-symbols-outlined { font-size: 20px; }

        .btn-secondary {
            padding: 10px 20px; background: white; color: #2d3e50;
            border: 1px solid #2d3e50; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-secondary:active { background: #f0f2f5; transform: scale(0.98); }
        .btn-secondary .material-symbols-outlined { font-size: 18px; }

        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; padding-top: 8px; flex-wrap: wrap; gap: 8px;
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 24px; font-weight: 700; color: #2d3e50;
        }
        .page-header .subtitle { font-size: 13px; color: #888; margin-top: 2px; }

        .ledger-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid #f0f0f0;
        }
        .ledger-item:last-child { border-bottom: none; }
        .ledger-left { flex: 1; }
        .ledger-name { font-weight: 600; font-size: 14px; }
        .ledger-meta { font-size: 12px; color: #888; margin-top: 2px; }
        .ledger-right { text-align: right; margin-left: 12px; }
        .ledger-qty { font-weight: 700; font-size: 15px; color: #2d3e50; }
        .ledger-type { display: inline-block; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; color: #888; margin-top: 2px; }

        .category-header {
            font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700;
            color: #2d3e50; padding: 16px 0 8px 12px; margin-top: 8px;
            border-bottom: 2px solid #2d3e50; display: flex;
            justify-content: space-between; align-items: center;
            border-left: 4px solid #2d3e50;
        }

        .inv-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid #f5f5f5;
        }
        .inv-item:last-child { border-bottom: none; }
        .inv-info { flex: 1; }
        .inv-name { font-weight: 500; font-size: 14px; }
        .inv-unit { font-size: 12px; color: #888; }
        .inv-qty {
            font-weight: 700; font-size: 15px; color: #2d3e50;
            padding: 4px 10px; border-radius: 6px; background: #f5f7fa;
            white-space: nowrap;
        }
        .inv-qty.low-stock { color: #d32f2f; background: #ffebee; animation: pulseRed 1.5s infinite; }
        @keyframes pulseRed { 0%, 100% { background: #ffebee; } 50% { background: #ffcdd2; } }

        .search-box { position: relative; margin-bottom: 16px; }
        .search-box .material-symbols-outlined {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: #aaa; font-size: 20px; pointer-events: none;
        }
        .search-box input {
            width: 100%; padding: 11px 12px 11px 40px;
            border: 1px solid #e5e5e5; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: 14px; background: white;
        }
        .search-box input:focus { outline: none; border-color: #2d3e50; }

        .inventory-scroll { max-height: calc(100vh - 320px); overflow-y: auto; padding-right: 4px; }
        @media (min-width: 768px) { .inventory-scroll { max-height: calc(100vh - 200px); } }

        .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
        .summary-card { background: white; border: 1px solid #e5e5e5; border-radius: 10px; padding: 14px; }
        .summary-card .label { font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.3px; }
        .summary-card .value { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #2d3e50; margin-top: 4px; }
        .summary-card .sub { font-size: 12px; color: #888; margin-top: 2px; }

        .chart-placeholder { width: 100%; height: 180px; background: linear-gradient(180deg, #f5f7fa 0%, #e8ecf1 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px dashed #e5e5e5; }
        .chart-placeholder canvas { width: 100%; height: 100%; border-radius: 8px; }

        .trend-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .trend-item:last-child { border-bottom: none; }
        .trend-rank { font-weight: 700; color: #888; font-size: 12px; width: 24px; }
        .trend-name { flex: 1; font-size: 14px; font-weight: 500; }
        .trend-qty { font-weight: 600; font-size: 14px; color: #2d3e50; }
        .trend-bar { width: 60px; height: 6px; background: #e8ecf1; border-radius: 3px; margin-left: 12px; overflow: hidden; }
        .trend-bar-fill { height: 100%; background: #2d3e50; border-radius: 3px; }

        .toast {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%) translateY(-100px);
            background: #2d3e50; color: white; padding: 12px 20px; border-radius: 10px;
            font-size: 14px; font-weight: 500; z-index: 200;
            transition: transform 0.4s ease; max-width: 400px; width: calc(100% - 40px);
            text-align: center; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .toast.show { transform: translateX(-50%) translateY(0); }
        .toast.error { background: #c62828; }

        .empty-state { text-align: center; padding: 40px 20px; color: #aaa; }
        .empty-state .material-symbols-outlined { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #e5e5e5; border-radius: 2px; }

        .header-actions { display: flex; gap: 8px; }

        .upload-zone {
            border: 2px dashed #ddd; border-radius: 12px; padding: 32px 20px;
            text-align: center; cursor: pointer; transition: all 0.2s; background: #fafafa;
        }
        .upload-zone:hover { border-color: #2d3e50; background: #f0f2f5; }
        .upload-zone .material-symbols-outlined { font-size: 40px; color: #aaa; margin-bottom: 8px; }
        .upload-zone p { font-size: 14px; color: #666; }

        .file-input-hidden { display: none; }

        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
        .badge-wet { background: #e3f2fd; color: #1565c0; }
        .badge-dry { background: #fff3e0; color: #e65100; }
        .badge-karung { background: #e8f5e9; color: #2e7d32; }
        .badge-others { background: #f3e5f5; color: #7b1fa2; }
        .badge-low { background: #ffebee; color: #c62828; }
        .badge-ok { background: #e8f5e9; color: #2e7d32; }
        .badge-admin { background: #e3f2fd; color: #1565c0; }
        .badge-staff { background: #e8f5e9; color: #2e7d32; }

        .table { width: 100%; border-collapse: collapse; }
        .table th { text-align: left; font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px; padding: 8px 12px; border-bottom: 2px solid #e5e5e5; }
        .table td { padding: 10px 12px; border-bottom: 1px solid #f5f5f5; font-size: 14px; }

        .pagination { margin-top: 16px; display: flex; gap: 4px; }
        .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; padding: 6px 12px; border-radius: 6px; font-size: 13px; background: white; border: 1px solid #e5e5e5; color: #666; text-decoration: none; }
        .pagination a:hover { border-color: #2d3e50; }
    </style>
</head>
<body>

    @if (session('success'))
    <div class="toast show" id="toast">
        <span class="material-symbols-outlined" style="font-size:18px">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
    <script>setTimeout(function(){ var t=document.getElementById('toast'); if(t) t.classList.remove('show'); }, 2500);</script>
    @endif

    @if (session('error'))
    <div class="toast show error" id="toastError">
        <span class="material-symbols-outlined" style="font-size:18px">error</span>
        <span>{!! session('error') !!}</span>
    </div>
    <script>setTimeout(function(){ var t=document.getElementById('toastError'); if(t) t.classList.remove('show'); }, 4000);</script>
    @endif

    <div class="app-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">Stock Opname</div>
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">dashboard</span> Dashboard
                </a>
                <a href="{{ route('out-stock.index') }}" class="sidebar-item {{ request()->routeIs('out-stock*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">assignment</span> Out Stock
                </a>
                <a href="{{ route('general-stock.index') }}" class="sidebar-item {{ request()->routeIs('general-stock*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">inventory_2</span> General
                </a>
                <a href="{{ route('analytics.index') }}" class="sidebar-item {{ request()->routeIs('analytics*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">analytics</span> Analytics
                </a>

                @auth
                    @if(Auth::user()->isAdmin())
                    <div style="border-top:1px solid #e5e5e5; margin:8px 0; padding-top:8px;"></div>
                    <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:0.5px; padding:4px 14px 8px;">Admin</div>
                    <a href="{{ route('admin.inventory.index') }}" class="sidebar-item {{ request()->routeIs('admin.inventory*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">package_2</span> Kelola Item
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">group</span> Pengguna
                    </a>
                    @endif
                @endauth
                <div style="border-top:1px solid #e5e5e5; margin:8px 0; padding-top:8px;"></div>
                <a href="{{ route('data.import') }}" class="sidebar-item {{ request()->routeIs('data.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined">upload_file</span> Import/Export
                </a>

                <div style="border-top:1px solid #e5e5e5; margin:8px 0; padding-top:8px;"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-item" style="color:#c62828; width:100%;">
                        <span class="material-symbols-outlined">logout</span> Keluar
                    </button>
                </form>
            </nav>
        </aside>

        <!-- MAIN -->
        <main class="main-content">
            <div class="page-container">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- BOTTOM NAV -->
    <nav class="bottom-nav" id="bottomNav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined">dashboard</span> Home
        </a>
        <a href="{{ route('out-stock.index') }}" class="nav-item {{ request()->routeIs('out-stock*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">assignment</span> Out
        </a>
        <a href="{{ route('general-stock.index') }}" class="nav-item {{ request()->routeIs('general-stock*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">inventory_2</span> Stock
        </a>
        <a href="{{ route('analytics.index') }}" class="nav-item {{ request()->routeIs('analytics*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">analytics</span> Analitik
        </a>
    </nav>

    <script>
        // Show/hide sidebar & bottom nav based on screen width
        var checkWidth = function() {
            var sidebar = document.querySelector('.sidebar');
            var bottomNav = document.getElementById('bottomNav');
            if (window.innerWidth >= 768) {
                sidebar.style.display = 'block';
                bottomNav.style.display = 'none';
            } else {
                sidebar.style.display = 'none';
                bottomNav.style.display = 'flex';
            }
        };
        checkWidth();
        window.addEventListener('resize', checkWidth);
    </script>
    @stack('scripts')
</body>
</html>
