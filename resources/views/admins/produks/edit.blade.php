
@extends('admins.layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Produk / Edit</div>
        <h1>Edit Produk</h1>
        <p>Perbarui informasi produk UMKM.</p>
    </div>
</div>

<div class="content-card">

    @if ($errors->any())
        <div class="alert alert-danger"
             style="padding:15px;margin-bottom:20px;border-radius:10px;">

            <strong>Produk gagal diperbarui. Periksa kembali:</strong>

            <ul style="margin:10px 0 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form action="{{ route('admin.produks.update', $produk->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admins.produks._form')

        <div class="form-actions">

            <a href="{{ route('admin.produks.index') }}"
               class="admin-btn-secondary">
                Batal
            </a>

            <button type="submit" class="admin-btn">
                <i class="fa-solid fa-save"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
