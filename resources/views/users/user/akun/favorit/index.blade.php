@extends('users.layouts.user')

@section('title', 'Produk Favorit')

@section('content')

<div class="favorite-page">
<a href="{{ route('akun.index') }}" class="favorite-back">
    <i class="fa-solid fa-arrow-left"></i>
    Kembali ke Akun
</a>
    <div class="favorite-heading">
        <h1>Produk Favorit</h1>
        <p>Kumpulan produk pilihan yang kamu sukai.</p>
    </div>

    @if($produks->isEmpty())

        <div class="favorite-empty">
            <i class="fa-regular fa-heart"></i>
            <h3>Belum Ada Produk Favorit</h3>
            <p>Yuk, temukan produk menarik dan simpan ke favoritmu!</p>

            <a href="{{ route('produk.index') }}">
                Jelajahi Produk
            </a>
        </div>

    @else

        <div class="favorite-grid">

            @foreach($produks as $produk)
                <div class="favorite-card">

                    <div class="favorite-image">
                        @if($produk->fotos->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $produk->fotos->first()->foto) }}"
                                alt="{{ $produk->nama_produk }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 alt="Produk">
                        @endif

                        <form action="{{ route('favorit.produk.toggle', $produk->id) }}"
                              method="POST">
                            @csrf

                            <button type="submit" class="favorite-remove">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </form>
                    </div>

                    <div class="favorite-info">
                        <h3>{{ $produk->nama_produk }}</h3>

                        <p>{{ $produk->umkm->nama_umkm ?? 'Toko Peken Mojo' }}</p>

                        <strong>
                            Rp{{ number_format($produk->varian->where('status', true)->min('harga') ?? 0, 0, ',', '.') }}
                        </strong>

                        <a href="{{ route('produk.detail', $produk->slug) }}">
                            Lihat Produk
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="favorite-pagination">
            {{ $produks->links() }}
        </div>

    @endif

</div>

@endsection