
@extends('admins.layouts.app')

@section('title', 'Kelola Produk')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Produk</div>
        <h1>Kelola Produk</h1>
        <p>Kelola seluruh produk UMKM Mojokerto.</p>
    </div>

    <a href="{{ route('admin.produks.create') }}" class="admin-btn">
        <i class="fa-solid fa-plus"></i> Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="content-card">

    <div class="card-heading">
        <h3>Daftar Produk</h3>
        <span>{{ $produks->total() }} produk</span>
    </div>

    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>UMKM</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Unggulan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($produks as $produk)

                    @php
                        $fotoProduk = $produk->fotos->first();

                        $varianAktif = $produk->varian
                            ->where('status', 1);

                        $hargaMinimum = $varianAktif->min('harga');
                        $hargaMaksimum = $varianAktif->max('harga');
                    @endphp

                    <tr>

                        {{-- FOTO PRODUK --}}
                        <td>
                            @if($fotoProduk && $fotoProduk->foto)
                                <img
                                    src="{{ asset('storage/' . $fotoProduk->foto) }}"
                                    width="55"
                                    height="55"
                                    style="object-fit:cover;border-radius:8px"
                                    alt="{{ $produk->nama_produk }}">
                            @else
                                <img
                                    src="{{ asset('images/default-product.png') }}"
                                    width="55"
                                    height="55"
                                    style="object-fit:cover;border-radius:8px"
                                    alt="Foto belum tersedia">
                            @endif
                        </td>

                        {{-- NAMA PRODUK --}}
                        <td>
                            <strong>{{ $produk->nama_produk }}</strong>
                        </td>

                        {{-- UMKM --}}
                        <td>
                            {{ $produk->umkm->nama_umkm ?? '-' }}
                        </td>

                        {{-- HARGA --}}
                        <td>
                            @if($varianAktif->isNotEmpty())

                                Rp{{ number_format($hargaMinimum, 0, ',', '.') }}

                                @if($hargaMinimum != $hargaMaksimum)
                                    -
                                    Rp{{ number_format($hargaMaksimum, 0, ',', '.') }}
                                @endif

                            @else
                                -
                            @endif
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($produk->status)
                                <span class="status-active">
                                    Aktif
                                </span>
                            @else
                                <span class="status-inactive">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- PRODUK UNGGULAN --}}
                        <td>

                            @if($produk->is_unggulan)

                                <span class="status-active">
                                    <i class="fa-solid fa-star"></i>
                                    Unggulan
                                </span>

                                <small style="display:block;margin-top:5px;">
                                    Urutan: {{ $produk->urutan_unggulan ?? 0 }}
                                </small>

                            @else

                                <span class="status-inactive">
                                    Biasa
                                </span>

                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td>

                            <div class="action-group">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.produks.show', $produk->id) }}"
                                   class="action-btn"
                                   title="Detail">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.produks.edit', $produk->id) }}"
                                   class="action-btn"
                                   title="Edit">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.produks.destroy', $produk->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-btn delete-btn"
                                            title="Hapus">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center;padding:30px;">
                            Belum ada produk.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        {{ $produks->links() }}
    </div>

</div>

@endsection
