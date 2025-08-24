<?php

namespace App\Models;

use App\Models\Kelas;
use App\Models\WaliMurid;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';
    protected $fillable = ['nama','nis','jenis_kelamin','tempat_lahir','tanggal_lahir','alamat','wali_murid_id','kelas_id'];

    public function walimurid()
    {
        return $this->belongsTo(WaliMurid::class, 'wali_murid_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
