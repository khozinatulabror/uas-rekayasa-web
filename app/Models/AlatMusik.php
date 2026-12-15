<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatMusik extends Model
{
    protected $table = 'alat_musiks';

    protected $fillable = [
        'kode_alat',
        'gambar',
        'nama_alat',
        'jenis',
        'kondisi',
        'status',
        'merk',
        'deskripsi',
    ];
}
