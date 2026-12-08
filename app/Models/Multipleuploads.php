<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Menu;

class Multipleuploads extends Model
{
    protected $table = 'multiuploads';

    protected $fillable = [
        'menu_id',
        'filename'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
