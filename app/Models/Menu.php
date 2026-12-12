<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kategori_menu_id', 'nama_menu', 'deskripsi', 'harga', 'is_available'])]
class Menu extends Model
{
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMenu::class, 'kategori_menu_id');
    }
}
