<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontaks'; // nama tabel yang dihubungkan
    protected $fillable = [ 'nama','alamat', 'no_hp'
    ];
    protected $casts = [
        
    ];
}