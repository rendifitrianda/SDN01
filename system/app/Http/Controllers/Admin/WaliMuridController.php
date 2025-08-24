<?php

namespace App\Http\Controllers\Admin;

use App\Models\WaliMurid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WaliMuridController extends Controller
{
    public function index()
    {
        $wali = WaliMurid::all();
        return view('admin.wali.index', compact('wali'));
    }

    public function create()
    {
        return view('admin.wali.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'hubungan' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'no_hp.required' => 'No HP Waji di Isi',
            'alamat.required' => 'Alamat Wajib di Isi',
            'hubungan.required' => 'Hubungan Wajib di Isi',
        ]);

        $wali = new WaliMurid();
        $wali->nama = $request->nama;
        $wali->no_hp = $request->no_hp;
        $wali->alamat = $request->alamat;
        $wali->hubungan = $request->hubungan;
        $wali->save();

        return redirect('admin/wali-murid')->with('success', 'Wali Murid Berhasil di Tambahkan');
    }

    public function edit($id)
    {
        $wali = WaliMurid::findOrFail($id);
        return view('admin.wali.edit', compact('wali'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'hubungan' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'no_hp.required' => 'No HP Waji di Isi',
            'alamat.required' => 'Alamat Wajib di Isi',
            'hubungan.required' => 'Hubungan Wajib di Isi',
        ]);

        $wali = WaliMurid::findOrFail($id);
        $wali->nama = $request->nama;
        $wali->no_hp = $request->no_hp;
        $wali->alamat = $request->alamat;
        $wali->hubungan = $request->hubungan;
        $wali->save();

        return redirect('admin/wali-murid')->with('success', 'Wali Murid Berhasil di Tambahkan');
    }

    public function delete($id)
    {
        $wali = WaliMurid::findOrFail($id);
        $wali->delete();
        return redirect('admin/wali-murid')->with('success', 'Wali Murid Berhasil di Hapus');
    }
}
