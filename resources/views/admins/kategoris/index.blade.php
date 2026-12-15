@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/adminkategori.css') }}">
@endsection
<div class="kategori-header">
    <div>
        <h2>Kelola Kategori</h2>
        <p>Kelola kategori produk Peken Mojo.</p>
    </div>

    <a href="#" class="btn-tambah">
        + Tambah Kategori
    </a>
</div>

<div class="kategori-table">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($kategoris as $kategori)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if ($kategori->foto)
                            <img src="{{ asset('storage/'.$kategori->foto) }}" width="55">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $kategori->nama_kategori }}</td>

                    <td>{{ $kategori->status ? 'Aktif' : 'Nonaktif' }}</td>

                    <td>
                        <a href="#">Edit</a>
                        <a href="#">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $kategoris->links() }}
</div>

@endsection