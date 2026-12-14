<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesanController extends Controller
{
    private array $daftarMenu = [
        'Nasi Goreng Spesial',
        'Mie Ayam Bakso',
        'Soto Ayam Lamongan',
        'Bakso Urat Komplit',
        'Es Teh Manis',
        'Es Jeruk Peras',
    ];

    public function create()
    {
        return view('pesan', ['daftarMenu' => $this->daftarMenu]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'min:3', 'max:50'],
            'email'   => ['required', 'email'],
            'menu'    => ['required', 'in:' . implode(',', $this->daftarMenu)],
            'jumlah'  => ['required', 'integer', 'min:1', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'nama.required' => 'Nama wajib diisi, ya.',
            'nama.min'      => 'Nama minimal :min huruf.',
            'email.email'   => 'Format email belum benar.',
            'jumlah.max'    => 'Maksimal :max porsi per pesanan.',
        ]);

        return redirect()->route('pesan.create')->with('success',
            "Terima kasih, {$validated['nama']}! Pesanan {$validated['jumlah']} porsi {$validated['menu']} kami catat."
        );
    }
}