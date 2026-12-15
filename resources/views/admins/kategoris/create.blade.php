
@extends('admin.layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Kategori Produk / Tambah</div>
        <h1>Tambah Kategori</h1>
        <p>Masukkan informasi kategori produk baru.</p>
    </div>
</div>

<div class="content-card form-card">

    <div class="card-heading">
        <h3>Informasi Kategori</h3>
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

    <form action="{{ route('admin.kategoris.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Nama Kategori *</label>
            <input type="text"
                   name="nama_kategori"
                   value="{{ old('nama_kategori') }}"
                   placeholder="Contoh: Kuliner"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi Kategori</label>
            <textarea name="deskripsi"
                      rows="4"
                      placeholder="Tuliskan deskripsi kategori...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Kategori</label>
            <input type="file"
                   name="foto"
                   accept="image/jpeg,image/png,image/webp">

            <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label>Status Kategori</label>
            <select name="status" required>
                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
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
                Simpan Kategori
            </button>
        </div>

    </form>

</div>

@endsection
