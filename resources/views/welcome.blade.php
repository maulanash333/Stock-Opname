<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Stock Opname') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0,1" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f9f9f9;
            color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            text-align: center;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: #2d3e50;
            margin-bottom: 8px;
        }
        .subtitle { font-size: 16px; color: #888; margin-bottom: 40px; }

        .landing-card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 16px;
            padding: 40px 32px;
            max-width: 360px;
            width: 100%;
        }

        .btn {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 14px; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: all 0.2s; text-decoration: none;
        }
        .btn:active { transform: scale(0.98); }
        .btn-primary { background: #2d3e50; color: white; border: none; }
        .btn-outline { background: white; color: #2d3e50; border: 1px solid #2d3e50; margin-top: 12px; }

        .features { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 32px; }
        .feature-item { text-align: center; }
        .feature-item .material-symbols-outlined { font-size: 32px; color: #2d3e50; margin-bottom: 4px; }
        .feature-item p { font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="brand">Stock Opname</div>
    <p class="subtitle">Catat pemakaian stock harian dengan presisi</p>

    <div class="landing-card">
        <a href="{{ route('login') }}" class="btn btn-primary">
            <span class="material-symbols-outlined">login</span> Masuk
        </a>
        <a href="{{ route('register') }}" class="btn btn-outline">
            <span class="material-symbols-outlined">person_add</span> Daftar
        </a>
    </div>

    <div class="features">
        <div class="feature-item">
            <span class="material-symbols-outlined">assignment</span>
            <p>Out Stock</p>
        </div>
        <div class="feature-item">
            <span class="material-symbols-outlined">inventory_2</span>
            <p>Inventory</p>
        </div>
        <div class="feature-item">
            <span class="material-symbols-outlined">analytics</span>
            <p>Analytics</p>
        </div>
        <div class="feature-item">
            <span class="material-symbols-outlined">upload_file</span>
            <p>Import Excel</p>
        </div>
    </div>
</body>
</html>
