<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';

protected $fillable = [
    'nama_pelanggan',
    'email',
    'no_telepon',
    'alamat'
];

public function pesanans(): HasMany
{
    return $this->hasMany(Pesanan::class);
}
}
