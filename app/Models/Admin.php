<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <== ini penting
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'password',
        'no_telp'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function layanan()
{
    return $this->hasMany(Layanan::class, 'id_admin');
}
    public function faq()
{
    return $this->hasMany(Faq::class, 'id_admin');
}
}