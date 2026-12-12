<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStatusPesananRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Urutan status yang diizinkan: status sekarang => status berikutnya.
     */
    private const ALUR_STATUS = [
        Order::STATUS_DIBAYAR => Order::STATUS_DIPROSES,
        Order::STATUS_DIPROSES => Order::STATUS_SELESAI,
    ];

    public function index(): View
    {
        return view('dapur.pesanan.index', [
            'pesanan' => Order::with('items.menu')
                ->whereIn('status', [Order::STATUS_DIBAYAR, Order::STATUS_DIPROSES])
                ->oldest()
                ->get(),
            'jumlahSelesai' => Order::where('status', Order::STATUS_SELESAI)->count(),
        ]);
    }

    public function update(UpdateStatusPesananRequest $request, Order $order): RedirectResponse
    {
        $statusBaru = $request->validated('status');

        if ((self::ALUR_STATUS[$order->status] ?? null) !== $statusBaru) {
            return back()->with('error', 'Status pesanan #'.$order->id.' tidak bisa diubah ke "'.$statusBaru.'" dari kondisi saat ini.');
        }

        $order->update(['status' => $statusBaru]);

        return redirect()->route('dapur.pesanan.index')
            ->with('success', 'Status pesanan #'.$order->id.' diubah menjadi '.$order->fresh()->statusLabel().'.');
    }
}
