
{{-- DATA PELAKU TOKO --}}
<h5 class="mb-3">Data Pelaku Toko</h5>

<div class="mb-3">
    <label class="form-label">Nama Pemilik</label>
    <input type="text" name="nama_pemilik" class="form-control"
        value="{{ old('nama_pemilik', $umkm->nama_pemilik ?? '') }}">
    @error('nama_pemilik')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nomor HP</label>
    <input type="text" name="no_hp" class="form-control"
        value="{{ old('no_hp', $umkm->no_hp ?? '') }}">
    @error('no_hp')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<hr class="my-4">

{{-- DESKRIPSI TOKO --}}
<h5 class="mb-3">Deskripsi Data Toko</h5>

<div class="mb-3">
    <label class="form-label">Nama Toko</label>
    <input type="text" name="nama_umkm" class="form-control"
        value="{{ old('nama_umkm', $umkm->nama_umkm ?? '') }}" required>
    @error('nama_umkm')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Lokasi / Alamat</label>
    <textarea name="lokasi" class="form-control" rows="2">{{ old('lokasi', $umkm->lokasi ?? '') }}</textarea>
    @error('lokasi')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kecamatan</label>
    <input type="text" name="kecamatan" class="form-control"
        value="{{ old('kecamatan', $umkm->kecamatan ?? '') }}">
    @error('kecamatan')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jam Operasional</label>
    <input type="text" name="jam_operasional" class="form-control"
        value="{{ old('jam_operasional', $umkm->jam_operasional ?? '') }}">
    @error('jam_operasional')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Link Google Maps</label>
    <input type="url" name="maps_url" class="form-control"
        value="{{ old('maps_url', $umkm->maps_url ?? '') }}">
    @error('maps_url')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<hr class="my-4">

{{-- INFORMASI PEMBAYARAN TOKO --}}
<h5 class="mb-2">Informasi Pembayaran Toko</h5>
<p class="text-muted small">
    Masukkan foto QRIS milik toko sebagai informasi pembayaran.
</p>

<div class="mb-3">
    <label class="form-label">Foto QRIS Toko</label>

    <input type="file" name="foto_qris"
        class="form-control" accept="image/jpeg,image/png,image/webp">

    <small class="text-muted">
        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
    </small>

    @error('foto_qris')
        <br>
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

@if(isset($umkm) && $umkm->foto_qris)
    <div class="mb-3">
        <label class="form-label">QRIS Saat Ini</label>
        <br>

        <img src="{{ asset('storage/' . $umkm->foto_qris) }}"
            alt="QRIS Toko"
            style="width:180px; max-height:180px; object-fit:contain;"
            class="border rounded p-2">

        <p class="text-muted small mt-2">
            Upload gambar baru jika ingin mengganti QRIS.
        </p>
    </div>
@endif

<hr class="my-4">

{{-- STATUS --}}
<div class="mb-3">
    <label class="form-label">Status Toko</label>

    <select name="status" class="form-select" required>
        <option value="1"
            {{ old('status', $umkm->status ?? 1) == 1 ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="0"
            {{ old('status', $umkm->status ?? 1) == 0 ? 'selected' : '' }}>
            Tidak Aktif
        </option>
    </select>

    @error('status')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($umkm) ? 'Simpan Perubahan' : 'Tambah Toko' }}
</button>

<a href="{{ route('admin.umkms.index') }}" class="btn btn-secondary">
    Batal
</a>
