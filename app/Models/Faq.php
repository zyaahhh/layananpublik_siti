<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
     protected $fillable = [
        'id_admin',
        'pertanyaan_faq',
        'jawaban_faq',
        'tgl_dibuat',
     ];
     public function admin()
     {
      return $this->belongsTo(Admin::class, 'id_admin');
     }
}
