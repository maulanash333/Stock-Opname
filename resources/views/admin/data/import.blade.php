<x-app-layout>
    <x-slot name="title">Import / Export</x-slot>

    <div class="page-header">
        <div>
            <h1>Import / Export Data</h1>
            <p class="subtitle">Upload Excel/CSV atau download data stock</p>
        </div>
    </div>

    @if(session('success'))
    <div class="card" style="background:#e8f5e9; border-color:#a5d6a7; color:#2e7d32;">
        {{ session('success') }}
    </div>
    @endif

    @if(session('import_debug'))
    <div class="card" style="background:#fff3e0; border-color:#ffcc80; font-size:12px;">
        <strong>Debug Import:</strong>
        @foreach(session('import_debug') as $key => $val)
            @if(is_array($val))
                <div>{{ $key }}: {{ json_encode($val) }}</div>
            @else
                <div>{{ $key }}: {{ $val }}</div>
            @endif
        @endforeach
    </div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <!-- Import -->
        <div class="card">
            <h3 style="font-weight:600; font-size:16px; margin-bottom:8px;">Import File</h3>
            <p style="font-size:13px; color:#888; margin-bottom:16px;">Upload Excel/CSV untuk mengganti seluruh data stock. Header otomatis terdeteksi.</p>
            <form method="POST" action="{{ route('data.import.process') }}" enctype="multipart/form-data">
                @csrf
                <div class="upload-zone" onclick="document.getElementById('fileInput').click()" style="margin-bottom:12px;">
                    <span class="material-symbols-outlined">cloud_upload</span>
                    <p>Klik atau tarik file ke sini</p>
                </div>
                <input type="file" id="fileInput" name="file" accept=".csv,.xlsx,.xls" class="file-input-hidden" onchange="this.form.submit()" required />
                <p style="font-size:11px; color:#c62828;"><strong>Peringatan:</strong> Import akan menghapus semua data lama dan menggantinya dengan yang baru.</p>
            </form>
        </div>

        <!-- Actions -->
        <div style="display:flex; flex-direction:column; gap:12px;">
            <div class="card">
                <h3 style="font-weight:600; font-size:16px; margin-bottom:4px;">Download Template</h3>
                <p style="font-size:13px; color:#888; margin-bottom:12px;">Template CSV untuk diisi data stock</p>
                <a href="{{ route('data.template') }}" class="btn-secondary">Download Template</a>
            </div>
            <div class="card">
                <h3 style="font-weight:600; font-size:16px; margin-bottom:4px;">Export Data</h3>
                <p style="font-size:13px; color:#888; margin-bottom:12px;">Download seluruh data stock sebagai Excel</p>
                <a href="{{ route('data.export') }}" class="btn-secondary">Export Excel</a>
            </div>
            <div class="card" style="border-color:#ffcdd2;">
                <h3 style="font-weight:600; font-size:16px; margin-bottom:4px; color:#c62828;">Hapus Semua Data</h3>
                <p style="font-size:13px; color:#888; margin-bottom:12px;">Hapus inventory dan riwayat transaksi</p>
                <form method="POST" action="{{ route('data.clear') }}" onsubmit="return confirm('Yakin ingin menghapus SEMUA data?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="padding:10px 20px; background:#c62828; color:white; border:none; border-radius:8px; font-family:'Inter',sans-serif; font-size:13px; font-weight:600; cursor:pointer;">Hapus Semua</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
