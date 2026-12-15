
@extends('users.user.umkm.layout')

@section('title', 'Pelaku UMKM')

@section('content')

{{-- HERO UMKM --}}
<div class="umkm-hero">

    <div class="hero-category kuliner">
        Kuliner
    </div>

    <div class="hero-category kerajinan">
        Kerajinan
    </div>

    <div class="hero-category pertanian">
        Pertanian
    </div>

</div>

{{-- DAFTAR UMKM --}}
<section class="umkm-list-section">

    <div class="umkm-heading">
        <h2>Kenali para pelaku usaha lokal Mojokerto</h2>

        <span>
            {{ $umkms->count() }} profil UMKM
        </span>
    </div>

    {{-- FILTER --}}
    <div class="umkm-filter">

        <input
            type="text"
            id="searchUMKM"
            placeholder="Cari nama atau usaha..."
        >

        <div class="filter-buttons">

            <button type="button" class="active" data-category="Semua">
                Semua
            </button>

            @foreach($kategoris as $kategori)
                <button type="button"
                    data-category="{{ $kategori->nama_kategori }}">
                    {{ $kategori->nama_kategori }}
                </button>
            @endforeach

        </div>

        <select id="filterKecamatan">
            <option value="">Semua Kecamatan</option>

            @foreach($kecamatans as $kecamatan)
                <option value="{{ strtolower($kecamatan) }}">
                    {{ $kecamatan }}
                </option>
            @endforeach
        </select>

    </div>

    {{-- CARD TOKO --}}
    <div class="umkm-grid" id="umkmGrid">

        @forelse($umkms as $umkm)

            @php
                $produkPertama = $umkm->produk->first();

                // Foto toko mengikuti foto produk pertama
                $fotoToko = $produkPertama?->fotos->first();

                $kategoriList = $umkm->produk
                    ->pluck('subkategori.kategori.nama_kategori')
                    ->filter()
                    ->unique();

                $kategori = $kategoriList->implode(', ');

                $namaProduk = $umkm->produk
                    ->pluck('nama_produk')
                    ->filter()
                    ->implode(' ');
            @endphp

            <div class="umkm-card"
                data-name="{{ strtolower($umkm->nama_umkm . ' ' . $namaProduk) }}"
                data-category="{{ strtolower($kategori) }}"
                data-location="{{ strtolower($umkm->kecamatan ?? '') }}"
            >

                {{-- FOTO TOKO DARI PRODUK --}}
                <img
                    src="{{ $fotoToko?->foto
                        ? asset('storage/' . $fotoToko->foto)
                        : asset('images/default-umkm.png') }}"
                    alt="{{ $umkm->nama_umkm }}"
                    class="umkm-card-image"
                    loading="lazy"
                >

                <div class="umkm-card-content">

                    <h3>
                        {{ $umkm->nama_umkm }}
                    </h3>

                    <p class="umkm-location">
                        {{ $kategori ?: 'Belum memiliki kategori' }}
                        ·
                        {{ $umkm->kecamatan ?? 'Lokasi belum tersedia' }}
                    </p>

                    <p class="umkm-product">
                        Produk:
                        {{ $produkPertama->nama_produk ?? 'Belum ada produk' }}
                    </p>

                    <a href="{{ route('umkm.show', $umkm->slug) }}">
                        Lihat Profil →
                    </a>

                </div>

            </div>

        @empty

            <p class="empty-product">
                Belum ada pelaku UMKM yang tersedia.
            </p>

        @endforelse

    </div>

    <p id="emptyMessage" style="display:none;">
        UMKM tidak ditemukan.
    </p>

</section>

{{-- JAVASCRIPT FILTER --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchUMKM');
    const filterKecamatan = document.getElementById('filterKecamatan');
    const categoryButtons = document.querySelectorAll('.filter-buttons button');
    const cards = document.querySelectorAll('.umkm-card');
    const emptyMessage = document.getElementById('emptyMessage');

    let activeCategory = 'semua';

    function filterUMKM() {

        const keyword = searchInput.value.toLowerCase().trim();
        const kecamatan = filterKecamatan.value.toLowerCase();

        let jumlahTampil = 0;

        cards.forEach(card => {

            const nama = card.dataset.name;
            const kategori = card.dataset.category;
            const lokasi = card.dataset.location;

            const cocokNama = nama.includes(keyword);

            const cocokKategori =
                activeCategory === 'semua' ||
                kategori.split(',').some(item =>
                    item.trim() === activeCategory
                );

            const cocokLokasi =
                kecamatan === '' || lokasi === kecamatan;

            if (cocokNama && cocokKategori && cocokLokasi) {
                card.style.display = '';
                jumlahTampil++;
            } else {
                card.style.display = 'none';
            }

        });

        emptyMessage.style.display =
            jumlahTampil === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterUMKM);
    filterKecamatan.addEventListener('change', filterUMKM);

    categoryButtons.forEach(button => {

        button.addEventListener('click', function () {

            categoryButtons.forEach(btn =>
                btn.classList.remove('active')
            );

            this.classList.add('active');

            activeCategory = this.dataset.category.toLowerCase();

            filterUMKM();
        });

    });

});
</script>

@endsection
