@extends('kasir.layout', ['active' => 'pembayaran'])

@section('title', 'Konfirmasi Pembayaran')
@section('heading', 'Pesanan Masuk & Pembayaran')

@section('content')
<style>
    .summary { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
    .chip { background: white; padding: 10px 16px; border-radius: 999px; box-shadow: 0 4px 14px #633b1912; font-size: 14px; }
    .chip strong { color: #c56b18; font-size: 16px; }
    .orders { display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 20px; }
    .order-body { display: grid; grid-template-columns: 1.2fr 1fr; gap: 8px 28px; padding-bottom: 8px; }
    .order-body .pay { border-left: 1px dashed #ecd9b8; padding-top: 10px; }
    @media (max-width: 900px) { .order-body { grid-template-columns: 1fr; } .order-body .pay { border-left: 0; border-top: 1px dashed #ecd9b8; } }
    .order { background: white; border-radius: 20px; box-shadow: 0 10px 30px #633b1914; overflow: hidden; border-top: 6px solid #ed8b24; }
    .order-head { padding: 18px 22px 8px; display: flex; justify-content: space-between; gap: 10px; align-items: flex-start; }
    .order-id { font-size: 13px; font-weight: bold; color: #c56b18; background: #fff0c2; padding: 4px 10px; border-radius: 999px; }
    .order-name { font-size: 18px; font-weight: bold; margin: 6px 0 2px; }
    .order-meta { font-size: 13px; color: #8a6d55; }
    .badge { font-size: 12px; padding: 5px 11px; border-radius: 999px; background: #fff0c2; color: #8a5a00; font-weight: bold; white-space: nowrap; }
    .lines { padding: 6px 22px; }
    .line { display: flex; justify-content: space-between; gap: 10px; padding: 9px 0; border-bottom: 1px dashed #ecd9b8; font-size: 14px; }
    .line:last-child { border-bottom: 0; }
    .line .qty { color: #c56b18; font-weight: bold; margin-right: 6px; }
    .total { display: flex; justify-content: space-between; align-items: center; margin: 8px 22px 0; padding: 14px 18px; background: #fff6df; border-radius: 14px; }
    .total span { font-size: 13px; color: #8a6d55; }
    .total strong { font-size: 22px; color: #b95d0b; }
    .pay { padding: 18px 22px 22px; }
    .pay-label { font-size: 13px; font-weight: bold; color: #8a6d55; margin: 0 0 8px; display: block; }
    .methods { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .method input { position: absolute; opacity: 0; pointer-events: none; }
    .method span { display: block; text-align: center; padding: 11px 6px; border: 2px solid #ecd9b8; border-radius: 12px; cursor: pointer; font-size: 14px; background: #fffdf8; transition: .15s; }
    .method span:hover { border-color: #ed8b24; }
    .method input:checked + span { border-color: #ed8b24; background: #fff0c2; font-weight: bold; color: #8a4a00; }
    .method input:focus-visible + span { outline: 2px solid #633b19; }
    .nominal { display: flex; align-items: center; border: 2px solid #ecd9b8; border-radius: 12px; background: #fffdf8; margin-bottom: 14px; overflow: hidden; }
    .nominal b { padding: 0 14px; color: #8a6d55; background: #fff0c2; align-self: stretch; display: flex; align-items: center; }
    .nominal input { border: 0; background: transparent; padding: 12px; font-size: 16px; font-weight: bold; width: 100%; outline: none; }
    .pay button { width: 100%; padding: 14px; font-size: 15px; border-radius: 12px; }
    .empty-box { text-align: center; padding: 42px 20px; background: white; border-radius: 20px; margin-top: 20px; color: #8a6d55; }
    .empty-box .big { font-size: 46px; }
    .method-tag { background: #dbe9ff; color: #1f4f99; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
    .panel h3 { margin-top: 0; }
</style>

@if ($errors->any())
    <div class="alert error">
        <strong>Pembayaran belum tersimpan:</strong>
        <ul style="margin:6px 0 0; padding-left:18px">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="summary">
    <div class="chip">🕒 Menunggu pembayaran: <strong>{{ $menunggu->count() }}</strong></div>
    <div class="chip">💳 Pembayaran terbaru: <strong>{{ $riwayat->count() }}</strong></div>
</div>

@if ($menunggu->isEmpty())
    <div class="empty-box">
        <div class="big">🎉</div>
        <p>Tidak ada pesanan yang menunggu pembayaran.</p>
    </div>
@else
    <div class="orders">
        @foreach ($menunggu as $order)
            <article class="order">
                <div class="order-head">
                    <div>
                        <span class="order-id">Pesanan #{{ $order->id }}</span>
                        <div class="order-name">{{ $order->nama_pelanggan }}</div>
                        <div class="order-meta">📱 {{ $order->nomor_hp }} · {{ $order->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <span class="badge">{{ $order->statusLabel() }}</span>
                </div>

                <div class="order-body">
                <div>
                <div class="lines">
                    @foreach ($order->items as $item)
                        <div class="line">
                            <div><span class="qty">{{ $item->jumlah }}x</span>{{ $item->menu->nama_menu }}</div>
                            <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="total">
                    <span>Total tagihan</span>
                    <strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                </div>

                </div>

                <form class="pay" action="{{ route('kasir.pembayaran.store', $order) }}" method="POST">
                    @csrf
                    <span class="pay-label">Metode pembayaran</span>
                    <div class="methods" style="margin-bottom:14px; position:relative">
                        @foreach (['tunai' => '💵 Tunai', 'qris' => '📱 QRIS', 'transfer' => '🏦 Transfer'] as $nilai => $label)
                            <label class="method">
                                <input type="radio" name="metode" value="{{ $nilai }}" @checked(old('metode') === $nilai)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    <label class="pay-label" for="bayar-{{ $order->id }}" style="margin-top:0">Nominal dibayar</label>
                    <div class="nominal">
                        <b>Rp</b>
                        <input type="number" id="bayar-{{ $order->id }}" name="jumlah_dibayar"
                               value="{{ old('jumlah_dibayar', $order->total_harga) }}">
                    </div>

                    <button type="submit">✅ Konfirmasi Pembayaran</button>
                </form>
                </div>
            </article>
        @endforeach
    </div>
@endif

<div class="panel" style="margin-top:28px">
    <h3>Riwayat Pembayaran Terbaru</h3>
    <table>
        <thead>
            <tr><th>Pesanan</th><th>Metode</th><th class="num">Dibayar</th><th>Waktu</th><th>Status Pesanan</th></tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $bayar)
                <tr>
                    <td>#{{ $bayar->order_id }}</td>
                    <td><span class="method-tag">{{ strtoupper($bayar->metode) }}</span></td>
                    <td class="num">Rp {{ number_format($bayar->jumlah_dibayar, 0, ',', '.') }}</td>
                    <td>{{ $bayar->dibayar_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $bayar->order->statusLabel() }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
