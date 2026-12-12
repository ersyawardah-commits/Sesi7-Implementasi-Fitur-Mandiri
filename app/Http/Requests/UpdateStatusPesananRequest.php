<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses dibatasi oleh middleware role:dapur pada route.
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:diproses,selesai'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status baru wajib diisi.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
