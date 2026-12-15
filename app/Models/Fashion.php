<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fashion extends Model
{
    protected $table = 'fashions';
    protected $primaryKey = 'id_fashion';

    protected $fillable = [
        'gambar', 'nama_item', 'ukuran', 'warna',
        'brand', 'kategori', 'kode_warna', 'deskripsi',
    ];

    public function getRouteKeyName()
    {
        return 'id_fashion';
    }
}
