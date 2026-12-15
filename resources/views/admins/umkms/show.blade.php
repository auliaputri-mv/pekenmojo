
@extends('admins.layouts.app')

@section('title', 'Detail UMKM')

@section('content')

<div class="umkm-page">

    <div class="umkm-header">
        <div>
            <div class="umkm-breadcrumb">Admin / Data UMKM / Detail</div>
            <h1>Detail UMKM</h1>
            <p>Informasi lengkap pelaku dan profil usaha UMKM.</p>
        </div>

        <a href="{{ route('admin.umkms.index') }}" class="umkm-add-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="umkm-table-card">

        <h3>Data Pelaku UMKM</h3>

        @if($umkm->foto_profil)
            <img
                src="{{ asset('storage/'.$umkm->foto_profil) }}"
                width="130"
                height="130"
                style="object-fit:cover; border-radius:15px;"
                class="mb-3"
            >
        @endif

        <p><strong>Nama Pemilik:</strong> {{ $umkm->nama_pemilik ?? '-' }}</p>
        <p><strong>Nomor HP:</strong> {{ $umkm->no_hp ?? '-' }}</p>

        <hr>

        <h3>Deskripsi Data UMKM</h3>

        <p><strong>Nama UMKM:</strong> {{ $umkm->nama_umkm }}</p>
        <p><strong>Cerita:</strong> {{ $umkm->cerita ?? '-' }}</p>
        <p><strong>Lokasi:</strong> {{ $umkm->lokasi ?? '-' }}</p>
        <p><strong>Kecamatan:</strong> {{ $umkm->kecamatan ?? '-' }}</p>
        <p><strong>Jam Operasional:</strong> {{ $umkm->jam_operasional ?? '-' }}</p>

        <p>
            <strong>Google Maps:</strong>
            @if($umkm->maps_url)
                <a href="{{ $umkm->maps_url }}" target="_blank">
                    Lihat Lokasi
                </a>
            @else
                -
            @endif
        </p>

        <hr>

        <h3>Produk UMKM</h3>

        @forelse($umkm->produk as $produk)
            <p>{{ $produk->nama_produk }}</p>
        @empty
            <p>Belum ada produk.</p>
        @endforelse

        <hr>

        <a href="{{ route('admin.umkms.edit', $umkm->id) }}"
           class="umkm-add-btn">
            <i class="fa-solid fa-pen"></i>
            Edit Data UMKM
        </a>

    </div>

</div>

@endsection
