<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite([
    'resources/css/produkuser.css',
    'resources/js/app.js',
    'resources/js/produk.js',
    'resources/css/navbar.css',
    'resources/css/order-succes.css'
])
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Days+One&family=Reem+Kufi+Fun:wght@400;500;600;700&family=Nico+Moji&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@800&display=swap" rel="stylesheet">
    <title>@yield('title')</title>
</head>
<body>
<header class="navbar">

    
    {{-- LOGO --}}
    <div class="nav-left">
        <a href="/" class="logoo">
            <img class="logoo-logo" src="{{ asset('images/LOGOOO.png') }}" alt="Logo">
            <img class="logoo-teks" src="{{ asset('images/TEKS LOGO.png') }}" alt="Peken Mojo">
        </a>
    </div>

    {{-- MENU --}}
    <nav class="nav-menu">

        <a href="/" class="active">Beranda</a>
        <a href="/#populer">Populer</a>

        <div class="dropdown">
            <a href="#" class="dropdown-toggle"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
                Kategori <i class="bi bi-chevron-down"></i>
            </a>

            
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="{{ route('kategori.show', 'kuliner') }}">
                    Kuliner
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="{{ route('kategori.show', 'kerajinan') }}">
                    Kerajinan
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="{{ route('kategori.show', 'pertanian') }}">
                    Pertanian
                </a>
            </li>
        </ul>

        </div>

        <a href="/#umkm">UMKM</a>
        <a href="/#tentang">Tentang</a>

    </nav>

    {{-- BAGIAN KANAN --}}
    <div class="nav-right">

        <form action="{{ route('search') }}" method="GET" class="search-form">

    <input
            type="text"
            name="search"
            placeholder="Cari..."
            value="{{ request('search') }}"
        >

        <button type="submit">
            <i class="bi bi-search"></i>
        </button>

</form>

        @guest
            <a href="{{ route('login') }}" class="login-button">
                LOGIN
            </a>
        @endguest

        @auth
    <div class="dropdown user-dropdown">

        <button class="user-profile dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">

            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <span>{{ Auth::user()->name }}</span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">

            <li>
                <a class="dropdown-item" href="{{ route('akun.index') }}">
                    <i class="bi bi-person me-2"></i>
                    Akun Saya
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="/pesan-saya">
                    <i class="bi bi-chat-dots me-2"></i>
                    Pesan Saya
                </a>
            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item text-danger" type="submit">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Keluar
                    </button>
                </form>
            </li>

        </ul>
    </div>
@endauth

    </div>

</header>



    <main>
        @yield('content')
    </main>

</body>
</html>