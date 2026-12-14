<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fashion;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $all = Fashion::all();

        return view('admin.dashboard', [
            'total' => $all->count(),
            'jumlahBrand' => $all->pluck('brand')->unique()->count(),
            'jumlahWarna' => $all->pluck('warna')->unique()->count(),
            'perKategori' => $all->groupBy('kategori')->map->count()->sortDesc(),
            'terbaru' => Fashion::orderByDesc('id_fashion')->limit(6)->get(),
        ]);
    }
}
