
@extends('admins.layouts.app')

@section('title', 'Kelola Subkategori')

@section('content')

<div class="subkategori-page">

    {{-- HEADER --}}
    <div class="subkategori-header">
        <div>
            <div class="subkategori-breadcrumb">Admin / Subkategori</div>
            <h1>Kelola Subkategori</h1>
            <p>Atur subkategori produk unggulan UMKM Mojokerto.</p>
        </div>

        <a href="{{ route('admin.subkategoris.create') }}"
           class="subkategori-add-btn">
            <i class="fa-solid fa-plus"></i>
            Tambah Subkategori
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- DAFTAR SUBKATEGORI --}}
    <div class="subkategori-table-card">

        <div class="subkategori-card-heading">
            <h3>Daftar Subkategori</h3>
            <span>{{ $subkategoris->total() }} subkategori</span>
        </div>

        <div class="table-responsive">
            <table class="subkategori-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Subkategori</th>
                        <th>Kategori</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subkategoris as $key => $subkategori)
                        <tr>
                            <td>
                                {{ $subkategoris->firstItem() + $key }}
                            </td>

                            <td>{{ $subkategori->nama_subkategori }}</td>

                            <td>
                                {{ $subkategori->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td>{{ $subkategori->slug }}</td>

                            <td>
                                @if($subkategori->status)
                                    <span class="subkategori-status active">Aktif</span>
                                @else
                                    <span class="subkategori-status inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="subkategori-actions">

                                    <a href="{{ route('admin.subkategoris.edit', $subkategori->id) }}"
                                       class="subkategori-action-btn edit"
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.subkategoris.destroy', $subkategori->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus subkategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="subkategori-action-btn delete"
                                                title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="subkategori-empty">
                                Belum ada subkategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="subkategori-pagination">
            {{ $subkategoris->links() }}
        </div>

    </div>

</div>

@endsection
