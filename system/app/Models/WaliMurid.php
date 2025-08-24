<?php

namespace App\Models;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;

class WaliMurid extends Model
{
    protected $table = 'wali_murids';
    protected $fillable = ['nama', 'no_hp', 'alamat', 'hubungan'];
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}
