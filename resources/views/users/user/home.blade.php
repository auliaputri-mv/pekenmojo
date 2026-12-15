@extends('users.layouts.user')

@section('title', 'Beranda')

@section('content')

{{-- PEKEN MOJO MOTION INTRO --}}
<div id="peken-intro">

    <div class="intro-shape shape-one"></div>
    <div class="intro-shape shape-two"></div>
    <div class="intro-shape shape-three"></div>
    <div class="intro-shape shape-four"></div>

    <div class="intro-center">

        <img
            src="{{ asset('images/LOGOOO.png') }}"
            alt="Peken Mojo"
            class="intro-brand-logo"
        >

        <p class="intro-small-text">SUGENG RAWUH ING</p>

        <h1>PEKEN MOJO</h1>

        <p class="intro-description">
            Mengenal, Mengapresiasi, dan Mendukung
            Produk Lokal Mojokerto.
        </p>

        <div class="intro-progress-wrapper">

            <div class="intro-progress-circle">
                <span id="intro-percentage">0%</span>
            </div>

            <div class="intro-progress-info">
                <span>PEKEN MOJO</span>
                <small id="intro-status">Preparing Your Experience</small>
            </div>

        </div>

    </div>

</div>


{{-- HERO SECTION --}}
<section class="hero">

    {{-- BACKGROUND SLIDESHOW --}}
<div class="hero-background">
    <div class="hero-bg active"></div>
    <div class="hero-bg"></div>
</div>


    {{-- KONTEN UTAMA --}}
    <div class="hero-content">

        <h2>Sugeng Rawuh ing</h2>

        <h1 class="hero-title">
    PEKEN
    <span class="mojokerto-highlight">

    <span class="mojokerto-word">
        <span>MOJ</span>
        <span>MOJ</span>
    </span>

    <img src="{{ asset('images/LOGOOO.png') }}" alt="Logo Peken Mojo">

    <span class="mojokerto-word">
        <span>KERTO</span>
        <span>KERTO</span>
    </span>

</span>
</h1>

        <p>
            Temukan beragam produk unggulan dari pelaku usaha lokal Kabupaten Mojokerto.
            Dukung pertumbuhan UMKM dengan mengenal, menjelajahi,
            dan mencintai produk karya bangsa.
        </p>

        <div class="hero-actions">
            <a href="{{ route('produk.index') }}" class="hero-button">
                Jelajahi
            </a>
            <a href="/umkm" class="hero-button">Cerita Pelaku UMKM</a>
        </div>

    </div>

</section>


{{-- STATISTIK --}}
<section class="statistics">

    <div class="stat-item">
        <h2 data-count="10" data-suffix="+">0+</h2>
        <p>Wilayah Kecamatan</p>
    </div>

    <div class="stat-item">
        <h2 data-count="25" data-suffix="">0</h2>
        <p>Pelaku UMKM</p>
    </div>

    <div class="stat-item">
        <h2 data-count="30" data-suffix="+">0+</h2>
        <p>Produk UMKM</p>
    </div>

    <div class="stat-item">
        <h2 data-count="1979" data-suffix="">0</h2>
        <p>Awal Pengembangan UMKM</p>
    </div>

</section>

{{-- PRODUK POPULER --}}
<section class="popular-section" id="populer">

    {{-- JUDUL SECTION --}}
    <div class="popular-heading">
        <div>
            <h2>Produk Populer</h2>
            <p>Produk pilihan terbaik dari pelaku UMKM Mojokerto.</p>
        </div>

        <a href="{{ route('produk.index') }}" class="explore-link">
            Jelajahi Semua <span>→</span>
        </a>
    </div>

    {{-- CAROUSEL --}}
    <div class="popular-carousel">

        <button
            class="carousel-arrow prev"
            id="prevProduct"
            aria-label="Produk sebelumnya"
            type="button">
            &#10094;
        </button>

        <div class="carousel-track" id="popularTrack">

            {{-- CARD KIRI --}}
            <article class="product-side" id="leftProduct"></article>

            {{-- CARD UTAMA --}}
            <article class="product-featured" id="mainProduct"></article>

            {{-- CARD KANAN --}}
            <article class="product-side" id="rightProduct"></article>

        </div>

        <button
            class="carousel-arrow next"
            id="nextProduct"
            aria-label="Produk selanjutnya"
            type="button">
            &#10095;
        </button>

    </div>

    {{-- INDICATOR --}}
    <div
        class="carousel-indicators"
        id="productIndicators">
    </div>

</section>


{{-- CERITA UMKM --}}
<section class="umkm-story" id="umkm"
    style="--umkm-bg: url('{{ asset('images/petani.png') }}')">
    <div class="umkm-story-content">

        <span class="story-label">
            Pelaku UMKM
        </span>

        <div class="story-heading">

            <h2>
                Di Balik Produk Lokal, Ada
                <br>
                Cerita dan Perjuangan
            </h2>

            <div class="story-divider"></div>

            <p>
                Setiap produk lokal memiliki cerita, kreativitas, dan kerja
                keras para pelaku UMKM Mojokerto. Mereka terus menjaga
                kualitas serta menghadirkan produk khas daerah yang bernilai.
            </p>

        </div>

        <div class="story-button-wrapper">
            <a href="/umkm" class="story-button">
                Kenali Pelaku UMKM
            </a>
        </div>

    </div>
{{-- MAPS DI BAWAH BUTTON --}}
    <div class="story-map">

        <div class="map-container">

            <iframe
                src="https://www.google.com/maps?q=Kabupaten%20Mojokerto&output=embed"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <a href="https://www.google.com/maps/search/?api=1&query=Kabupaten+Mojokerto"
               target="_blank"
               rel="noopener noreferrer"
               class="map-button">
                Telusuri Maps
            </a>

        </div>

    </div>

</section>


{{-- DATA PRODUK POPULER DARI DATABASE --}}
<script>

    window.produkPopuler = {{ Illuminate\Support\Js::from($produkPopulerData) }};

</script>

@endsection
