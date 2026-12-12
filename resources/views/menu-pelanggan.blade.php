
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Mie Djotek</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #fff8e9; color: #422b1c; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px; flex-wrap: wrap; padding: 22px 7%;
            background: #ffda70;
        }
        header h1 { margin: 0; }
        main { max-width: 1050px; margin: auto; padding: 32px 22px; }
        .welcome { margin-bottom: 28px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .item { background: white; padding: 22px; border-radius: 20px; box-shadow: 0 8px 25px #633b1910; }
        .food { font-size: 58px; }
        .price { font-weight: bold; color: #b95d0b; }
        .tag { background: #fff0c2; display: inline-block; padding: 6px 10px; border-radius: 20px; font-size: 12px; }
        button { border: 0; border-radius: 10px; padding: 11px 15px; background: #ed8b24; color: white; font-weight: bold; cursor: pointer; }
        .logout { background: #633b19; }
        .qty { width: 80px; padding: 9px; border: 1px solid #d8bd94; border-radius: 10px; font: inherit; }
        .alert { padding: 14px 18px; border-radius: 12px; margin-bottom: 18px; background: #f8dcdc; color: #8a2a2a; }
        .alert ul { margin: 0; padding-left: 18px; }
        .bar { position: sticky; bottom: 0; margin-top: 24px; padding: 16px 20px; background: white; border-radius: 16px;
               box-shadow: 0 -4px 20px #633b1920; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
    </style>
</head>
<body>
<header>
    <h1>🍜 Mie Djotek</h1>
    <form action="{{ route('pelanggan.logout') }}" method="POST">
        @csrf
        <button class="logout" type="submit">Keluar</button>
    </form>
</header>

<main>
    <div class="welcome">
        <span class="tag">Pelanggan</span>
        <h2>Halo, {{ $pelanggan['nama'] }}! 👋</h2>
        <p>Selamat datang. Silakan lihat pilihan menu Mie Djotek.</p>
        <p>WhatsApp: {{ $pelanggan['nomor_hp'] }}</p>
    </div>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pelanggan.pesanan.store') }}" method="POST">
        @csrf
        <div class="grid">
            @forelse ($menus as $menu)
                <article class="item">
                    <div class="food">{{ $menu->kategori->nama_kategori === 'Minuman' ? '🥤' : '🍜' }}</div>
                    <h3>{{ $menu->nama_menu }}</h3>
                    <p>{{ $menu->deskripsi }}</p>
                    <p class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    <span class="tag">{{ $menu->kategori->nama_kategori }}</span>
                    <p>
                        <label for="jumlah-{{ $menu->id }}">Jumlah:</label>
                        <input class="qty" type="number" min="0" max="20" id="jumlah-{{ $menu->id }}"
                               name="jumlah[{{ $menu->id }}]" data-harga="{{ $menu->harga }}"
                               value="{{ old('jumlah.'.$menu->id, 0) }}">
                    </p>
                </article>
            @empty
                <p>Belum ada menu yang tersedia.</p>
            @endforelse
        </div>

        <div class="bar">
            <strong>Total: <span id="total">Rp 0</span></strong>
            <button type="submit">Konfirmasi Pesanan</button>
        </div>
    </form>
</main>

<script>
    const inputs = document.querySelectorAll('.qty');
    const total = document.getElementById('total');
    function hitungTotal() {
        let jumlah = 0;
        inputs.forEach(i => jumlah += (parseInt(i.value) || 0) * parseInt(i.dataset.harga));
        total.textContent = 'Rp ' + jumlah.toLocaleString('id-ID');
    }
    inputs.forEach(i => i.addEventListener('input', hitungTotal));
    hitungTotal();
</script>
</body>
</html>
