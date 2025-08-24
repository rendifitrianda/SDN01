<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('guru')->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $guru = Guru::all();
        return view('admin.kelas.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kls' => 'required',
            'guru_id' => 'required',
            'tingkat' => 'required',
        ], [
            'nama_kls.required' => 'Nama Kelas Wajib di Isi',
            'guru_id.required' => 'Wali Kelas Wajib di Isi',
            'tingkat.required' => 'Tingkat Wajib di Isi',
        ]);

        $kelas = new Kelas();
        $kelas->nama_kls = $request->nama_kls;
        $kelas->guru_id = $request->guru_id;
        $kelas->tingkat = $request->tingkat;
        $kelas->save();
        // dd($kelas);
        return redirect('admin/kelas')->with('success', 'Kelas Berhasil di Tambahkan');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $guru = Guru::all();
        return view('admin.kelas.edit', compact(['kelas', 'guru']));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kls' => 'required',
            'guru_id' => 'required',
            'tingkat' => 'required',
        ], [
            'nama_kls.required' => 'Nama Kelas Wajib di Isi',
            'guru_id.required' => 'Wali Kelas Wajib di Isi',
            'tingkat.required' => 'Tingkat Wajib di Isi',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->nama_kls = $request->nama_kls;
        $kelas->guru_id = $request->guru_id;
        $kelas->tingkat = $request->tingkat;
        $kelas->save();
        return redirect('admin/kelas')->with('success', 'Kelas Berhasil di Tambahkan');
    }

    public function delete($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect('admin/kelas')->with('success', 'Kelas Berhasil di Hapus');
    }
}
