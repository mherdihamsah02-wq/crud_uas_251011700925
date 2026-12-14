<?php

namespace App\Http\Controllers;

use App\Models\Fashion;

class HomeController extends Controller
{
    public function index()
    {
        $items = Fashion::orderByDesc('id_fashion')->get();

        $brands = $items->groupBy('brand')
            ->map(fn ($g) => $g->count())
            ->sortDesc();

        return view('public.home', [
            'items' => $items,
            'brands' => $brands,
            'kategori' => $items->pluck('kategori')->unique()->values(),
            'jumlahWarna' => $items->pluck('warna')->unique()->count(),
        ]);
    }

    public function show(Fashion $fashion)
    {
        $serupa = Fashion::where('id_fashion', '!=', $fashion->id_fashion)
            ->where(fn ($q) => $q->where('kategori', $fashion->kategori)->orWhere('brand', $fashion->brand))
            ->inRandomOrder()->limit(4)->get();

        return view('public.show', compact('fashion', 'serupa'));
    }
}
