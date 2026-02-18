<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Pastikan kolom nim, nama, dan jurusan ada di array ini
    protected $fillable = ['nim', 'nama', 'jurusan'];

    public function matakuliah()
{
    return $this->belongsToMany(Matakuliah::class, 'mahasiswa_matakuliah');
}
}
