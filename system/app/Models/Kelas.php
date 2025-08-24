<?php

namespace App\Models;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\JadwalPelajaran;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable = ['nama', 'guru_id', 'tingkat'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }
}
