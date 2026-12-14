# Kurasi — Arsip Koleksi Fashion

UAS Rekayasa Web · Universitas Pamulang  
**M. Herdi Hamsah** · NIM 251011700925 · Kelas 03SIFE001  
Kategori data (NIM berakhiran 5): **Data Koleksi Fashion** — ID Fashion, Gambar, Nama Item, Ukuran, Warna, Brand.

## Fitur
- Halaman depan publik (tanpa login): hero, katalog dengan filter & pencarian, daftar brand, halaman detail item
- Login admin (tabel `users`, kolom `username` + `password`)
- CRUD lengkap Koleksi Fashion + upload gambar + validasi input
- DataTables, dashboard ringkasan, export PDF laporan
- Bootstrap 5 + CSS kustom + jQuery. Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager.

## Menjalankan lokal (Laragon/XAMPP, PHP 8.3+, MySQL)
```bash
composer install
composer require barryvdh/laravel-dompdf   # jika belum terpasang
cp .env.example .env                       # lalu: php artisan key:generate
# buat database kosong bernama: db_uas_251011700925
php artisan migrate --seed
php artisan serve
```
Buka http://localhost:8000 — login admin di `/masuk`  
Default: **username `admin` · password `admin123`** (ubah lewat `ADMIN_USERNAME` / `ADMIN_PASSWORD` di `.env`).

## Deploy Wasmer (SQLite)
Set environment variable: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=sqlite`,
`ADMIN_USERNAME`, `ADMIN_PASSWORD`.  
`AutoSetupServiceProvider` otomatis menjalankan migrate + seed saat pertama kali diakses.
