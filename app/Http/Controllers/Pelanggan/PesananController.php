<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePesananRequest;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function store(StorePesananRequest $request): RedirectResponse
    {
        $pelanggan = session('pelanggan');
        $pesanan = $request->pesanan();

        $order = DB::transaction(function () use ($pelanggan, $pesanan) {
            $order = Order::create([
                'nama_pelanggan' => $pelanggan['nama'],
                'nomor_hp' => $pelanggan['nomor_hp'],
                'total_harga' => 0,
                'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
            ]);

            $total = 0;

            // Harga dibaca dari database, bukan dari input form.
            foreach (Menu::whereIn('id', $pesanan->keys())->get() as $menu) {
                $jumlah = $pesanan[$menu->id];
                $subtotal = $menu->harga * $jumlah;

                $order->items()->create([
                    'menu_id' => $menu->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update(['total_harga' => $total]);

            return $order;
        });

        return redirect()->route('pelanggan.pesanan.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran di kasir.');
    }

    public function show(Order $order): View
    {
        // Pelanggan hanya boleh melihat pesanannya sendiri.
        abort_unless($order->nomor_hp === session('pelanggan.nomor_hp'), 403);

        return view('pelanggan.pesanan.ringkasan', [
            'order' => $order->load('items.menu'),
        ]);
    }
}
