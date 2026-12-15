
@extends('users.user.produk.layout')

@section('title', 'Detail Produk')

@section('content')

<div class="product-detail-page">

    {{-- BREADCRUMB --}}
    <div class="detail-topbar">
        <div class="breadcrumb">
            <a href="#">Kategori</a> /
            <a href="#">Kuliner</a> /
            <span>{{ $produk->nama_produk }}</span>
        </div>
    </div>

    {{-- FAVORIT --}}
    @auth
        @php
            $isFavorit = auth()->user()
                ->favoritProduk()
                ->where('produks.id', $produk->id)
                ->exists();
        @endphp

        <form action="{{ route('favorit.produk.toggle', $produk->id) }}"
              method="POST">
            @csrf

            <button type="submit"
                    class="favorite-btn {{ $isFavorit ? 'active' : '' }}"
                    title="{{ $isFavorit ? 'Hapus dari favorit' : 'Tambah ke favorit' }}">
                <i class="{{ $isFavorit ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="favorite-btn">
            <i class="fa-regular fa-heart"></i>
        </a>
    @endauth


    {{-- =========================================
         DETAIL UTAMA PRODUK
    ========================================== --}}
    <section class="product-main">

        {{-- =====================================
             KOLOM KIRI
        ====================================== --}}
        <div class="product-left-column">

            {{-- GALERI FOTO --}}
            <div class="product-gallery">

                <div class="main-product-image">

                    @if ($produk->fotos->isNotEmpty())
                        <img id="mainProductImage"
                             src="{{ asset('storage/' . $produk->fotos->first()->foto) }}"
                             alt="{{ $produk->nama_produk }}">
                    @else
                        <img id="mainProductImage"
                             src="{{ asset('images/no-image.png') }}"
                             alt="Foto tidak tersedia">
                    @endif

                </div>

                <div class="product-thumbnails">

                    @foreach ($produk->fotos as $foto)
                        <img src="{{ asset('storage/' . $foto->foto) }}"
                             onclick="changeProductImage(this)"
                             alt="Foto {{ $produk->nama_produk }}">
                    @endforeach

                </div>

                <p class="gallery-caption">
                    Foto produk · {{ $produk->fotos->count() }} foto
                </p>

            </div>


            {{-- PANEL KERANJANG --}}
            <div class="product-cart-panel">

                <div class="bottom-panel-heading">

                    <span class="section-label">
                        BELI PRODUK
                    </span>

                    <h2>Tambah ke Keranjang</h2>

                    <p>
                        Periksa kembali varian dan jumlah produk pilihanmu.
                    </p>

                </div>

                <form action="{{ route('keranjang.store') }}"
                      method="POST"
                      class="add-cart-form"
                      id="addCartForm">

                    @csrf

                    <div id="cartVariantInputs"></div>

                    <div class="cart-total-summary">

                        <div>
                            <span>Total Pembelian</span>

                            <p>
                                Berdasarkan varian dan jumlah pilihan
                            </p>
                        </div>

                        <h3 id="cartTotal">Rp0</h3>

                    </div>

                    <button type="submit"
                            class="btn-add-cart"
                            id="btnAddCart"
                            disabled>

                        <i class="fas fa-shopping-cart"></i>
                        Tambah ke Keranjang

                    </button>

                </form>

            </div>


            {{-- =================================
                 PANEL ULASAN
            ================================== --}}
            <div class="product-review-panel">

                <div class="reviews-heading">

                    <span class="section-label">
                        PENGALAMAN PEMBELI
                    </span>

                    <h2>Ulasan Produk</h2>

                    <p>
                        Apa kata pembeli tentang produk ini?
                    </p>

                </div>


                {{-- RINGKASAN RATING --}}
                <div class="reviews-summary">

                    <div class="rating-average">

                        <h3>
                            {{ number_format($produk->ulasans_avg_rating ?? 0, 1) }}
                            <span>/ 5</span>
                        </h3>

                        <div class="rating-stars">

                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= round($produk->ulasans_avg_rating ?? 0) ? 'active' : '' }}"></i>
                            @endfor

                        </div>

                        <p>
                            {{ $produk->ulasans_count ?? 0 }} ulasan
                        </p>

                    </div>

                </div>


                {{-- DAFTAR ULASAN --}}
                <div class="reviews-list">

                    @forelse ($produk->ulasans as $ulasan)

                        <article class="review-card">

                            <div class="review-user">

                                <div class="review-avatar">
                                    {{ strtoupper(substr($ulasan->user->name ?? 'P', 0, 1)) }}
                                </div>

                                <div class="review-user-info">

                                    <h4>
                                        {{ $ulasan->user->name ?? 'Pengguna' }}
                                    </h4>

                                    <small>
                                        {{ $ulasan->created_at->format('d M Y') }}
                                    </small>

                                </div>

                            </div>

                            <div class="review-rating">

                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $ulasan->rating ? 'active' : '' }}"></i>
                                @endfor

                            </div>

                            @if ($ulasan->komentar)
                                <p class="review-comment">
                                    {{ $ulasan->komentar }}
                                </p>
                            @endif

                        </article>

                    @empty

                        <div class="reviews-empty">

                            <i class="fa-regular fa-comment-dots"></i>

                            <h3>Belum Ada Ulasan</h3>

                            <p>
                                Jadilah pembeli pertama yang memberikan
                                ulasan produk ini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>
        {{-- END KOLOM KIRI --}}


        {{-- =====================================
             KOLOM KANAN
        ====================================== --}}
        <div class="product-right-column">

            <div class="product-information">

                <span class="product-label">
                    KULINER LOKAL MOJOKERTO
                </span>

                <h1>{{ $produk->nama_produk }}</h1>

                <h4>
                    {{ $umkm->nama_umkm ?? 'Toko belum tersedia' }}
                </h4>


                {{-- PILIHAN VARIAN --}}
                <div class="product-variants">

                    <h3>Pilih Varian</h3>

                    <p class="varian-hint">
                        Centang varian yang ingin dibeli dan atur jumlahnya.
                    </p>

                    <div class="variant-list">

                        @forelse ($produk->varian->where('status', true) as $varian)

                            <div class="variant-option">

                                <label class="variant-choice">

                                    <input type="checkbox"
                                           class="variant-checkbox"
                                           value="{{ $varian->id }}"
                                           data-harga="{{ $varian->harga }}"
                                           data-stok="{{ $varian->stok }}"
                                           {{ $varian->stok < 1 ? 'disabled' : '' }}>

                                    <span class="variant-check">
                                        <i class="fa-solid fa-check"></i>
                                    </span>

                                    <span class="variant-name">
                                        {{ $varian->nama_varian }}
                                    </span>

                                </label>

                                <div class="variant-detail">

                                    <strong>
                                        Rp{{ number_format($varian->harga, 0, ',', '.') }}
                                    </strong>

                                    <small>
                                        Stok: {{ $varian->stok }}
                                    </small>

                                    <div class="variant-quantity">

                                        <label>Jumlah:</label>

                                        <input type="number"
                                               class="variant-qty"
                                               value="1"
                                               min="1"
                                               max="{{ $varian->stok }}"
                                               disabled>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <p>Varian produk belum tersedia.</p>

                        @endforelse

                    </div>

                </div>


                {{-- TOTAL HARGA --}}
                <div class="variant-total">

                    <span>Total Harga</span>

                    <h2 id="productPrice">Rp0</h2>

                    <p class="price-note">
                        Total harga akan menyesuaikan varian dan jumlah
                        yang kamu pilih.
                    </p>

                </div>


                {{-- SPESIFIKASI --}}
                <div class="product-specifications">

                    <p>
                        <strong>Bahan & ukuran</strong>
                        · Tepung ketan, kacang hijau, wijen
                    </p>

                    <p>
                        <strong>Pengerjaan</strong>
                        · Dibuat secara tradisional (fresh setiap hari)
                    </p>

                    <p>
                        <strong>Lokasi</strong>
                        · Mojokerto, Jawa Timur
                    </p>

                </div>


                {{-- TOMBOL AKSI --}}
                <div class="product-actions">

                    <form action="{{ route('order.create', ['slug' => $produk->slug]) }}"
                        method="GET"
                        id="directCheckoutForm">

                        <div id="checkoutVariantInputs"></div>
                        <button type="submit"
                                class="btn-checkout"
                                id="btnCheckout"
                                disabled>

                                <i class="fas-fa-shopping-cart"></i>
                                Order Sekarang
                        </button>
                    </form>

                    <a href="#" class="btn-contact">
                        Hubungi Toko →
                    </a>

                    <button class="btn-share"
                            type="button"
                            onclick="shareProduct()">
                        Bagikan
                    </button>

                </div>


                

            </div>

        </div>
        {{-- END KOLOM KANAN --}}

    </section>


    {{-- =========================================
         DESKRIPSI DAN INFORMASI TOKO
    ========================================== --}}
    <section class="product-extra">

        <div class="product-description">

            <h3>Deskripsi Produk</h3>

            <p>
                {{ $produk->deskripsi ?? 'Deskripsi produk belum tersedia.' }}
            </p>

            <h4>Keunggulan</h4>

            @if ($produk->keunggulan)

                <ul>
                    @foreach (explode("\n", $produk->keunggulan) as $keunggulan)

                        @if (trim($keunggulan))
                            <li>{{ trim($keunggulan) }}</li>
                        @endif

                    @endforeach
                </ul>

            @else

                <p>Keunggulan produk belum tersedia.</p>

            @endif

        </div>


        {{-- INFORMASI TOKO --}}
        <div class="product-umkm-info">

            <h2>
                {{ $umkm->nama_umkm ?? 'Toko belum tersedia' }}
            </h2>

            <p>
                {{ $umkm->kategori ?? 'Pelaku UMKM' }} ·
                {{ $umkm->alamat ?? 'Mojokerto' }}
            </p>

            <p>
                Kenali lebih dekat toko yang memproduksi
                {{ $produk->nama_produk }} dan konfirmasikan
                detail pemesanan secara langsung kepada penjual.
            </p>

            @if ($umkm)

                <a href="{{ route('umkm.show', $umkm->slug) }}"
                   class="btn-umkm-profile">
                    Lihat Profil Toko →
                </a>

            @endif

        </div>

    </section>


    {{-- DETAIL BAWAH --}}
    <div class="detail-bottom">

        <span>
            PekenMojo · Dukung karya lokal Mojokerto
        </span>

        <a href="#">
            Kembali ke katalog kuliner →
        </a>

    </div>

</div>

@endsection
