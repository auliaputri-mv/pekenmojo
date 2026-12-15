
@extends('admins.layouts.app')

@section('title', 'Detail Produk')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Produk / Detail</div>
        <h1>Detail Produk</h1>
        <p>Informasi lengkap produk UMKM.</p>
    </div>

    <a href="{{ route('admin.produks.edit', $produk->id) }}"
       class="admin-btn">
        <i class="fa-solid fa-pen"></i> Edit Produk
    </a>
</div>

<div class="content-card">

    {{-- INFORMASI PRODUK --}}
    <h2>{{ $produk->nama_produk }}</h2>

    <p>
        <strong>Slug:</strong>
        {{ $produk->slug }}
    </p>

    <p>
        <strong>Status Produk:</strong>

        @if($produk->status)
            <span class="status-active">Aktif</span>
        @else
            <span class="status-inactive">Nonaktif</span>
        @endif
    </p>

    <p>
        <strong>Produk Unggulan:</strong>

        @if($produk->is_unggulan)
            <span class="status-active">
                <i class="fa-solid fa-star"></i> Ya
            </span>
        @else
            <span class="status-inactive">Tidak</span>
        @endif
    </p>

    <p>
        <strong>Urutan Unggulan:</strong>
        {{ $produk->urutan_unggulan ?? 0 }}
    </p>

    <hr>

    {{-- FOTO PRODUK --}}
    <h3>Foto Produk</h3>

    <div class="product-photo-preview">

        @forelse($produk->fotos as $foto)

            <div class="photo-item">

                <img
                    src="{{ asset('storage/' . $foto->foto) }}"
                    width="150"
                    height="150"
                    style="object-fit:cover;border-radius:10px;"
                    alt="{{ $produk->nama_produk }}"
                    loading="lazy"
                >

            </div>

        @empty

            <div style="padding:20px;">
                <img
                    src="{{ asset('images/default-product.png') }}"
                    width="120"
                    height="120"
                    style="object-fit:cover;border-radius:10px;"
                    alt="Foto belum tersedia"
                >

                <p>Belum ada foto produk.</p>
            </div>

        @endforelse

    </div>

    <hr>

    {{-- VARIAN PRODUK --}}
    <h3>Daftar Varian</h3>

    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Nama Varian</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($produk->varian as $varian)

                    <tr>

                        <td>
                            {{ $varian->nama_varian }}
                        </td>

                        <td>
                            Rp{{ number_format($varian->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $varian->stok }}
                        </td>

                        <td>
                            @if($varian->status)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="text-align:center;">
                            Belum ada varian produk.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <hr>

    {{-- INFORMASI TOKO --}}
    <h3>Informasi Toko</h3>

    <p>
        <strong>Nama Toko:</strong>
        {{ $produk->umkm->nama_umkm ?? '-' }}
    </p>

    <p>
        <strong>Nama Pemilik:</strong>
        {{ $produk->umkm->nama_pemilik ?? '-' }}
    </p>

    <p>
        <strong>Kategori:</strong>
        {{ $produk->subkategori->kategori->nama_kategori ?? '-' }}
    </p>

    <p>
        <strong>Subkategori:</strong>
        {{ $produk->subkategori->nama_subkategori ?? '-' }}
    </p>

    <hr>

    {{-- DESKRIPSI --}}
    <h3>Deskripsi Produk</h3>

    <p>
        {{ $produk->deskripsi ?: '-' }}
    </p>

    <h3>Keunggulan Produk</h3>

    <p>
        {{ $produk->keunggulan ?: '-' }}
    </p>

    <h3>Pengerjaan Produk</h3>

    <p>
        {{ $produk->pengerjaan ?: '-' }}
    </p>

    {{-- TOMBOL AKSI --}}
    <div class="form-actions">

        <a href="{{ route('admin.produks.index') }}"
           class="admin-btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <a href="{{ route('admin.produks.edit', $produk->id) }}"
           class="admin-btn">
            <i class="fa-solid fa-pen"></i>
            Edit Produk
        </a>

    </div>

</div>

@endsection
