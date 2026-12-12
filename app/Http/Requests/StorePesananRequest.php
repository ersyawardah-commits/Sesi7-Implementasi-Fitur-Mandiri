<?php

namespace App\Http\Requests;

use App\Models\Menu;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses dibatasi oleh middleware role:pelanggan pada route.
        return true;
    }

    /**
     * Input form: jumlah[<id menu>] = angka. Menu dengan jumlah 0 dianggap tidak dipesan.
     */
    public function rules(): array
    {
        return [
            'jumlah' => ['required', 'array'],
            'jumlah.*' => ['nullable', 'integer', 'min:0', 'max:20'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $dipesan = $this->pesanan();

                if ($dipesan->isEmpty()) {
                    $validator->errors()->add('jumlah', 'Pilih minimal satu menu dengan jumlah minimal 1.');

                    return;
                }

                $jumlahTersedia = Menu::whereIn('id', $dipesan->keys())
                    ->where('is_available', true)
                    ->count();

                if ($jumlahTersedia !== $dipesan->count()) {
                    $validator->errors()->add('jumlah', 'Ada menu yang sudah tidak tersedia. Muat ulang halaman menu.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah.required' => 'Pilih minimal satu menu.',
            'jumlah.*.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.*.min' => 'Jumlah tidak boleh negatif.',
            'jumlah.*.max' => 'Jumlah maksimal :max per menu.',
        ];
    }

    /**
     * Daftar menu yang dipesan: [id_menu => jumlah], hanya yang jumlahnya > 0.
     *
     * @return \Illuminate\Support\Collection<int, int>
     */
    public function pesanan()
    {
        return collect($this->input('jumlah', []))
            ->map(fn ($jumlah) => (int) $jumlah)
            ->filter(fn (int $jumlah) => $jumlah > 0);
    }
}
