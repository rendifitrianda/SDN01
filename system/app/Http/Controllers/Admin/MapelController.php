<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::with('guru')->get();
        $guru  = Guru::all(); // <-- tambahkan ini
        return  view('admin.mapel.index', compact('mapel', 'guru'));
    }

    public function create()
    {
        $guru = Guru::all();
        return view('admin.mapel.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required',
            'mapel' => 'required'
        ], [
            'guru_id.required' => 'Guru wajib diisi',
            'mapel.required' => 'Mata Pelajaran wajib diisi'
        ]);

        Mapel::create([
            'guru_id' => $request->guru_id,
            'mapel' => $request->mapel,
        ]);

        return redirect('admin/mapel')->with('secces', 'Data Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'guru_id' => 'required',
            'mapel' => 'required'
        ], [
            'guru_id.required' => 'Guru wajib diisi',
            'mapel.required' => 'Mata Pelajaran wajib diisi'
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->guru_id = $request->guru_id;
        $mapel->mapel = $request->mapel;
        $mapel->save();

        return redirect('admin/mapel')->with('secces', 'Data Berhasil Diubah');
    }

    public function delete($id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        return redirect('admin/mapel')->with('success', 'Data Berhasil di Hapus');
    }
}
