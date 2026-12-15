<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Umkm;
use App\Models\Subkategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // ==========================================
    // MENAMPILKAN SELURUH PRODUK
    // ==========================================

    public function index()
    {
        $produks = Produk::with([
            'umkm',
            'subkategori',
            'fotos',
            'varian'
        ])
        ->latest()
        ->paginate(10);

        return view('admins.produks.index', compact('produks'));
    }

    // ==========================================
    // FORM TAMBAH PRODUK
    // ==========================================

    public function create()
    {
        $umkms = Umkm::where('status', true)
            ->orderBy('nama_umkm')
            ->get();

        $subkategoris = Subkategori::with('kategori')
            ->orderBy('nama_subkategori')
            ->get();

        return view('admins.produks.create', compact(
            'umkms',
            'subkategoris'
        ));
    }

    // ==========================================
    // MENYIMPAN PRODUK BARU
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'umkm_id' => 'required|exists:umkms,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
            'nama_produk' => 'required|string|max:255',

            'fotos' => 'required|array|min:3',
            'fotos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'varian' => 'required|array|min:1',
            'varian.*.nama_varian' => 'required|string|max:255',
            'varian.*.harga' => 'required|numeric|min:0',
            'varian.*.stok' => 'required|integer|min:0',
            'varian.*.status' => 'required|in:0,1',

            'deskripsi' => 'nullable|string',
            'keunggulan' => 'nullable|string',
            'pengerjaan' => 'nullable|string|max:255',
            'status' => 'required|boolean',

            'is_unggulan' => 'nullable|boolean',
            'urutan_unggulan' => 'nullable|integer|min:0',
        ]);

        $fileBaru = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$fileBaru
            ) {

                // SLUG UNIK
                $slugDasar = Str::slug($validated['nama_produk']);
                $slug = $slugDasar;
                $counter = 1;

                while (Produk::where('slug', $slug)->exists()) {
                    $slug = $slugDasar . '-' . $counter++;
                }

                // SIMPAN PRODUK
                $produk = Produk::create([
                    'umkm_id' => $validated['umkm_id'],
                    'subkategori_id' => $validated['subkategori_id'],
                    'nama_produk' => $validated['nama_produk'],
                    'slug' => $slug,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                    'keunggulan' => $validated['keunggulan'] ?? null,
                    'pengerjaan' => $validated['pengerjaan'] ?? null,
                    'status' => $validated['status'],
                    'is_unggulan' => $request->boolean('is_unggulan'),
                    'urutan_unggulan' => $validated['urutan_unggulan'] ?? 0,
                ]);

                // SIMPAN FOTO
                foreach ($request->file('fotos', []) as $foto) {

                    $namaFile = Str::uuid() . '.' .
                        $foto->getClientOriginalExtension();

                    $path = $foto->storeAs(
                        'produk',
                        $namaFile,
                        'public'
                    );

                    $fileBaru[] = $path;

                    $produk->fotos()->create([
                        'foto' => $path,
                    ]);
                }

                // SIMPAN VARIAN
                foreach ($validated['varian'] as $item) {

                    $produk->varian()->create([
                        'nama_varian' => $item['nama_varian'],
                        'harga' => $item['harga'],
                        'stok' => $item['stok'],
                        'status' => $item['status'],
                    ]);

                }

            });

        } catch (\Throwable $e) {

            // BERSIHKAN FILE JIKA TRANSAKSI GAGAL
            foreach ($fileBaru as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.produks.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // ==========================================
    // DETAIL PRODUK
    // ==========================================

    public function show(Produk $produk)
    {
        $produk->load([
            'umkm',
            'subkategori.kategori',
            'fotos',
            'varian'
        ]);

        return view('admins.produks.show', compact('produk'));
    }

    // ==========================================
    // FORM EDIT PRODUK
    // ==========================================

    public function edit(Produk $produk)
    {
        $umkms = Umkm::orderBy('nama_umkm')->get();

        $subkategoris = Subkategori::with('kategori')
            ->orderBy('nama_subkategori')
            ->get();

        $produk->load([
            'fotos',
            'varian'
        ]);

        return view('admins.produks.edit', compact(
            'produk',
            'umkms',
            'subkategoris'
        ));
    }

    // ==========================================
    // MEMPERBARUI PRODUK
    // ==========================================

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'umkm_id' => 'required|exists:umkms,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
            'nama_produk' => 'required|string|max:255',

            'deskripsi' => 'nullable|string',
            'keunggulan' => 'nullable|string',
            'pengerjaan' => 'nullable|string|max:255',
            'status' => 'required|in:0,1',

            // PRODUK UNGGULAN
            'is_unggulan' => 'nullable|boolean',
            'urutan_unggulan' => 'nullable|integer|min:0',

            // FOTO BARU
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            // GANTI FOTO LAMA
            'ganti_fotos' => 'nullable|array',
            'ganti_fotos.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            // HAPUS FOTO
            'hapus_fotos' => 'nullable|array',
            'hapus_fotos.*' => 'integer|exists:produk_fotos,id',

            // VARIAN
            'varian' => 'required|array|min:1',
            'varian.*.id' => 'nullable|integer|exists:produk_varian,id',
            'varian.*.nama_varian' => 'required|string|max:255',
            'varian.*.harga' => 'required|numeric|min:0',
            'varian.*.stok' => 'required|integer|min:0',
            'varian.*.status' => 'required|in:0,1',
        ]);

        // ======================================
        // PERSIAPAN FOTO
        // ======================================

        $fotoBaru = $request->file('fotos', []);
        $gantiFotoBaru = $request->file('ganti_fotos', []);
        $hapusFotos = $validated['hapus_fotos'] ?? [];

        // ID FOTO YANG DIGANTI
        $idFotoDiganti = array_map(
            'intval',
            array_keys($gantiFotoBaru)
        );

        // Pastikan foto yang diganti milik produk ini
        if (!empty($idFotoDiganti)) {

            $jumlahFotoValid = $produk->fotos()
                ->whereIn('id', $idFotoDiganti)
                ->count();

            if ($jumlahFotoValid !== count($idFotoDiganti)) {
                return back()
                    ->withErrors([
                        'ganti_fotos' => 'Foto yang dipilih tidak valid.'
                    ])
                    ->withInput();
            }
        }

        // Jika foto dipilih untuk diganti dan dihapus sekaligus,
        // penggantian foto diprioritaskan.
        $hapusFotos = array_diff(
            $hapusFotos,
            $idFotoDiganti
        );

        // Ambil foto yang benar-benar milik produk
        $fotoYangDihapus = $produk->fotos()
            ->whereIn('id', $hapusFotos)
            ->get();

        // Hitung jumlah foto akhir
        $jumlahFotoSekarang = $produk->fotos()->count();

        $jumlahFotoTersisa =
            $jumlahFotoSekarang
            - $fotoYangDihapus->count()
            + count($fotoBaru);

        // Foto yang diganti tidak mengubah jumlah foto
        if ($jumlahFotoTersisa < 3) {

            return back()
                ->withErrors([
                    'fotos' => 'Produk harus memiliki minimal 3 foto. Tambahkan foto baru sebelum menghapus foto lama.'
                ])
                ->withInput();
        }

        // ======================================
        // PROSES UPDATE
        // ======================================

        $fileBaru = [];
        $fileLama = [];

        try {

            DB::transaction(function () use (
                $request,
                $validated,
                $produk,
                $fotoYangDihapus,
                $fotoBaru,
                $gantiFotoBaru,
                &$fileBaru,
                &$fileLama
            ) {

                // ==================================
                // SLUG PRODUK
                // ==================================

                $slug = $produk->slug;

                if ($validated['nama_produk'] !== $produk->nama_produk) {

                    $slugDasar = Str::slug($validated['nama_produk']);
                    $slug = $slugDasar;
                    $counter = 1;

                    while (
                        Produk::where('slug', $slug)
                            ->where('id', '!=', $produk->id)
                            ->exists()
                    ) {
                        $slug = $slugDasar . '-' . $counter++;
                    }
                }

                // ==================================
                // UPDATE INFORMASI PRODUK
                // ==================================

                $produk->update([
                    'umkm_id' => $validated['umkm_id'],
                    'subkategori_id' => $validated['subkategori_id'],
                    'nama_produk' => $validated['nama_produk'],
                    'slug' => $slug,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                    'keunggulan' => $validated['keunggulan'] ?? null,
                    'pengerjaan' => $validated['pengerjaan'] ?? null,
                    'status' => $validated['status'],

                    'is_unggulan' => $request->boolean('is_unggulan'),
                    'urutan_unggulan' => $validated['urutan_unggulan'] ?? 0,
                ]);

                // ==================================
                // GANTI FOTO LAMA
                // ==================================

                foreach ($gantiFotoBaru as $fotoId => $foto) {

                    $fotoLama = $produk->fotos()
                        ->where('id', $fotoId)
                        ->firstOrFail();

                    $namaFile = Str::uuid() . '.' .
                        $foto->getClientOriginalExtension();

                    $path = $foto->storeAs(
                        'produk',
                        $namaFile,
                        'public'
                    );

                    $fileBaru[] = $path;
                    $fileLama[] = $fotoLama->foto;

                    // Perbarui lokasi foto di database
                    $fotoLama->update([
                        'foto' => $path,
                    ]);
                }

                // ==================================
                // HAPUS FOTO TERPILIH
                // ==================================

                foreach ($fotoYangDihapus as $foto) {

                    $fileLama[] = $foto->foto;

                    $foto->delete();
                }

                // ==================================
                // TAMBAHKAN FOTO BARU
                // ==================================

                foreach ($fotoBaru as $foto) {

                    $namaFile = Str::uuid() . '.' .
                        $foto->getClientOriginalExtension();

                    $path = $foto->storeAs(
                        'produk',
                        $namaFile,
                        'public'
                    );

                    $fileBaru[] = $path;

                    $produk->fotos()->create([
                        'foto' => $path,
                    ]);
                }

                // ==================================
                // UPDATE VARIAN
                // ==================================

                $varianLama = $produk->varian()
                    ->pluck('id')
                    ->toArray();

                $varianTersimpan = [];

                foreach ($validated['varian'] as $item) {

                    if (!empty($item['id'])) {

                        $varian = $produk->varian()
                            ->where('id', $item['id'])
                            ->firstOrFail();

                        $varian->update([
                            'nama_varian' => $item['nama_varian'],
                            'harga' => $item['harga'],
                            'stok' => $item['stok'],
                            'status' => $item['status'],
                        ]);

                    } else {

                        $varian = $produk->varian()->create([
                            'nama_varian' => $item['nama_varian'],
                            'harga' => $item['harga'],
                            'stok' => $item['stok'],
                            'status' => $item['status'],
                        ]);
                    }

                    $varianTersimpan[] = $varian->id;
                }

                // ==================================
                // NONAKTIFKAN VARIAN YANG DIHILANGKAN
                // ==================================

                $varianDihapus = array_diff(
                    $varianLama,
                    $varianTersimpan
                );

                if (!empty($varianDihapus)) {

                    $produk->varian()
                        ->whereIn('id', $varianDihapus)
                        ->update([
                            'status' => false,
                        ]);
                }

            });

        } catch (\Throwable $e) {

            // Jika transaksi gagal, hapus file baru
            foreach ($fileBaru as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        // ======================================
        // HAPUS FILE LAMA SETELAH TRANSAKSI BERHASIL
        // ======================================

        foreach (array_unique($fileLama) as $path) {

            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.produks.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // ==========================================
    // MENGHAPUS PRODUK
    // ==========================================

    public function destroy(Produk $produk)
    {
        DB::transaction(function () use ($produk) {

            // Hapus data produk
            // Relasi cascade menghapus data foto dan varian
            $produk->delete();

        });

        // Hapus file foto dari storage
        foreach ($produk->fotos as $foto) {
            Storage::disk('public')->delete($foto->foto);
        }

        return redirect()
            ->route('admin.produks.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}