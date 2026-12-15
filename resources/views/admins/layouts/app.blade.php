
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Admin Peken Mojo</title>
    @yield('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/admin.css', 
    'resources/css/adminumkm.css', 
    'resources/css/adminsubkategori.css', 
    'resources/css/adminakun.css',
    'resources/css/admin-transaksi.css'
    ])
</head>
<body>

<div class="admin-wrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="sidebar-logo">
            <i class="fa-solid fa-landmark"></i>
            <h2>PEKEN MOJO</h2>
            <span>ADMIN PANEL</span>
        </div>

        <div class="sidebar-menu">

            <p class="menu-label">MENU UTAMA</p>

            <a href="{{ url('/admin/dashboard') }}"
               class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ url('/admin/users') }}"
               class="menu-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Kelola Akun User</span>
            </a>


            <a href="{{ url('/admin/subkategoris') }}"
               class="menu-item {{ request()->is('admin/subkategoris*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Subkategori / Katalog</span>
            </a>
<a href="{{ route('admin.umkms.index') }}"
            class="menu-item {{ request()->is('admin/umkms*') ? 'active' : '' }}">
                <i class="fa-solid fa-store"></i>
                <span>Data Toko</span>
            </a>
            <a href="{{ url('/admin/produks') }}"
               class="menu-item {{ request()->is('admin/produks*') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i>
                <span>Deskripsi Produk</span>
            </a>

            

<a href="{{ route('admin.orders.index') }}"
   class="menu-item {{ request()->is('admin/transaksi*') ? 'active' : '' }}">
    <i class="fa-solid fa-receipt"></i>
    <span>Kelola Transaksi</span>
</a>

            <div class="menu-divider"></div>

            <p class="menu-label">PENGATURAN</p>

        

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>

        </div>

        <div class="sidebar-footer">
            <span>PEKEN MOJO</span>
            <small>Bangkit Bersama UMKM Mojokerto</small>
        </div>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari data di Peken Mojo...">
            </div>

            <div class="topbar-profile">
                <button class="notification">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="page-content">

            @yield('content')

        </section>

        <footer class="admin-footer">
            © {{ date('Y') }} Peken Mojo. Semua hak dilindungi.
        </footer>

    </main>

</div>

</body>
</html>
