<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama_menu',
        'kategori',
        'deskripsi',
        'harga',
        'gambar',
    ];

     public function multipleuploads()
    {
        return $this->hasMany(Multipleuploads::class, 'menu_id');
    }
}
