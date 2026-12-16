<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;

class PesanController extends Controller
{
    public function create()
    {
        $daftarMenu = Menu::pluck('nama');
        return view('pesan', compact('daftarMenu'));
    }

    public function store(Request $request)
    {
        Pesanan::create([
            'nama_pelanggan' => $request->input('nama') ?? $request->input('nama_pelanggan') ?? 'Pelanggan',
            'email'          => $request->input('email') ?? '-',
            'menu_pilihan'   => $request->input('menu') ?? $request->input('menu_pilihan') ?? '-',
            'jumlah'         => $request->input('jumlah', 1),
            'catatan'        => $request->input('catatan'),
        ]);

        $nama   = $request->input('nama') ?? $request->input('nama_pelanggan');
        $menu   = $request->input('menu') ?? $request->input('menu_pilihan');
        $jumlah = $request->input('jumlah', 1);

        $pesan = "Terima kasih, {$nama}! Pesanan {$jumlah} porsi {$menu} akan segera siap!";

        return redirect()->back()
            ->with('sukses', $pesan)
            ->with('success', $pesan)
            ->with('status', $pesan);
    }
}
