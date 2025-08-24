<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use App\Models\JadwalPelajaran;
use App\Http\Controllers\Controller;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = JadwalPelajaran::with(['mapel', 'kelas'])->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }


    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('admin.jadwal.create', compact('kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required',
            'kelas_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ], [
            'mapel_id.required' => 'Mata Pelajaran wajib diisi',
            'hari.required' => 'Hari wajib diisi',
            'jam_mulai.required' => 'Jam Mulai wajib diisi',
            'jam_selesai.required' => 'Jam Selesai wajib diisi',
            'kelas_id.required' => 'Kelas wajib diisi'
        ]);

        JadwalPelajaran::create([
            'mapel_id' => $request->mapel_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kelas_id' => $request->kelas_id
        ]);

        return redirect('admin/jadwal')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $jadwal = JadwalPelajaran::findOrFail($id);
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        return view('admin.jadwal.edit', compact('jadwal', 'kelas', 'mapel'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'mapel_id' => 'required',
            'kelas_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ], [
            'mapel_id.required' => 'Mata Pelajaran wajib diisi',
            'hari.required' => 'Hari wajib diisi',
            'jam_mulai.required' => 'Jam Mulai wajib diisi',
            'jam_selesai.required' => 'Jam Selesai wajib diisi',
            'kelas_id.required' => 'Kelas wajib diisi'
        ]);

        $jadwal = JadwalPelajaran::findOrFail($id);
        $jadwal->mapel_id = $request->mapel_id;
        $jadwal->hari = $request->hari;
        $jadwal->jam_mulai = $request->jam_mulai;
        $jadwal->jam_selesai = $request->jam_selesai;
        $jadwal->kelas_id = $request->kelas_id;
        $jadwal->save();

        return redirect('admin/jadwal')->with('success', 'Data Berhasil Diubah');
    }

    public function delete($id)
    {
        $jadwal = JadwalPelajaran::findOrFail($id);
        $jadwal->delete();
        return redirect('admin/jadwal')->with('success', 'Data Berhasil di Hapus');
    }
}
