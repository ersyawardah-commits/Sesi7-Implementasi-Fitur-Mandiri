<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses dibatasi oleh middleware role:kasir pada route.
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_menu' => [
                'required', 'string', 'max:100',
                Rule::unique('menus', 'nama_menu')->ignore($this->route('menu')),
            ],
            'kategori_menu_id' => ['required', 'exists:kategori_menus,id'],
            'harga' => ['required', 'integer', 'min:1000'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'is_available' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka bulat.',
            'harga.min' => 'Harga minimal Rp :min.',
            'nama_menu.unique' => 'Nama menu sudah dipakai.',
            'kategori_menu_id.exists' => 'Kategori yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_menu' => 'Nama menu',
            'kategori_menu_id' => 'Kategori',
            'harga' => 'Harga',
            'deskripsi' => 'Deskripsi',
            'is_available' => 'Status',
        ];
    }
}
