
@extends('users.user.umkm.layout')

@section('title', 'Profil Toko')

@section('content')

@php
    // Mengambil foto dari produk pertama toko
    $produkPertama = $umkm->produk->first();
    $fotoToko = $produkPertama?->fotos->first();
@endphp

<div class="umkm-detail-page">

    <div class="store-detail-container">

        {{-- HEADER TOKO --}}
        <section class="store-hero">

            <div class="store-hero-image">
                <img
                    src="{{ $fotoToko?->foto
                        ? asset('storage/' . $fotoToko->foto)
                        : asset('images/default-umkm.png') }}"
                    alt="{{ $umkm->nama_umkm }}"
                >
            </div>

            <div class="store-hero-info">

                <span class="store-eyebrow">
                    <i class="fa-solid fa-store"></i>
                    PROFIL TOKO
                </span>

                <h1>{{ $umkm->nama_umkm }}</h1>

                @if($umkm->nama_pemilik)
                    <p class="store-owner">
                        Dikelola oleh {{ $umkm->nama_pemilik }}
                    </p>
                @endif

                @if($umkm->kecamatan)
                    <span class="store-location">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $umkm->kecamatan }}
                    </span>
                @endif

            </div>

        </section>

        {{-- DESKRIPSI TOKO --}}
        @if($umkm->cerita)
            <section class="store-description">

                <div class="store-section-heading">
                    <span class="store-section-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </span>

                    <h2>Tentang Toko</h2>
                </div>

                <p>{{ $umkm->cerita }}</p>

            </section>
        @endif

        {{-- INFORMASI TOKO --}}
        <section class="store-information">

            <div class="store-section-heading">
                <span class="store-section-icon">
                    <i class="fa-solid fa-circle-info"></i>
                </span>

                <h2>Informasi Toko</h2>
            </div>

            <div class="store-info-grid">

                {{-- LOKASI --}}
                <div class="store-info-item">

                    <div class="store-info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div>
                        <span>Alamat Toko</span>

                        <p>
                            {{ $umkm->alamat ?? $umkm->lokasi ?? 'Alamat belum tersedia.' }}
                        </p>

                        @if($umkm->maps_url)
                            <a href="{{ $umkm->maps_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                Lihat lokasi di Maps
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        @endif
                    </div>

                </div>

                {{-- KONTAK --}}
                <div class="store-info-item">

                    <div class="store-info-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div>
                        <span>Hubungi Toko</span>

                        @if($umkm->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->no_hp) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="fa-brands fa-whatsapp"></i>
                                {{ $umkm->no_hp }}
                            </a>
                        @else
                            <p>Kontak belum tersedia.</p>
                        @endif

                        @if($umkm->instagram)
                            <a href="{{ str_starts_with($umkm->instagram, 'http')
                                ? $umkm->instagram
                                : 'https://instagram.com/' . ltrim($umkm->instagram, '@') }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="fa-brands fa-instagram"></i>
                                {{ '@' . ltrim($umkm->instagram, '@') }}
                            </a>
                        @endif
                    </div>

                </div>

                {{-- JAM OPERASIONAL --}}
                <div class="store-info-item">

                    <div class="store-info-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>
                        <span>Jam Operasional</span>

                        <p>
                            {{ $umkm->jam_operasional ?? 'Hubungi toko untuk informasi jam operasional.' }}
                        </p>
                    </div>

                </div>

            </div>

        </section>

        {{-- PRODUK TOKO --}}
        <section class="store-products-section">

            <div class="store-products-heading">

                <div>
                    <span class="store-eyebrow">KOLEKSI TOKO</span>
                    <h2>Produk dari Toko Ini</h2>
                    <p>Temukan berbagai produk pilihan yang tersedia.</p>
                </div>

                <span class="store-product-count">
                    {{ $umkm->produk->count() }} Produk
                </span>

            </div>

            <div class="store-products-grid">

                @forelse($umkm->produk as $produk)

                    @php
                        $fotoProduk = $produk->fotos->first();

                        $varianAktif = $produk->varian->where('status', true);

                        $hargaMulai = $varianAktif->min('harga');
                    @endphp

                    <article class="store-product-card">

                        <a href="{{ url('/produk/detail/' . $produk->slug) }}"
                           class="store-product-image">

                            <img
                                src="{{ $fotoProduk?->foto
                                    ? asset('storage/' . $fotoProduk->foto)
                                    : asset('images/default-product.png') }}"
                                alt="{{ $produk->nama_produk }}"
                                loading="lazy"
                            >

                            <span class="store-product-overlay">
                                Lihat Produk
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>

                        </a>

                        <div class="store-product-info">

                            <h3>{{ $produk->nama_produk }}</h3>

                            <p class="store-product-price">
                                @if($hargaMulai !== null)
                                    Mulai dari
                                    Rp {{ number_format($hargaMulai, 0, ',', '.') }}
                                @else
                                    Harga belum tersedia
                                @endif
                            </p>

                            <a href="{{ url('/produk/detail/' . $produk->slug) }}"
                               class="store-product-button">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="store-empty-products">

                        <i class="fa-solid fa-box-open"></i>

                        <h3>Belum Ada Produk</h3>

                        <p>
                            Toko ini belum memiliki produk yang ditampilkan.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </div>

</div>

@endsection
