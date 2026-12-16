<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama'      => 'Nasi Goreng Spesial',
                'harga'     => 20000,
                'kategori'  => 'Makanan',
                'tersedia'  => true,
                'deskripsi' => 'Nasi goreng bumbu rempah khas Bu Sari dengan telur mata sapi dan kerupuk.',
                'gambar'    => 'gambar/nasi-goreng.jpeg',
            ],
            [
                'nama'      => 'Mie Ayam Bakso',
                'harga'     => 18000,
                'kategori'  => 'Makanan',
                'tersedia'  => true,
                'deskripsi' => 'Mie kenyal dengan topping ayam kecap manis gurih dan bakso sapi.',
                'gambar'    => 'gambar/mie-ayam-bakso.jpeg',
            ],
            [
                'nama'      => 'Soto Ayam Lamongan',
                'harga'     => 17000,
                'kategori'  => 'Makanan',
                'tersedia'  => true,
                'deskripsi' => 'Soto ayam kuah kuning segar dengan taburan koya gurih.',
                'gambar'    => 'gambar/soto-ayam-lamongan.jpeg',
            ],
            [
                'nama'      => 'Bakso Urat',
                'harga'     => 19000,
                'kategori'  => 'Makanan',
                'tersedia'  => false,
                'deskripsi' => 'Bakso urat sapi kenyal dengan kuah kaldu sapi asli.',
                'gambar'    => 'gambar/bakso-urat.jpeg',
            ],
            [
                'nama'      => 'Es Teh Manis',
                'harga'     => 5000,
                'kategori'  => 'Minuman',
                'tersedia'  => true,
                'deskripsi' => 'Teh melati seduh asli dengan gula murni dan es batu.',
                'gambar'    => 'gambar/es-teh-manis.jpeg',
            ],
            [
                'nama'      => 'Es Jeruk Peras',
                'harga'     => 7000,
                'kategori'  => 'Minuman',
                'tersedia'  => true,
                'deskripsi' => 'Perasan jeruk segar alami tanpa pemanis buatan.',
                'gambar'    => 'gambar/es-jeruk-peras.jpeg',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}