
@php
    $daftarVarian = old(
        'varian',
        isset($produk)
            ? $produk->varian->toArray()
            : [['nama_varian' => '', 'harga' => '', 'stok' => 0, 'status' => 1]]
    );
@endphp

<div class="admin-form-grid">

    {{-- NAMA PRODUK --}}
    <div class="form-group">
        <label>Nama Produk *</label>
        <input type="text"
               name="nama_produk"
               value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
               placeholder="Masukkan nama produk"
               required>
        @error('nama_produk')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    {{-- UMKM --}}
    <div class="form-group">
        <label>Pelaku UMKM *</label>
        <select name="umkm_id" required>
            <option value="">Pilih UMKM</option>
            @foreach($umkms as $umkm)
                <option value="{{ $umkm->id }}"
                    {{ old('umkm_id', $produk->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                    {{ $umkm->nama_umkm }}
                </option>
            @endforeach
        </select>
        @error('umkm_id')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    {{-- SUBKATEGORI --}}
    <div class="form-group">
        <label>Subkategori *</label>
        <select name="subkategori_id" required>
            <option value="">Pilih Subkategori</option>
            @foreach($subkategoris as $subkategori)
                <option value="{{ $subkategori->id }}"
                    {{ old('subkategori_id', $produk->subkategori_id ?? '') == $subkategori->id ? 'selected' : '' }}>
                    {{ $subkategori->nama_subkategori }}
                </option>
            @endforeach
        </select>
        @error('subkategori_id')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    {{-- STATUS PRODUK --}}
    <div class="form-group">
        <label>Status Produk *</label>
        <select name="status" required>
            <option value="1" {{ old('status', $produk->status ?? 1) == 1 ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="0" {{ old('status', $produk->status ?? 1) == 0 ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>
    </div>

    {{-- PRODUK UNGGULAN --}}
    <div class="form-group full-width">
        <label>Produk Unggulan Mojokerto</label>

        <div class="unggulan-option">
            <input type="hidden" name="is_unggulan" value="0">

            <label class="unggulan-toggle">
                <input type="checkbox"
                       name="is_unggulan"
                       value="1"
                       {{ old('is_unggulan', $produk->is_unggulan ?? false) ? 'checked' : '' }}>

                <span>
                    <strong>Jadikan Produk Unggulan</strong>
                    <small>
                        Tampilkan produk ini pada bagian Produk Populer
                        di halaman utama Peken Mojo.
                    </small>
                </span>
            </label>
        </div>
    </div>

    {{-- URUTAN UNGGULAN --}}
    <div class="form-group">
        <label>Urutan Produk Unggulan</label>
        <input type="number"
               name="urutan_unggulan"
               min="0"
               value="{{ old('urutan_unggulan', $produk->urutan_unggulan ?? 0) }}"
               placeholder="Contoh: 1">

        <small>Angka lebih kecil ditampilkan lebih dahulu.</small>
    </div>

    {{-- DESKRIPSI --}}
    <div class="form-group full-width">
        <label>Deskripsi Produk</label>
        <textarea name="deskripsi"
                  rows="5"
                  placeholder="Deskripsi produk">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    </div>

    {{-- KEUNGGULAN --}}
    <div class="form-group full-width">
        <label>Keunggulan Produk</label>
        <textarea name="keunggulan"
                  rows="4"
                  placeholder="Keunggulan produk">{{ old('keunggulan', $produk->keunggulan ?? '') }}</textarea>
    </div>

{{-- FOTO PRODUK --}}
<div class="form-group full-width">
    <label>Foto Produk</label>

    @if(isset($produk) && $produk->fotos->count())
        <p>Foto yang sudah tersimpan:</p>

        <div class="product-photo-preview">
            @foreach($produk->fotos as $foto)
                <div class="photo-item">

                    <img
                        src="{{ asset('storage/' . $foto->foto) }}"
                        width="120"
                        alt="Foto produk"
                    >

                    {{-- GANTI FOTO --}}
                    <label>
                        Ganti foto ini
                        <input
                            type="file"
                            name="ganti_fotos[{{ $foto->id }}]"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </label>

                    {{-- HAPUS FOTO --}}
                    <label>
                        <input
                            type="checkbox"
                            name="hapus_fotos[]"
                            value="{{ $foto->id }}"
                        >
                        Hapus foto ini
                    </label>

                </div>
            @endforeach
        </div>
    @endif

    <label>Tambahkan foto baru</label>

    <input
        type="file"
        name="fotos[]"
        accept="image/jpeg,image/png,image/webp"
        multiple
    >

    <small>
        Kamu bisa mengganti foto lama, menghapus foto,
        atau menambahkan foto baru.
    </small>

    @error('fotos')
        <small class="error-text">{{ $message }}</small>
    @enderror

    @error('fotos.*')
        <small class="error-text">{{ $message }}</small>
    @enderror
</div>

    {{-- VARIAN PRODUK --}}
    <div class="form-group full-width">

        <div class="variant-heading">
            <label>Varian Produk *</label>

            <button type="button"
                    class="admin-btn"
                    id="tambah-varian">
                <i class="fa-solid fa-plus"></i> Tambah Varian
            </button>
        </div>

        <div id="daftar-varian">

            @foreach($daftarVarian as $index => $varian)
                <div class="variant-item">

                    @if(!empty($varian['id']))
                        <input type="hidden"
                               name="varian[{{ $index }}][id]"
                               value="{{ $varian['id'] }}">
                    @endif

                    <div class="admin-form-grid">

                        <div class="form-group">
                            <label>Nama Varian *</label>
                            <input type="text"
                                   name="varian[{{ $index }}][nama_varian]"
                                   value="{{ $varian['nama_varian'] ?? '' }}"
                                   placeholder="Contoh: 250 gram"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Harga *</label>
                            <input type="number"
                                   name="varian[{{ $index }}][harga]"
                                   value="{{ $varian['harga'] ?? '' }}"
                                   min="0"
                                   placeholder="Contoh: 25000"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Stok *</label>
                            <input type="number"
                                   name="varian[{{ $index }}][stok]"
                                   value="{{ $varian['stok'] ?? 0 }}"
                                   min="0"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Status Varian *</label>
                            <select name="varian[{{ $index }}][status]" required>
                                <option value="1" {{ ($varian['status'] ?? 1) == 1 ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="0" {{ ($varian['status'] ?? 1) == 0 ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <button type="button" class="hapus-varian">
                        <i class="fa-solid fa-trash"></i> Hapus varian
                    </button>

                </div>
            @endforeach

        </div>

        <small>
            Varian yang sudah digunakan dalam pesanan sebaiknya
            dinonaktifkan, bukan dihapus.
        </small>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tombolTambah = document.getElementById('tambah-varian');
    const daftarVarian = document.getElementById('daftar-varian');

    if (!tombolTambah || !daftarVarian) return;

    let indexVarian = {{ count($daftarVarian) }};

    tombolTambah.addEventListener('click', function () {

        const html = `
            <div class="variant-item">

                <div class="admin-form-grid">

                    <div class="form-group">
                        <label>Nama Varian *</label>
                        <input type="text"
                               name="varian[${indexVarian}][nama_varian]"
                               placeholder="Contoh: 500 gram"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Harga *</label>
                        <input type="number"
                               name="varian[${indexVarian}][harga]"
                               min="0"
                               placeholder="Contoh: 50000"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Stok *</label>
                        <input type="number"
                               name="varian[${indexVarian}][stok]"
                               min="0"
                               value="0"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Status Varian *</label>
                        <select name="varian[${indexVarian}][status]" required>
                            <option value="1" selected>Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                </div>

                <button type="button" class="hapus-varian">
                    <i class="fa-solid fa-trash"></i> Hapus varian
                </button>

            </div>
        `;

        daftarVarian.insertAdjacentHTML('beforeend', html);
        indexVarian++;
    });

    daftarVarian.addEventListener('click', function (event) {

        const tombolHapus = event.target.closest('.hapus-varian');

        if (tombolHapus) {
            const item = tombolHapus.closest('.variant-item');

            if (daftarVarian.querySelectorAll('.variant-item').length <= 1) {
                alert('Minimal harus ada satu varian produk.');
                return;
            }

            item.remove();
        }
    });

});
</script>
