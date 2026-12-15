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

    public function getGambarUrlAttribute()
    {
        $g = $this->gambar;
        if (!$g) return '';
        return str_starts_with($g, 'images/') ? asset($g) : asset('storage/' . $g);
    }

    public function getGambarRasterAttribute()
    {
        $g = $this->gambar;
        if (!$g) return null;
        $p = str_starts_with($g, 'images/') ? public_path($g) : storage_path('app/public/' . $g);
        if (!is_file($p)) return null;
        return 'data:' . mime_content_type($p) . ';base64,' . base64_encode(file_get_contents($p));
    }

    public function getKodeAttribute()
    {
        return 'KR-' . str_pad($this->id_fashion, 3, '0', STR_PAD_LEFT);
    }}

