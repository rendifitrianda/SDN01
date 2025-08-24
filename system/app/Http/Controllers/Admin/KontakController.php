<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kontak;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KontakController extends Controller
{
    public function index()
    {
        return view('components.landing');
    }

    public function store(Request $request)
    {
        $kontak = new Kontak();
        $kontak->nama = $request->nama;
        $kontak->email = $request->email;
        $kontak->pesan = $request->pesan;
        $kontak->no_hp = $request->no_hp;
        $kontak->save();

        return redirect('muara-pawan')->with('success', 'Pesan Berhasil di Kirim');
    }
}
