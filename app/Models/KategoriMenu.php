<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_kategori'])]
class KategoriMenu extends Model
{
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}
