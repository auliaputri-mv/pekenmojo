
@extends('admins.layouts.app')

@section('title', 'Kelola UMKM')

@section('content')

<div class="umkm-page">

    {{-- HEADER --}}
    <div class="umkm-header">
        <div>
            <div class="umkm-breadcrumb">Admin / Data UMKM</div>
            <h1>Kelola Data UMKM</h1>
            <p>Kelola informasi pelaku dan profil UMKM Mojokerto.</p>
        </div>

        <a href="{{ route('admin.umkms.create') }}" class="umkm-add-btn">
            <i class="fa-solid fa-plus"></i>
            Tambah UMKM
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- DAFTAR UMKM --}}
    <div class="umkm-table-card">

        <div class="umkm-card-heading">
            <h3>Daftar UMKM</h3>
            <span>{{ $umkms->total() }} UMKM</span>
        </div>

        <div class="table-responsive">
            <table class="umkm-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama UMKM</th>
                        <th>Nama Pemilik</th>
                        <th>Kecamatan</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($umkms as $umkm)
                        <tr>
                            <td>
                                @if($umkm->foto_profil)
                                    <img
                                        src="{{ asset('storage/'.$umkm->foto_profil) }}"
                                        class="umkm-table-image"
                                        alt="{{ $umkm->nama_umkm }}"
                                    >
                                @else
                                    <span>-</span>
                                @endif
                            </td>

                            <td>{{ $umkm->nama_umkm }}</td>
                            <td>{{ $umkm->nama_pemilik ?? '-' }}</td>
                            <td>{{ $umkm->kecamatan ?? '-' }}</td>
                            <td>{{ $umkm->no_hp ?? '-' }}</td>

                            <td>
                                @if($umkm->status)
                                    <span class="umkm-status active">Aktif</span>
                                @else
                                    <span class="umkm-status inactive">Tidak Aktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="umkm-actions">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('admin.umkms.show', $umkm->id) }}"
                                       class="umkm-action-btn detail"
                                       title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.umkms.edit', $umkm->id) }}"
                                       class="umkm-action-btn edit"
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('admin.umkms.destroy', $umkm->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="umkm-action-btn delete"
                                                title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="umkm-empty">
                                Belum ada data UMKM.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="umkm-pagination">
            {{ $umkms->links() }}
        </div>

    </div>

</div>

@endsection
