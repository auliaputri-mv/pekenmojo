
@extends('admin.layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Kategori Produk / Edit</div>
        <h1>Edit Kategori</h1>
        <p>Perbarui informasi kategori produk.</p>
    </div>
</div>

<div class="content-card form-card">

    <div class="card-heading">
        <h3>Perbarui Informasi Kategori</h3>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kategoris.update', $kategori->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori *</label>
            <input type="text"
                   name="nama_kategori"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kategori</label>
            <textarea name="deskripsi"
                      rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Kategori Saat Ini</label>

            @if($kategori->foto)
                <img src="{{ asset('storage/'.$kategori->foto) }}"
                     class="preview-category"
                     alt="Foto kategori">
            @else
                <p>Belum ada foto.</p>
            @endif

            <label>Ganti Foto Kategori</label>
            <input type="file"
                   name="foto"
                   accept="image/jpeg,image/png,image/webp">
        </div>

        <div class="form-group">
            <label>Status Kategori</label>

            <select name="status" required>
                <option value="1"
                    {{ old('status', $kategori->status) == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('status', $kategori->status) == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.kategoris.index') }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
