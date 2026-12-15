
<div class="mb-3">

    <label class="form-label">Kategori Utama</label>

    <select name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror"
            required>

        <option value="">Pilih Kategori</option>

        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                {{ old('kategori_id', $subkategori->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>

                {{ $kategori->nama_kategori }}

            </option>
        @endforeach

    </select>

    @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>


<div class="mb-3">

    <label class="form-label">Nama Subkategori</label>

    <input type="text"
           name="nama_subkategori"
           class="form-control @error('nama_subkategori') is-invalid @enderror"
           value="{{ old('nama_subkategori', $subkategori->nama_subkategori ?? '') }}"
           placeholder="Contoh: Cemilan"
           required>

    @error('nama_subkategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>


<div class="mb-3">

    <label class="form-label">Deskripsi</label>

    <textarea name="deskripsi"
              class="form-control"
              rows="4"
              placeholder="Deskripsi subkategori">{{ old('deskripsi', $subkategori->deskripsi ?? '') }}</textarea>

</div>


<div class="mb-3">

    <label class="form-label">Status</label>

    <select name="status" class="form-select" required>

        <option value="1"
            {{ old('status', $subkategori->status ?? 1) == 1 ? 'selected' : '' }}>
            Aktif
        </option>

        <option value="0"
            {{ old('status', $subkategori->status ?? 1) == 0 ? 'selected' : '' }}>
            Nonaktif
        </option>

    </select>

</div>
