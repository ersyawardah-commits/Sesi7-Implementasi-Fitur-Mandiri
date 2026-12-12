<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Dapur Mie Djotek</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #fff8e9; color: #422b1c; }
        header {
            padding: 22px 6%; background: #ffda70;
            display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;
        }
        header h1 { margin: 0; }
        main { max-width: 1100px; margin: auto; padding: 32px 22px; }
        .stats { display: flex; gap: 12px; flex-wrap: wrap; margin: 8px 0 22px; }
        .chip { background: white; padding: 10px 16px; border-radius: 999px; box-shadow: 0 4px 14px #633b1912; font-size: 14px; }
        .chip strong { color: #c56b18; font-size: 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
        .card { background: white; padding: 22px; border-radius: 20px; box-shadow: 0 10px 30px #633b1914; border-top: 6px solid #ed8b24; }
        .card.proses { border-top-color: #3b82d6; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
        .oid { font-size: 13px; font-weight: bold; color: #c56b18; background: #fff0c2; padding: 4px 10px; border-radius: 999px; }
        .name { font-size: 18px; font-weight: bold; margin: 8px 0 2px; }
        .meta { font-size: 13px; color: #8a6d55; }
        .tag { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: bold; background: #fff0c2; color: #8a5a00; white-space: nowrap; }
        .tag.proses { background: #dbe9ff; color: #1f4f99; }
        .items { list-style: none; padding: 0; margin: 14px 0 18px; }
        .items li { display: flex; align-items: center; gap: 10px; padding: 9px 0; border-bottom: 1px dashed #ecd9b8; font-size: 15px; }
        .items li:last-child { border-bottom: 0; }
        .qty { min-width: 38px; text-align: center; background: #fff0c2; color: #b95d0b; font-weight: bold; border-radius: 10px; padding: 4px 0; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; }
        .alert.success { background: #d9f5df; color: #1c6b34; }
        .alert.error { background: #f8dcdc; color: #8a2a2a; }
        button, .btn { border: 0; padding: 12px 16px; border-radius: 12px; background: #ed8b24; color: white; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .card button { width: 100%; padding: 14px; font-size: 15px; }
        .card.proses button { background: #2f9e5b; }
        .dark { background: #633b19; }
        .empty { padding: 42px 20px; border: 1px dashed #d8bd94; border-radius: 20px; text-align: center; background: white; color: #8a6d55; }
    </style>
</head>
<body>
<header>
    <h1>🍜 Mie Djotek — Dapur</h1>
    <div style="display:flex; gap:10px">
        <a class="btn dark" href="{{ route('dashboard.dapur') }}">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="dark" type="submit">Logout</button>
        </form>
    </div>
</header>

<main>
    <h2 style="margin-bottom:4px">Daftar Pesanan</h2>
    <p style="margin-top:0">Pesanan yang sudah dibayar dan perlu disiapkan.</p>

    <div class="stats">
        <div class="chip">🕒 Perlu diproses: <strong>{{ $pesanan->where('status', 'dibayar')->count() }}</strong></div>
        <div class="chip">🍳 Sedang diproses: <strong>{{ $pesanan->where('status', 'diproses')->count() }}</strong></div>
        <div class="chip">✅ Selesai: <strong>{{ $jumlahSelesai }}</strong></div>
    </div>

    @if (session('success'))
        <div class="alert success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert error">⚠️ {{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    @if ($pesanan->isEmpty())
        <div class="empty">
            <div style="font-size:48px">🍜</div>
            <p>Belum ada pesanan yang perlu diproses.</p>
        </div>
    @else
        <div class="grid">
            @foreach ($pesanan as $order)
                <section class="card {{ $order->status === 'diproses' ? 'proses' : '' }}">
                    <div class="top">
                        <div>
                            <span class="oid">Pesanan #{{ $order->id }}</span>
                            <div class="name">{{ $order->nama_pelanggan }}</div>
                            <div class="meta">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <span class="tag {{ $order->status === 'diproses' ? 'proses' : '' }}">{{ $order->statusLabel() }}</span>
                    </div>

                    <ul class="items">
                        @foreach ($order->items as $item)
                            <li><span class="qty">{{ $item->jumlah }}x</span> {{ $item->menu->nama_menu }}</li>
                        @endforeach
                    </ul>

                    <form action="{{ route('dapur.pesanan.update', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        @if ($order->status === 'dibayar')
                            <input type="hidden" name="status" value="diproses">
                            <button type="submit">🍳 Mulai Proses</button>
                        @else
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit">✅ Tandai Selesai</button>
                        @endif
                    </form>
                </section>
            @endforeach
        </div>
    @endif
</main>
</body>
</html>
