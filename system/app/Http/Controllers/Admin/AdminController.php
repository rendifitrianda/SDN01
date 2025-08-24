<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function index()
    {
        $user = User::all();
        return view('admin.pengguna.index', compact('user'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,guru,siswa,wali',
        ], [
            'nama' => 'Nama Wajib di Isi',
            'email.required' => 'Email Waji di Isi',
            'email.unique' => 'Email Sudah Terdaftar',
            'password.required' => 'Password Wajib di Isi',
            'password.min' => 'Password Minimal 8 Karakter',
            'role.required' => 'Role Wajib di Isi',
            'role.in' => 'Harus di Pilih'
        ]);

        $user = new User;
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect('admin/pengguna')->with('success', 'Pengguna Berhasil di Tambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pengguna.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|unique:users,email,' . $id,
            'role' => 'required|in:admin,guru,siswa,wali',
        ], [
            'nama' => 'Nama Wajib di Isi',
            'email.required' => 'Email Waji di Isi',
            'email.unique' => 'Email Sudah Terdaftar',
            'role.required' => 'Role Wajib di Isi',
            'role.in' => 'Harus di Pilih'
        ]);

        $user = User::findOrFail($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->role = $request->role;
        if ($request->password) {
            $request->validate([
                'password' => 'min:8'
            ], [
                'password.min' => 'Password Minimal 8 Karakter'
            ]);
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect('admin/pengguna')->with('success', 'Pengguna Berhasil di Update');
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect('admin/pengguna')->with('success', 'Pengguna Berhasil di Hapus');
    }
}
