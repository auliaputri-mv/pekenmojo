
@extends('admins.layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Produk / Tambah</div>
        <h1>Tambah Produk</h1>
        <p>Masukkan informasi produk UMKM.</p>
    </div>
</div>

<div class="content-card">

    <form action="{{ route('admin.produks.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admins.produks._form')

        <div class="form-actions">

            <a href="{{ route('admin.produks.index') }}"
               class="admin-btn-secondary">
                Batal
            </a>

            <button type="submit" class="admin-btn">
                <i class="fa-solid fa-save"></i>
                Simpan Produk
            </button>

        </div>

    </form>

</div>

@endsection
