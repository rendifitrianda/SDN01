<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::all();
        return view('admin.guru.index', compact('guru'));
    }
    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|unique:gurus,email',
            'nip' => 'required|unique:gurus,nip',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'email.required' => 'Email Waji di Isi',
            'email.unique' => 'Email Sudah Terdaftar',
            'nip.required' => 'NIP Wajib di Isi',
            'jenis_kelamin.required' => 'Jenis Kelamin Wajib di Isi',
            'alamat.required' => 'Alamat Wajib di Isi',
            'no_hp.required' => 'No HP Wajib di Isi',
        ]);

        $guru = new Guru;
        $guru->nama = $request->nama;
        $guru->email = $request->email;
        $guru->nip = $request->nip;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->alamat = $request->alamat;
        $guru->no_hp = $request->no_hp;
        $guru->save();

        return redirect('admin/guru')->with('success', 'Guru Berhasil di Tambahkan');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|unique:gurus,email,' . $id,
            'nip' => 'required|unique:gurus,nip,' . $id,
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'email.required' => 'Email Wajib di Isi',
            'email.unique' => 'Email Sudah Terdaftar',
            'nip.required' => 'NIP Wajib di Isi',
            'nip.unique' => 'NIP Sudah Terdaftar',
            'jenis_kelamin.required' => 'Jenis Kelamin Wajib di Isi',
            'alamat.required' => 'Alamat Wajib di Isi',
            'no_hp.required' => 'No HP Wajib di Isi',
        ]);


        $guru = Guru::findOrFail($id);
        $guru->nama = $request->nama;
        $guru->email = $request->email;
        $guru->nip = $request->nip;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->alamat = $request->alamat;
        $guru->no_hp = $request->no_hp;
        $guru->save();

        return redirect('admin/guru')->with('success', 'Guru Berhasil di Update');
    }

    public function delete($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();
        return redirect('admin/guru')->with('success', 'Guru Berhasil di Hapus');
    }
}
