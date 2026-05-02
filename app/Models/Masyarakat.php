<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
     protected $fillable = [
        'nama',
        'alamat',
        'no_telp'
     ];
     public function pertanyaans()
     {
      return $this->hasMany(Pertanyaan::class);
     }
}

