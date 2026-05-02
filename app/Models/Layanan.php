<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
     protected $fillable = [
        'tgl',
        'nama_layanan',
        'id_admin',
        'deskripsi',
        'syarat',
        'alur'
     ];
      public function admin()
     {
      return $this->belongsTo(Admin::class, 'id_admin');
     }
}
