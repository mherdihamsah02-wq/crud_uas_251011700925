<?php

namespace Database\Seeders;

use App\Models\Fashion;
use Illuminate\Database\Seeder;

class FashionSeeder extends Seeder
{
    public function run(): void
    {
        if (Fashion::count() > 0) {
            return;
        }

        // [file gambar, nama, kategori, ukuran, warna, kode warna, brand, deskripsi]
        $rows = [
            ['01-kaos-insurgent', 'Kaos Graphic Insurgent', 'Atasan', 'M', 'Hitam', '#1A1816', 'Insurgent', 'Kaos hitam bersablon grafis khas Insurgent, katun tebal dengan potongan boxy.'],
            ['02-hoodie-boxy', 'Hoodie Boxy Zip', 'Outerwear', 'L', 'Hitam Arang', '#1A1A1A', 'Thanksinsomnia', 'Hoodie zip hitam dengan sablon grafis di bagian depan dan siluet kotak yang tegas.'],
            ['03-lace-mini-dress', 'Lace Mini Dress', 'Dress', 'S', 'Hitam', '#17151A', 'Zara', 'Mini dress renda hitam bertali spageti dengan detail kerut di sisi.'],
            ['04-bomber-ma1', 'Bomber Jacket MA-1', 'Outerwear', 'L', 'Hijau Zaitun', '#4F5B3A', 'Pull&Bear', 'Bomber nylon dengan lapisan dalam oranye serta rib di kerah, lengan, dan pinggang.'],
            ['05-cargo-wide', 'Celana Cargo Wide', 'Bawahan', '32', 'Krem', '#CDBB94', "Levi's", 'Potongan lebar bernuansa utilitarian dengan kantong cargo dan pinggang karet.'],
            ['06-sneakers-brodo', 'Sneakers High-Top Canvas', 'Sepatu', '42', 'Putih Gading', '#E9E4D6', 'Brodo', 'Sneakers kanvas high-top bersol karet, klasik dan nyaman untuk harian.'],
            ['07-totebag', 'Tote Bag Kanvas', 'Aksesori', 'All Size', 'Cokelat Mocha', '#8C6D4B', 'Cotton Ink', 'Tote kanvas tebal dengan sablon tipografi, muat laptop 14 inci dan kebutuhan harian.'],
            ['08-cap-nike', 'Baseball Cap Washed', 'Aksesori', 'All Size', 'Biru Navy', '#1F2B4D', 'Nike', 'Topi washed dengan logo bordir dan strap belakang yang bisa diatur.'],
            ['09-kaos-ringer', 'Kaos Ringer Retro', 'Atasan', 'XL', 'Mustard', '#E3A82B', 'H&M', 'Kaos ringer kuning mustard dengan list cokelat di kerah dan lengan.'],
            ['10-hoodie-zip', 'Hoodie Zip Cropped', 'Outerwear', 'M', 'Lilac', '#BBA3DC', 'Adidas', 'Hoodie zip potongan crop dengan aksen tiga garis dan warna pastel yang lembut.'],
            ['11-chino', 'Celana Chino Slim', 'Bawahan', '30', 'Khaki', '#B79D78', 'Uniqlo', 'Chino slim-fit dari katun stretch yang nyaman dipakai seharian.'],
            ['12-mini-dress-tulle', 'Mini Dress Ruched Tulle', 'Dress', 'M', 'Burgundy', '#5A1E26', 'H&M', 'Mini dress tulle burgundy dengan kerut asimetris dan tali spageti.'],
        ];

        foreach ($rows as [$img, $nama, $kategori, $ukuran, $warna, $hex, $brand, $desc]) {
            Fashion::create([
                'gambar' => "images/koleksi/{$img}.jpg",
                'nama_item' => $nama, 'kategori' => $kategori, 'ukuran' => $ukuran,
                'warna' => $warna, 'kode_warna' => $hex, 'brand' => $brand, 'deskripsi' => $desc,
            ]);
        }
    }
}
