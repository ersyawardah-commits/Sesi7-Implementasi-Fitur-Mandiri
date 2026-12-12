<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KonfirmasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses dibatasi oleh middleware role:kasir pada route.
        return true;
    }

    public function rules(): array
    {
        return [
            'metode' => ['required', 'in:tunai,qris,transfer'],
            // Nominal tidak boleh kurang dari total tagihan pesanan.
            'jumlah_dibayar' => ['required', 'integer', 'min:'.$this->route('order')->total_harga],
        ];
    }

    public function messages(): array
    {
        return [
            'metode.required' => 'Metode pembayaran wajib dipilih.',
            'metode.in' => 'Metode pembayaran tidak valid.',
            'jumlah_dibayar.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_dibayar.integer' => 'Nominal pembayaran harus berupa angka bulat.',
            'jumlah_dibayar.min' => 'Nominal pembayaran kurang dari total tagihan (minimal Rp :min).',
        ];
    }
}
