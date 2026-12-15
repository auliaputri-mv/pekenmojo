<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::latest()->paginate(10);

        return view('admins.umkms.index', compact('umkms'));
    }

    public function create()
    {
        return view('admins.umkms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Data toko
            'nama_umkm' => 'required|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cerita' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'jam_operasional' => 'nullable|string|max:255',
            'maps_url' => 'nullable|url|max:255',
            'status' => 'required|boolean',

            // Data pembayaran toko
            'metode_pembayaran' => 'nullable|in:transfer,qris',
            'nama_bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:50',
            'atas_nama_rekening' => 'nullable|string|max:255',
            'foto_qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slug = Str::slug($validated['nama_umkm']);

        if (Umkm::where('slug', $slug)->exists()) {
            $slug .= '-' . uniqid();
        }

        $validated['slug'] = $slug;

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request->file('foto_profil')
                ->store('umkm', 'public');
        }

        if ($request->hasFile('foto_qris')) {
            $validated['foto_qris'] = $request->file('foto_qris')
                ->store('qris', 'public');
        }

        Umkm::create($validated);

        return redirect()->route('admin.umkms.index')
            ->with('success', 'Data toko berhasil ditambahkan.');
    }

    public function show(Umkm $umkm)
    {
        $umkm->load('produk');

        return view('admins.umkms.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        return view('admins.umkms.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            // Data toko
            'nama_umkm' => 'required|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cerita' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'kecamatan' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'jam_operasional' => 'nullable|string|max:255',
            'maps_url' => 'nullable|url|max:255',
            'status' => 'required|boolean',

            // Data pembayaran toko
            'metode_pembayaran' => 'nullable|in:transfer,qris',
            'nama_bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:50',
            'atas_nama_rekening' => 'nullable|string|max:255',
            'foto_qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['nama_umkm']);

        $slugExists = Umkm::where('slug', $validated['slug'])
            ->where('id', '!=', $umkm->id)
            ->exists();

        if ($slugExists) {
            $validated['slug'] .= '-' . uniqid();
        }

        // Foto profil toko
        if ($request->hasFile('foto_profil')) {
            if ($umkm->foto_profil) {
                Storage::disk('public')->delete($umkm->foto_profil);
            }

            $validated['foto_profil'] = $request->file('foto_profil')
                ->store('umkm', 'public');
        } else {
            unset($validated['foto_profil']);
        }

        // Foto QRIS toko
        if ($request->hasFile('foto_qris')) {
            if ($umkm->foto_qris) {
                Storage::disk('public')->delete($umkm->foto_qris);
            }

            $validated['foto_qris'] = $request->file('foto_qris')
                ->store('qris', 'public');
        } else {
            unset($validated['foto_qris']);
        }

        $umkm->update($validated);

        return redirect()->route('admin.umkms.index')
            ->with('success', 'Data toko berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        if ($umkm->produk()->exists()) {
            return redirect()->route('admin.umkms.index')
                ->with('error', 'Toko tidak bisa dihapus karena masih memiliki produk.');
        }

        if ($umkm->foto_profil) {
            Storage::disk('public')->delete($umkm->foto_profil);
        }

        if ($umkm->foto_qris) {
            Storage::disk('public')->delete($umkm->foto_qris);
        }

        $umkm->delete();

        return redirect()->route('admin.umkms.index')
            ->with('success', 'Data toko berhasil dihapus.');
    }
}