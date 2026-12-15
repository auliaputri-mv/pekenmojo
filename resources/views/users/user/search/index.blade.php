
@extends('users.user.produk.layout')

@section('title', 'Hasil Pencarian')

@section('content')

<main class="container py-5">

    <h2>Hasil Pencarian</h2>

    <p>
        Kata kunci:
        <strong>{{ $keyword }}</strong>
    </p>

    {{-- HASIL PRODUK --}}
    <h3 class="mt-4">Produk</h3>

    @forelse($produks as $produk)
        <div class="mb-3">
            <h5>{{ $produk->nama_produk }}</h5>

            <p>{{ $produk->deskripsi }}</p>

            <p>
                UMKM:
                {{ $produk->umkm->nama_umkm ?? '-' }}
            </p>

            <p>
                Rp{{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <a href="{{ route('produk.detail', $produk->slug) }}">
                Lihat Produk
            </a>
        </div>
    @empty
        <p>Produk tidak ditemukan.</p>
    @endforelse

    <hr>

    {{-- HASIL UMKM --}}
    <h3 class="mt-4">Pelaku UMKM</h3>

    @forelse($umkms as $umkm)
        <div class="mb-3">
            <h5>{{ $umkm->nama_umkm }}</h5>

            <a href="{{ route('umkm.show', $umkm->slug) }}">
                Lihat Profil UMKM
            </a>
        </div>
    @empty
        <p>UMKM tidak ditemukan.</p>
    @endforelse

</main>

@endsection
