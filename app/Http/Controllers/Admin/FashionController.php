<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fashion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FashionController extends Controller
{
    public function index()
    {
        return view('admin.fashion.index', ['items' => Fashion::orderByDesc('id_fashion')->get()]);
    }

    public function create()
    {
        return view('admin.fashion.create', ['kategori' => Fashion::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages(), $this->attributes());
        $data['gambar'] = $this->simpanGambar($request);

        $item = Fashion::create($data);

        return redirect()->route('fashion.index')
            ->with('success', "Item {$item->nama_item} berhasil ditambahkan.");
    }

    public function show(Fashion $fashion)
    {
        return view('admin.fashion.show', compact('fashion'));
    }

    public function edit(Fashion $fashion)
    {
        return view('admin.fashion.edit', ['fashion' => $fashion, 'kategori' => Fashion::KATEGORI]);
    }

    public function update(Request $request, Fashion $fashion)
    {
        $data = $request->validate($this->rules(false), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($fashion);
            $data['gambar'] = $this->simpanGambar($request);
        } else {
            unset($data['gambar']);
        }

        $fashion->update($data);

        return redirect()->route('fashion.index')
            ->with('success', "Item {$fashion->nama_item} berhasil diperbarui.");
    }

    public function destroy(Fashion $fashion)
    {
        $nama = $fashion->nama_item;
        $this->hapusGambar($fashion);
        $fashion->delete();

        return redirect()->route('fashion.index')->with('success', "Item {$nama} telah dihapus.");
    }

    public function pdf()
    {
        $items = Fashion::orderBy('id_fashion')->get();

        return Pdf::loadView('admin.fashion.pdf', ['items' => $items])
            ->setPaper('a4', 'landscape')
            ->download('laporan-koleksi-fashion-'.now()->format('Ymd').'.pdf');
    }

    // ---------------------------------------------------------------

    private function rules(bool $create): array
    {
        return [
            'nama_item' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:'.implode(',', Fashion::KATEGORI)],
            'ukuran' => ['required', 'string', 'max:20'],
            'warna' => ['required', 'string', 'max:50'],
            'kode_warna' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'brand' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'gambar' => [$create ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'in' => 'Pilihan :attribute tidak valid.',
            'kode_warna.regex' => 'Kode warna harus berformat hex, contoh #1A2B3C.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama_item' => 'Nama item', 'kategori' => 'Kategori', 'ukuran' => 'Ukuran',
            'warna' => 'Warna', 'kode_warna' => 'Kode warna', 'brand' => 'Brand',
            'deskripsi' => 'Deskripsi', 'gambar' => 'Gambar',
        ];
    }

    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = time().'-'.bin2hex(random_bytes(4)).'.'.$file->extension();
        $file->move(public_path('uploads'), $nama);

        return 'uploads/'.$nama;
    }

    private function hapusGambar(Fashion $fashion): void
    {
        if ($fashion->gambar && str_starts_with($fashion->gambar, 'uploads/')) {
            $path = public_path($fashion->gambar);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
