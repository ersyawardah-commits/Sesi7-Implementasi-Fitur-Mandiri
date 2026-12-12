<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\KonfirmasiPembayaranRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        return view('kasir.pembayaran.index', [
            'menunggu' => Order::with('items.menu')
                ->where('status', Order::STATUS_MENUNGGU_PEMBAYARAN)
                ->oldest()
                ->get(),
            'riwayat' => Payment::with('order')
                ->latest('dibayar_at')
                ->limit(10)
                ->get(),
        ]);
    }

    public function store(KonfirmasiPembayaranRequest $request, Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_MENUNGGU_PEMBAYARAN) {
            return back()->with('error', 'Pesanan #'.$order->id.' sudah dibayar sebelumnya.');
        }

        DB::transaction(function () use ($request, $order) {
            Payment::create([
                'order_id' => $order->id,
                'user_id' => session('user_id'),
                'metode' => $request->validated('metode'),
                'jumlah_dibayar' => $request->validated('jumlah_dibayar'),
                'dibayar_at' => now(),
            ]);

            $order->update(['status' => Order::STATUS_DIBAYAR]);
        });

        return redirect()->route('kasir.pembayaran.index')
            ->with('success', 'Pembayaran pesanan #'.$order->id.' berhasil dikonfirmasi. Pesanan diteruskan ke dapur.');
    }
}
