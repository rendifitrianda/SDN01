<?php

namespace App\Models;

use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'gurus';
    protected $fillable = ['nama', 'nip', 'jenis_kelamin', 'alamat', 'no_hp', 'email'];

    public function kelas()
    {
        return $this->hasOne(Kelas::class);
    }

    public function mapel()
    {
        return $this->hasMany(Mapel::class);
    }
}
