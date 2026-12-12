<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $mie = KategoriMenu::firstOrCreate(['nama_kategori' => 'Mie']);
        $minuman = KategoriMenu::firstOrCreate(['nama_kategori' => 'Minuman']);

        $menus = [
            [$mie, 'Mie Djotek Original', 'Mie dengan bumbu khas Mie Djotek.', 15000],
            [$mie, 'Mie Djotek Pedas', 'Mie untuk pencinta rasa pedas.', 17000],
            [$minuman, 'Es Teh Manis', 'Pilihan minuman pendamping makanan.', 5000],
        ];

        foreach ($menus as [$kategori, $nama, $deskripsi, $harga]) {
            Menu::updateOrCreate(
                ['nama_menu' => $nama],
                [
                    'kategori_menu_id' => $kategori->id,
                    'deskripsi' => $deskripsi,
                    'harga' => $harga,
                    'is_available' => true,
                ],
            );
        }
    }
}
