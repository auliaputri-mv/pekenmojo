
@extends('admins.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">Admin / Dashboard</div>
        <h1>Ringkasan Dashboard</h1>
        <p>Pantau aktivitas dan kelola potensi lokal Mojokerto.</p>
    </div>
</div>

{{-- WELCOME BANNER --}}
<div class="welcome-banner">
    <div>
        <small>SUGENG RAWUH, ADMIN</small>
        <h2>Bersama, majukan UMKM Mojokerto.</h2>
        <p>Kelola produk dan pelaku UMKM dalam satu tempat.</p>

        <a href="{{ route('admin.produks.index') }}">
            Tinjau Produk <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>

{{-- STATISTICS --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <small>Total Produk</small>
            <div class="stat-icon">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>
        <h2>{{ $totalProduk }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Pelaku UMKM</small>
            <div class="stat-icon">
                <i class="fa-solid fa-store"></i>
            </div>
        </div>
        <h2>{{ $totalUmkm }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Kategori Aktif</small>
            <div class="stat-icon">
                <i class="fa-solid fa-tags"></i>
            </div>
        </div>
        <h2>{{ $totalKategori }}</h2>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <small>Total Akun User</small>
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <h2>{{ $totalUser }}</h2>
    </div>

</div>

{{-- QUICK ACCESS --}}
<div class="content-card">
    <div class="card-heading">
        <h3>Menu Pengelolaan</h3>
    </div>

    <div class="quick-grid">

        <a href="{{ route('admin.subkategoris.index') }}" class="quick-item">
            <i class="fa-solid fa-layer-group"></i>
            <span>Subkategori / Katalog</span>
        </a>

        <a href="{{ route('admin.produks.index') }}" class="quick-item">
            <i class="fa-solid fa-box"></i>
            <span>Deskripsi Produk</span>
        </a>

        <a href="{{ route('admin.umkms.index') }}" class="quick-item">
            <i class="fa-solid fa-store"></i>
            <span>Data Toko</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="quick-item">
            <i class="fa-solid fa-users"></i>
            <span>Kelola Akun User</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="quick-item">
            <i class="fa-solid fa-receipt"></i>
            <span>Kelola Transaksi</span>
        </a>
        

    </div>
</div>

@endsection
