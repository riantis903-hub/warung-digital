<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    private function dataMenu(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Nasi Goreng Spesial',
                'harga' => 18000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'gambar/nasi-goreng.jpeg',
                'deskripsi' => 'Nasi goreng dengan ayam suwir, telur ceplok, acar, dan kerupuk.'
            ],
            [
                'id' => 2,
                'nama' => 'Mie Ayam Bakso',
                'harga' => 15000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'gambar/mie-ayam-bakso.jpeg',
                'deskripsi' => 'Mie kuning kenyal dengan topping ayam kecap dan dua butir bakso sapi.'
            ],
            [
                'id' => 3,
                'nama' => 'Soto Ayam Lamongan',
                'harga' => 16000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'gambar/soto-ayam-lamongan.jpeg',
                'deskripsi' => 'Kuah kuning gurih dengan suwiran ayam, soun, telur rebus, dan koya.'
            ],
            [
                'id' => 4,
                'nama' => 'Bakso Urat Komplit',
                'harga' => 17000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'gambar' => 'gambar/bakso-urat.jpeg',
                'deskripsi' => 'Bakso urat besar dengan mie, bihun, tahu bakso, dan kuah kaldu sapi.'
            ],
            [
                'id' => 5,
                'nama' => 'Es Teh Manis',
                'harga' => 5000,
                'kategori' => 'Minuman',
                'tersedia' => true,
                'gambar' => 'gambar/es-teh-manis.jpeg',
                'deskripsi' => 'Teh melati segar diseduh hangat lalu disajikan dingin dengan es batu.'
            ],
            [
                'id' => 6,
                'nama' => 'Es Jeruk Peras',
                'harga' => 7000,
                'kategori' => 'Minuman',
                'tersedia' => true,
                'gambar' => 'gambar/es-jeruk-peras.jpeg',
                'deskripsi' => 'Perasan jeruk manis asli tanpa pemanis buatan.'
            ],
        ];
    }

    public function index()
    {
        return view('menu.index', ['daftarMenu' => $this->dataMenu()]);
    }

    public function show(int $id)
    {
        $menu = collect($this->dataMenu())->firstWhere('id', $id);
        abort_if(! $menu, 404);

        return view('menu.show', compact('menu'));
    }
}