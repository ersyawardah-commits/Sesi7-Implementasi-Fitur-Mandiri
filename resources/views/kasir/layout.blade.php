<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Mie Djotek</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #fff8e9; color: #422b1c; }
        aside {
            position: fixed; inset: 0 auto 0 0; width: 235px;
            padding: 28px 18px; background: #633b19; color: white;
        }
        aside h2 { margin-top: 0; }
        aside p { color: #f8dfb4; }
        aside a { display: block; padding: 13px; margin: 8px 0; color: white; text-decoration: none; border-radius: 10px; }
        aside a.active { background: #ed8b24; }
        main { margin-left: 235px; padding: 32px; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .panel { background: white; padding: 24px; border-radius: 18px; box-shadow: 0 8px 25px #633b1910; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #f0e2c8; vertical-align: top; }
        th { background: #fff0c2; }
        .tag { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; background: #fff0c2; }
        .tag.ok { background: #d9f5df; color: #1c6b34; }
        .tag.off { background: #f3dcdc; color: #8a2a2a; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-top: 18px; }
        .alert.success { background: #d9f5df; color: #1c6b34; }
        .alert.error { background: #f8dcdc; color: #8a2a2a; }
        label { display: block; font-weight: bold; margin: 16px 0 6px; }
        input[type=text], input[type=number], select, textarea {
            width: 100%; padding: 11px 12px; border: 1px solid #d8bd94; border-radius: 10px; font: inherit; background: #fffdf8;
        }
        .invalid { border-color: #c0392b !important; }
        .field-error { color: #b03a2e; font-size: 13px; margin-top: 4px; }
        button, .btn { border: 0; padding: 10px 16px; border-radius: 10px; background: #ed8b24; color: white; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn.dark { background: #633b19; }
        .btn.danger { background: #b03a2e; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .num { text-align: right; }
        @media (max-width: 650px) {
            aside { position: static; width: auto; }
            main { margin: 0; padding: 20px; }
        }
    </style>
</head>
<body>
<aside>
    <h2>🍜 Mie Djotek</h2>
    <p>Panel Kasir / Admin</p>
    <a href="{{ route('dashboard.kasir') }}" class="{{ ($active ?? '') === 'dashboard' ? 'active' : '' }}">📊 Dashboard</a>
    @if (Route::has('kasir.pembayaran.index'))
        <a href="{{ route('kasir.pembayaran.index') }}" class="{{ ($active ?? '') === 'pembayaran' ? 'active' : '' }}">🧾 Pesanan Masuk</a>
        <a href="{{ route('kasir.pembayaran.index') }}">💳 Konfirmasi Pembayaran</a>
    @else
        <a href="#" onclick="return false">🧾 Pesanan Masuk</a>
        <a href="#" onclick="return false">💳 Konfirmasi Pembayaran</a>
    @endif
    <a href="{{ route('kasir.menu.index') }}" class="{{ ($active ?? '') === 'menu' ? 'active' : '' }}">🍜 Kelola Menu</a>
</aside>

<main>
    <div class="top">
        <div>
            <h1>@yield('heading')</h1>
            <p>Halo, {{ session('username') }}.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert error">⚠️ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
