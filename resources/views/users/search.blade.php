@extends('users.layouts.user')

@section('content')

<section class="search-result">

    <h2>Hasil Pencarian</h2>

    <p>
        Kata kunci: "{{ $keyword }}"
    </p>

    @forelse ($produks as $produk)

        <div class="product-item">
            <h3>{{ $produk->nama_produk }}</h3>
        </div>

    @empty

        <p>Produk tidak ditemukan.</p>

    @endforelse

</section>

@endsection