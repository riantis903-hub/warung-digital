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
        $request->validate([
            'nama'              => 'required|string|max:100',
            'no_telepon'        => 'required|string|max:20',
            'menu'              => 'required|array|min:1',
            'jumlah'            => 'required|array',
            'metode_pembayaran' => 'required|string',
        ], [
            'menu.required' => 'Pilih minimal 1 menu.',
        ]);

        $items = [];
        $totalJumlah = 0;

        foreach ($request->input('menu', []) as $namaMenu) {
            $qty = max(1, (int) $request->input("jumlah.$namaMenu", 1));
            $items[] = "{$namaMenu} ({$qty}x)";
            $totalJumlah += $qty;
        }

        $menuGabungan = implode(', ', $items);

        Pesanan::create([
            'nama_pelanggan'    => $request->input('nama'),
            'no_telepon'        => $request->input('no_telepon'),
            'menu_pilihan'      => $menuGabungan,
            'jumlah'            => $totalJumlah,
            'metode_pembayaran' => $request->input('metode_pembayaran'),
            'catatan'           => $request->input('catatan'),
        ]);

        $nama   = $request->input('nama');
        $metode = $request->input('metode_pembayaran');
        $pesan  = "Terima kasih, {$nama}! Pesanan {$menuGabungan} (Bayar via {$metode}) akan segera siap!";

        return redirect()->back()
            ->with('sukses', $pesan)
            ->with('success', $pesan)
            ->with('status', $pesan);
    }
}
