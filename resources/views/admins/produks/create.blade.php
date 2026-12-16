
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

    @if ($errors->any())
        <div class="alert alert-danger"
             style="padding:15px;margin-bottom:20px;border-radius:10px;">

            <strong>Produk gagal disimpan. Periksa kembali:</strong>

            <ul style="margin:10px 0 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form id="form-produk"
      action="{{ route('admin.produks.store') }}"
      method="POST"
      enctype="multipart/form-data">

        @csrf

        @include('admins.produks._form')

        <div class="form-actions">

            <a href="{{ route('admin.produks.index') }}"
               class="admin-btn-secondary">
                Batal
            </a>

            <button type="submit"
        id="btn-simpan-produk"
        class="admin-btn">
    <i class="fa-solid fa-save"></i>
    Simpan Produk
</button>

        </div>

    </form>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('form-produk');
    const tombol = document.getElementById('btn-simpan-produk');

    if (!form || !tombol) return;

    form.addEventListener('submit', function () {
        console.log('Form produk berhasil memulai proses submit.');

        tombol.disabled = true;
        tombol.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
    });

});
</script>

@endsection
