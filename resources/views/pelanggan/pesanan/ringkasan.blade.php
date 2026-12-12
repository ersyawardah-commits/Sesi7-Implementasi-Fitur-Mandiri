<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Pesanan - Mie Djotek</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #fff8e9; color: #422b1c; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px; flex-wrap: wrap; padding: 22px 7%; background: #ffda70;
        }
        header h1 { margin: 0; }
        main { max-width: 760px; margin: auto; padding: 32px 22px; }
        .panel { background: white; padding: 24px; border-radius: 20px; box-shadow: 0 8px 25px #633b1910; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { padding: 11px 8px; text-align: left; border-bottom: 1px solid #f0e2c8; }
        th { background: #fff0c2; }
        .num { text-align: right; }
        .tag { background: #fff0c2; display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; background: #d9f5df; color: #1c6b34; }
        .btn { border: 0; border-radius: 10px; padding: 11px 15px; background: #ed8b24; color: white; font-weight: bold; text-decoration: none; display: inline-block; }
        .total { font-size: 20px; font-weight: bold; color: #b95d0b; }
    </style>
</head>
<body>
<header>
    <h1>🍜 Mie Djotek</h1>
    <a class="btn" href="{{ route('menu.pelanggan') }}">Kembali ke Menu</a>
</header>

<main>
    @if (session('success'))
        <div class="alert">✅ {{ session('success') }}</div>
    @endif

    <div class="panel">
        <h2 style="margin-top:0">Pesanan #{{ $order->id }}</h2>
        <p>Atas nama <strong>{{ $order->nama_pelanggan }}</strong> ({{ $order->nomor_hp }})</p>
        <p>Status: <span class="tag">{{ $order->statusLabel() }}</span></p>

        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="num">Harga</th>
                    <th class="num">Jumlah</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->menu->nama_menu }}</td>
                        <td class="num">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="num">{{ $item->jumlah }}</td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total" style="text-align:right">Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
    </div>
</main>
</body>
</html>
