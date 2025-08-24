<?php

namespace App\Models;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapels';
    protected $fillable = ['guru_id', 'mapel'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }
}
