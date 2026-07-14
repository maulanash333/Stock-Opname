<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p class="subtitle">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div class="label">Total Item</div>
            <div class="value">{{ $totalItems }}</div>
            <div class="sub">Di inventory</div>
        </div>
        <div class="summary-card">
            <div class="label">Transaksi Hari Ini</div>
            <div class="value">{{ $todayTransactions }}</div>
            <div class="sub">{{ number_format($todayTotalQty, 1) }} qty keluar</div>
        </div>
        <div class="summary-card">
            <div class="label">Low Stock Alert</div>
            <div class="value">{{ $lowStockCount }}</div>
            <div class="sub">Item perlu restock</div>
        </div>
        <div class="summary-card">
            <div class="label">Peran</div>
            <div class="value" style="font-size:20px;">{{ Auth::user()->isAdmin() ? 'Admin' : 'Staff' }}</div>
            <div class="sub">Level akses</div>
        </div>
    </div>

    @if(Auth::user()->isAdmin())
    <div class="card">
        <h3 style="font-weight:600; font-size:14px; margin-bottom:12px;">Admin Menu</h3>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
            <a href="{{ route('admin.inventory.index') }}" class="btn-secondary">Kelola Item</a>
            <a href="{{ route('data.import') }}" class="btn-secondary">Import Data</a>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Pengguna</a>
            <a href="{{ route('data.export') }}" class="btn-secondary">Export Excel</a>
        </div>
    </div>
    @endif

    <div class="card">
        <h3 style="font-weight:600; font-size:14px; margin-bottom:12px;">Menu Cepat</h3>
        <div style="display:flex; flex-wrap:wrap; gap:8px;">
            <a href="{{ route('out-stock.index') }}" class="btn-secondary">
                <span class="material-symbols-outlined">assignment</span> Catat Out Stock
            </a>
            <a href="{{ route('general-stock.index') }}" class="btn-secondary">
                <span class="material-symbols-outlined">inventory_2</span> Lihat Stock
            </a>
            <a href="{{ route('analytics.index') }}" class="btn-secondary">
                <span class="material-symbols-outlined">analytics</span> Analytics
            </a>
        </div>
    </div>
</x-app-layout>
