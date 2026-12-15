<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/akun.css'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Days+One&family=Reem+Kufi+Fun:wght@400;500;600;700&family=Nico+Moji&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@800&display=swap" rel="stylesheet">

    <title>@yield('title', 'Akun Saya - Peken Mojo')</title>
</head>

<body>

<div class="account-page">

    <div class="profile-card">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('home') }}" class="back-home-button">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>

        {{-- PENGATURAN --}}
        <a href="{{ route('akun.edit') }}" class="settings-button">
            <i class="fa-solid fa-gear"></i>
        </a>

        <div class="profile-content">

            {{-- =========================
                PROFIL PENGGUNA
            ========================== --}}
            <div class="profile-header">

    <div class="profile-avatar">
        @if (auth()->user()->foto)
            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Foto Profil">
        @else
            <img src="{{ asset('images/default-avatar.png') }}" alt="Foto Profil">
        @endif
    </div>

    <div class="profile-information">
        <span class="member-badge">Peken Mojo Member</span>
        <h1>{{ auth()->user()->name ?? 'Pengguna' }}</h1>
        <p class="welcome-text">Selamat datang di Peken Mojo!</p>
        <p class="profile-location">
            <i class="fa-solid fa-location-dot"></i>
            {{ auth()->user()->alamat ?? 'Kabupaten Mojokerto' }}
        </p>
    </div>

    <a href="{{ route('akun.edit') }}" class="btn-edit-profile">
        <i class="fa-solid fa-pen"></i>
        Edit Profil
    </a>

</div>

            {{-- =========================
                MENU PENGELOLAAN AKUN
            ========================== --}}
            <section class="account-menu-section">

                <div class="account-section-heading">
                    <div>
                        <h2>Jelajahi Aktivitasmu</h2>
                        <p>Kelola akun dan aktivitas belanjamu di Peken Mojo.</p>
                    </div>
                </div>

                <div class="account-menu-grid">

                    {{-- PROFIL --}}
                    <a href="{{ route('akun.edit') }}" class="account-menu-card">
                        <div class="menu-icon profile-icon">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>

                        <div class="menu-card-content">
                            <h3>Profil Saya</h3>
                            <p>Kelola informasi pribadi dan alamat akun.</p>
                        </div>

                        <i class="fa-solid fa-arrow-right menu-arrow"></i>
                    </a>


                    {{-- PESANAN --}}
                    <a href="{{ route('pesanan.index') }}" class="account-menu-card">
                        <div class="menu-icon order-icon">
                            <i class="fa-solid fa-box-open"></i>
                        </div>

                        <div class="menu-card-content">
                            <h3>Pesanan Saya</h3>
                            <p>Pantau pesanan yang sedang diproses dan dikirim.</p>
                        </div>

                        <i class="fa-solid fa-arrow-right menu-arrow"></i>
                    </a>


                    {{-- RIWAYAT TRANSAKSI --}}
                    <a href="{{ route('keranjang.index') }}" class="account-menu-card">
                        <div class="menu-icon history-icon">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>

                        <div class="menu-card-content">
                            <h3>Keranjang Saya</h3>
        <p>Lihat produk yang sudah ditambahkan ke keranjang.</p>
                        </div>

                        <i class="fa-solid fa-arrow-right menu-arrow"></i>
                    </a>


                    {{-- ULASAN --}}
                    <a href="{{ route('akun.rating.index') }}" class="account-menu-card">
                        <div class="menu-icon review-icon">
                            <i class="fa-solid fa-star"></i>
                        </div>

                        <div class="menu-card-content">
                            <h3>Ulasan & Rating Saya</h3>
                            <p>Lihat dan kelola penilaian produk yang dibeli.</p>
                        </div>

                        <i class="fa-solid fa-arrow-right menu-arrow"></i>
                    </a>


                    {{-- FAVORIT --}}
                    <a href="{{ route('akun.favorit.index') }}" class="account-menu-card">
                        <div class="menu-icon favorite-icon">
                            <i class="fa-solid fa-heart"></i>
                        </div>

                        <div class="menu-card-content">
                            <h3>Produk Favorit</h3>
                            <p>Lihat produk yang kamu simpan.</p>
                        </div>

                        <i class="fa-solid fa-arrow-right menu-arrow"></i>
                    </a>


                </div>
            </section>


{{-- =========================
    PESANAN TERBARU
========================== --}}
<section class="account-activity-section" id="pesanan">

    <div class="activity-heading">
        <div>
            <span class="section-label">AKTIVITAS BELANJA</span>
            <h2>Pesanan Terbaru</h2>
        </div>

        <a href="{{ url('/pesanan-saya') }}" class="activity-link">
            Lihat Semua
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    @php
        $pesananTerbaru = $pesananTerbaru ?? null;
    @endphp

    @if($pesananTerbaru && $pesananTerbaru->details->isNotEmpty())

        <div class="activity-order-wrapper">

            <div class="activity-order-header">
                <div>
                    <i class="fa-solid fa-receipt"></i>
                    <span>Pesanan #{{ $pesananTerbaru->id }}</span>
                </div>

                <span class="activity-order-date">
                    {{ $pesananTerbaru->created_at->format('d M Y') }}
                </span>
            </div>

            <div class="activity-order-products">

                @foreach($pesananTerbaru->details as $detail)

                    @php
                        $produk = $detail->produk;
                        $foto = $produk?->fotos?->first();

                        $status = strtolower($pesananTerbaru->status ?? 'menunggu_pembayaran');

                        $statusLabel = [
                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                            'diproses' => 'Sedang Diproses',
                            'dikirim' => 'Sedang Dikirim',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                        ][$status] ?? ucfirst(str_replace('_', ' ', $status));
                    @endphp

                    @if($produk)

                        <div class="activity-order-item">

                            <div class="activity-product-photo">
                                <img
                                    src="{{ $foto
                                        ? asset('storage/' . $foto->foto)
                                        : asset('images/no-image.png') }}"
                                    alt="{{ $produk->nama_produk }}"
                                >
                            </div>

                            <div class="activity-product-info">

                                <h3>{{ $produk->nama_produk }}</h3>

                                <p>
                                    {{ $detail->varian?->nama_varian ?? 'Varian produk' }}
                                    <span>·</span>
                                    {{ $detail->jumlah }} item
                                </p>

                                <strong>
                                    Rp{{ number_format(
                                        ($detail->varian?->harga ?? 0) * $detail->jumlah,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                            </div>

                            <span class="activity-status status-{{ $status }}">
                                {{ $statusLabel }}
                            </span>

                        </div>

                    @endif

                @endforeach

            </div>

            <div class="activity-order-bottom">

                <div>
                    <span>Total Pesanan</span>
                    <strong>
                        Rp{{ number_format($pesananTerbaru->total_harga ?? 0, 0, ',', '.') }}
                    </strong>
                </div>

                <a href="{{ url('/pesanan-saya') }}">
                    Lihat Detail
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    @else

        <div class="activity-empty">
            <div class="activity-empty-icon">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>

            <h3>Belum Ada Pesanan</h3>

            <p>
                Produk lokal Mojokerto yang kamu pesan nantinya
                akan muncul di sini.
            </p>

            <a href="{{ route('produk.index') }}">
                Mulai Belanja
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    @endif

</section>


            {{-- =========================
                FOOTER
            ========================== --}}
            <div class="profile-footer">

                <div class="footer-tagline">
                    <i class="fa-solid fa-leaf"></i>
                    <span>Menjadi bagian dari UMKM Mojokerto</span>
                </div>

            </div>

            
        </div>
    </div>
</div>

</body>
</html>
