<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $fillable = [
    'nama_instansi',
    'alamat',
    'deskripsi',
    'visi',
    'misi',
    'logo'
];
}
