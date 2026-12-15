
@extends('users.user.produk.layout')

@section('title', 'Katalog Kuliner')

@section('content')

<main class="kuliner-page">

    {{-- HEADER KATEGORI --}}
    <section class="kuliner-hero">

        <div class="kuliner-hero-content">

            <p class="kuliner-breadcrumb">
                <a href="/">Beranda</a> / Kategori / Olahan Makanan
            </p>

            <div class="kuliner-hero-title">
                <h1>Pilih kuliner favoritmu</h1>

                <p class="kuliner-subtitle">
                    Cita rasa lokal, dari camilan hingga hidangan rumahan.
                </p>
            </div>

            {{-- FILTER SUBKATEGORI --}}
            <div class="kuliner-filter">

                @if(isset($kategori))
    <div class="kuliner-filter">
        <a href="{{ route('kategori.show', $kategori->slug) }}"
           class="filter-btn {{ !isset($subkategori) ? 'active' : '' }}">
            Semua {{ strtolower($kategori->nama_kategori) }}
        </a>

        @foreach($kategori->subkategoris as $subkategoriItem)
            <a href="{{ route('kategori.subkategori', [
                'kategoriSlug' => $kategori->slug,
                'subkategoriSlug' => $subkategoriItem->slug
            ]) }}"
            class="filter-btn {{ isset($subkategori) && $subkategori->id == $subkategoriItem->id ? 'active' : '' }}">
                {{ $subkategoriItem->nama_subkategori }}
            </a>
        @endforeach
    </div>
@endif
            </div>

        </div>

    </section>


    {{-- DAFTAR PRODUK --}}
    <section class="kuliner-container">

        <div class="kuliner-heading">

            <h2 id="jumlah-produk">
                {{ $produks->count() }} produk pilihan
            </h2>

            <div class="kuliner-sort">

                <label for="sort-produk">Urutkan:</label>

                <select id="sort-produk">
                    <option value="rekomendasi">Rekomendasi</option>
                    <option value="nama-asc">Nama A-Z</option>
                    <option value="nama-desc">Nama Z-A</option>
                </select>

            </div>

        </div>

        @foreach ($produks as $produk)

    <article class="kuliner-card"
        data-category="{{ strtolower($produk->subkategori->slug ?? '') }}"
        data-name="{{ strtolower($produk->nama_produk) }}">

        {{-- FOTO PRODUK --}}
        <img
            src="{{ $produk->fotos->first()
                ? asset('storage/' . $produk->fotos->first()->foto)
                : asset('images/produk/default.jpg') }}"
            alt="{{ $produk->nama_produk }}"
            class="kuliner-image"
            loading="lazy"
        >

        <div class="kuliner-info">

            <h3>{{ $produk->nama_produk }}</h3>

            {{-- DESKRIPSI PRODUK --}}
            <p class="kuliner-description">
                {{ $produk->deskripsi }}
            </p>

            {{-- RENTANG HARGA VARIAN AKTIF --}}
            @php
                $varianAktif = $produk->varian->where('status', 1);
            @endphp

            <p class="kuliner-price">
                @if($varianAktif->count() > 0)
                    @if($varianAktif->min('harga') == $varianAktif->max('harga'))
                        Rp{{ number_format($varianAktif->min('harga'), 0, ',', '.') }}
                    @else
                        Rp{{ number_format($varianAktif->min('harga'), 0, ',', '.') }}
                        -
                        Rp{{ number_format($varianAktif->max('harga'), 0, ',', '.') }}
                    @endif
                @else
                    Harga belum tersedia
                @endif
            </p>

            <a href="{{ route('produk.detail', $produk->slug) }}"
               class="kuliner-link">
                Lihat produk <span>→</span>
            </a>

        </div>

    </article>

@endforeach

        {{-- EMPTY STATE --}}
        <p class="kuliner-empty" id="kuliner-empty" hidden>
            Belum ada produk dalam kategori ini.
        </p>

    </section>


    {{-- FOOTER --}}
    <footer class="kuliner-footer">
        <p>PekenMojo · Temukan potensi lokal Mojokerto</p>
        <p>Harga dan ketersediaan dikonfirmasi kepada penjual.</p>
    </footer>

</main>

@endsection
