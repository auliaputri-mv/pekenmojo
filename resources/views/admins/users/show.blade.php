
@extends('admins.layouts.app')

@section('title', 'Detail Akun User')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">
            Admin / Kelola Akun User / Detail Akun
        </div>
        <h1>Detail Akun User</h1>
        <p>Informasi lengkap akun pengguna Peken Mojo.</p>
    </div>

    <a href="{{ route('admin.users.index') }}" class="btn-secondary">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <div class="card-heading">
        <div>
            <h3>Informasi Pengguna</h3>
            <p class="table-description">
                Detail identitas dan informasi akun pengguna.
            </p>
        </div>
    </div>

    <div class="user-detail-profile">
        <div class="user-avatar user-avatar-large">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div>
            <h2>{{ $user->name }}</h2>
            <span class="role-badge">User</span>
        </div>
    </div>

    <div class="user-detail-grid">

        <div class="detail-item">
            <label>Nama Lengkap</label>
            <p>{{ $user->name }}</p>
        </div>

        <div class="detail-item">
            <label>Alamat Email</label>
            <p>{{ $user->email }}</p>
        </div>

        <div class="detail-item">
            <label>Nomor Handphone</label>
            <p>{{ $user->no_hp ?? '-' }}</p>
        </div>

        <div class="detail-item">
            <label>Role Akun</label>
            <p>User</p>
        </div>

        <div class="detail-item">
            <label>Alamat</label>
            <p>{{ $user->alamat ?? '-' }}</p>
        </div>

        <div class="detail-item">
            <label>Tanggal Bergabung</label>
            <p>{{ $user->created_at?->format('d F Y') ?? '-' }}</p>
        </div>

        <div class="detail-item">
            <label>Terakhir Diperbarui</label>
            <p>{{ $user->updated_at?->format('d F Y') ?? '-' }}</p>
        </div>

    </div>

   

</div>
{{-- =========================
     RIWAYAT ULASAN PENGGUNA
========================= --}}

<div class="content-card user-review-section">

    <div class="card-heading">
        <div>
            <h3>Ulasan Pengguna</h3>
            <p class="table-description">
                Riwayat rating dan ulasan produk dari pengguna ini.
            </p>
        </div>

        <span class="role-badge">
            {{ $user->ulasans_count }} Ulasan
        </span>
    </div>

    @forelse ($user->ulasans as $ulasan)

        <div class="admin-review-item">

            <div class="admin-review-top">

                <div>
                    <h4>
                        {{ $ulasan->produk->nama_produk ?? 'Produk tidak tersedia' }}
                    </h4>

                    <small>
                        {{ $ulasan->created_at->format('d M Y, H:i') }}
                    </small>
                </div>

                <div class="admin-review-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= $ulasan->rating ? 'active' : '' }}"></i>
                    @endfor
                </div>

            </div>

            <p class="admin-review-comment">
                {{ $ulasan->komentar ?: 'Pengguna tidak menambahkan komentar.' }}
            </p>

            <small class="admin-review-order">
                ID Pesanan: #{{ $ulasan->order_id }}
            </small>

        </div>

    @empty

        <div class="empty-data">
            <i class="fa-regular fa-comment-dots"></i>
            <p>Pengguna ini belum memberikan ulasan.</p>
        </div>

    @endforelse

</div>

@endsection
