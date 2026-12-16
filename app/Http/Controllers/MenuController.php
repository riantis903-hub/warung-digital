<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;

class MenuController extends Controller
{
    public function beranda()
    {
        $menuUnggulan = Menu::take(3)->get();
        return view('beranda', compact('menuUnggulan'));
    }

    public function index()
    {
        $daftarMenu = Menu::all();
        return view('menu.index', compact('daftarMenu'));
    }

    public function show($id)
    {
        $menu = Menu::find($id);
        return view('menu.show', compact('menu'));
    }
}
