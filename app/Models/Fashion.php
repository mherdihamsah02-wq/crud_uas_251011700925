<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Fashion extends Model
{
    public const KATEGORI = ['Atasan', 'Bawahan', 'Outerwear', 'Dress', 'Sepatu', 'Aksesori'];

    protected $table = 'fashions';
    protected $primaryKey = 'id_fashion';

    protected $fillable = [
        'gambar', 'nama_item', 'ukuran', 'warna', 'brand',
        'kategori', 'kode_warna', 'deskripsi',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_fashion';
    }

    /** Contoh: FSH-007 */
    protected function kode(): Attribute
    {
        return Attribute::get(fn () => 'FSH-'.str_pad((string) $this->id_fashion, 3, '0', STR_PAD_LEFT));
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => asset($this->gambar ?: 'images/placeholder.svg'));
    }

    /** Dompdf hanya aman untuk gambar raster. */
    protected function gambarRaster(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->gambar || ! preg_match('/\.(jpe?g|png)$/i', $this->gambar)) {
                return null;
            }
            $path = public_path($this->gambar);

            return is_file($path) ? $path : null;
        });
    }
}
