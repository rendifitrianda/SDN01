<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\WaliMurid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with(['kelas', 'walimurid'])->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        $walimurid = WaliMurid::all();
        $kelas = Kelas::all();
        return view('admin.siswa.create', compact(['walimurid', 'kelas']));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'kelas_id' => 'required',
            'wali_murid_id' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'nis.required' => 'NIS Waji di Isi',
            'nis.unique' => 'NIS Sudah Terdaftar',
            'jenis_kelamin.required' => 'Jenis Kelamin Wajib di Isi',
            'tempat_lahir.required' => 'Tempat Lahir Wajib di Isi',
            'tanggal_lahir.required' => 'Tanggal Lahir Wajib di Isi',
            'tanggal_lahir.date' => 'Tanggal Lahir Tidak Valid',
            'alamat.required' => 'Alamat Wajib di Isi',
            'kelas_id.required' => 'Kelas Wajib di Isi',
            'wali_murid_id.required' => 'Wali Murid Wajib di Isi',
        ]);
        $siswa = new Siswa();
        $siswa->nama = $request->nama;
        $siswa->nis = $request->nis;
        $siswa->alamat = $request->alamat;
        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->tempat_lahir = $request->tempat_lahir;
        $siswa->tanggal_lahir = $request->tanggal_lahir;
        $siswa->alamat = $request->alamat;
        $siswa->kelas_id = $request->kelas_id;
        $siswa->wali_murid_id = $request->wali_murid_id;
        $siswa->save();

        return redirect('admin/siswa')->with('success', 'Siswa Berhasil di Tambahkan');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $walimurid = WaliMurid::all();
        $kelas = Kelas::all();
        return view('admin.siswa.edit', compact(['siswa'], 'walimurid', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $id,
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'kelas_id' => 'required',
            'wali_murid_id' => 'required',
        ], [
            'nama.required' => 'Nama Wajib di Isi',
            'nis.required' => 'NIS Waji di Isi',
            'nis.unique' => 'NIS Sudah Terdaftar',
            'jenis_kelamin.required' => 'Jenis Kelamin Wajib di Isi',
            'tempat_lahir.required' => 'Tempat Lahir Wajib di Isi',
            'tanggal_lahir.required' => 'Tanggal Lahir Wajib di Isi',
            'tanggal_lahir.date' => 'Tanggal Lahir Tidak Valid',
            'alamat.required' => 'Alamat Wajib di Isi',
            'kelas_id.required' => 'Kelas Wajib di Isi',
            'wali_murid_id.required' => 'Wali Murid Wajib di Isi',
        ]);
        $siswa = Siswa::findOrFail($id);
        $siswa->nama = $request->nama;
        $siswa->nis = $request->nis;
        $siswa->alamat = $request->alamat;
        $siswa->jenis_kelamin = $request->jenis_kelamin;
        $siswa->tempat_lahir = $request->tempat_lahir;
        $siswa->tanggal_lahir = $request->tanggal_lahir;
        $siswa->alamat = $request->alamat;
        $siswa->kelas_id = $request->kelas_id;
        $siswa->wali_murid_id = $request->wali_murid_id;
        $siswa->save();

        return redirect('admin/siswa')->with('success', 'Siswa Berhasil di Update');
    }

    public function delete($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect('admin/siswa')->with('success', 'Berhasil DiHapus');
    }
}
