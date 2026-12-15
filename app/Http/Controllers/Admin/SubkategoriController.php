<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Subkategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubkategoriController extends Controller
{
    public function index()
    {
        $subkategoris = Subkategori::with('kategori')
            ->latest()
            ->paginate(10);

        return view('admins.subkategoris.index', compact('subkategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admins.subkategoris.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_subkategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $nama = $request->nama_subkategori;
        $slug = Str::slug($nama);

        $jumlah = Subkategori::where('kategori_id', $request->kategori_id)
            ->where('slug', $slug)
            ->count();

        if ($jumlah > 0) {
            $slug .= '-' . ($jumlah + 1);
        }

        Subkategori::create([
            'kategori_id' => $request->kategori_id,
            'nama_subkategori' => $nama,
            'slug' => $slug,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.subkategoris.index')
            ->with('success', 'Subkategori berhasil ditambahkan.');
    }

    public function edit(Subkategori $subkategori)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admins.subkategoris.edit', compact(
            'subkategori',
            'kategoris'
        ));
    }

    public function update(Request $request, Subkategori $subkategori)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_subkategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($request->nama_subkategori);

        $jumlah = Subkategori::where('kategori_id', $request->kategori_id)
            ->where('slug', $slug)
            ->where('id', '!=', $subkategori->id)
            ->count();

        if ($jumlah > 0) {
            $slug .= '-' . ($jumlah + 1);
        }

        $subkategori->update([
            'kategori_id' => $request->kategori_id,
            'nama_subkategori' => $request->nama_subkategori,
            'slug' => $slug,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.subkategoris.index')
            ->with('success', 'Subkategori berhasil diperbarui.');
    }

    public function destroy(Subkategori $subkategori)
    {
        if ($subkategori->produks()->exists()) {
            return back()->with('error', 'Subkategori masih memiliki produk.');
        }

        $subkategori->delete();

        return back()->with('success', 'Subkategori berhasil dihapus.');
    }
}