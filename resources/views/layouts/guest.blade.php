<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .font-display { font-family: 'Playfair Display', serif; }

        .auth-container {
            width: 100%;
            max-width: 400px;
        }
        .auth-brand {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #2d3e50;
            text-align: center;
            margin-bottom: 4px;
        }
        .auth-sub {
            font-size: 14px;
            color: #888;
            text-align: center;
            margin-bottom: 24px;
        }
        .auth-card {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 16px;
            padding: 28px 24px;
        }

        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: #555; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input {
            width: 100%; padding: 12px 14px; border: 1px solid #e5e5e5;
            border-radius: 8px; font-family: 'Inter', sans-serif;
            font-size: 15px; background: white; transition: border 0.2s;
        }
        .form-input:focus { outline: none; border-color: #2d3e50; box-shadow: 0 0 0 3px rgba(45,62,80,0.08); }
        .form-error { color: #c62828; font-size: 12px; margin-top: 4px; }

        .btn-primary {
            width: 100%; padding: 14px; background: #2d3e50; color: white;
            border: none; border-radius: 10px; font-family: 'Inter', sans-serif;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: all 0.2s; display: flex; align-items: center;
            justify-content: center; gap: 8px;
        }
        .btn-primary:active { transform: scale(0.98); }

        .auth-link { font-size: 13px; color: #888; text-align: center; margin-top: 16px; }
        .auth-link a { color: #2d3e50; font-weight: 600; text-decoration: none; }
        .auth-link a:hover { text-decoration: underline; }

        .toast {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%) translateY(-100px);
            background: #2d3e50; color: white; padding: 12px 20px; border-radius: 10px;
            font-size: 14px; font-weight: 500; z-index: 200;
            transition: transform 0.4s ease; max-width: 400px; width: calc(100% - 40px);
            text-align: center;
        }
        .toast.show { transform: translateX(-50%) translateY(0); }
        .toast.error { background: #c62828; }

        .checkbox-group { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .checkbox-group input[type="checkbox"] { width: 16px; height: 16px; accent-color: #2d3e50; }
        .checkbox-group label { font-size: 13px; color: #666; }
    </style>
</head>
<body>

    @if (session('error'))
    <div class="toast show error" id="t">{{ session('error') }}</div>
    <script>setTimeout(function(){ document.getElementById('t')?.classList.remove('show'); }, 4000);</script>
    @endif
    @if (session('status'))
    <div class="toast show" id="t">{{ session('status') }}</div>
    <script>setTimeout(function(){ document.getElementById('t')?.classList.remove('show'); }, 4000);</script>
    @endif

    <div class="auth-container">
        <div class="auth-brand">Stock Opname</div>
        <div class="auth-sub">Catat pemakaian stock harian</div>
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

    @stack('scripts')
</body>
</html>
