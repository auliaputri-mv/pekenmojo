<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $query = Kategori::query();

        // Pencarian kategori
        if ($request->filled('search')) {
            $query->where(
                'nama_kategori',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kategoris = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalKategori = Kategori::count();
        $kategoriAktif = Kategori::where('status', true)->count();
        $kategoriNonaktif = Kategori::where('status', false)->count();

        return view('admin.kategoris.index', compact(
            'kategoris',
            'totalKategori',
            'kategoriAktif',
            'kategoriNonaktif'
        ));
    }

    // Form tambah kategori
    public function create()
    {
        return view('admin.kategoris.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        // Membuat slug unik
        $validated['slug'] = $this->generateSlug(
            $validated['nama_kategori']
        );

        // Upload foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('kategori', 'public');
        }

        Kategori::create($validated);

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Form edit kategori
    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('admin.kategoris.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        // Membuat slug unik, kecuali slug milik kategori sendiri
        $validated['slug'] = $this->generateSlug(
            $validated['nama_kategori'],
            $kategori->id
        );

        // Mengganti foto jika ada foto baru
        if ($request->hasFile('foto')) {
            if ($kategori->foto) {
                Storage::disk('public')->delete($kategori->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('kategori', 'public');
        }

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->foto) {
            Storage::disk('public')->delete($kategori->foto);
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    // Membuat slug unik
    private function generateSlug($nama, $ignoreId = null)
    {
        $slugDasar = Str::slug($nama);
        $slug = $slugDasar;
        $counter = 1;

        while (
            Kategori::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}