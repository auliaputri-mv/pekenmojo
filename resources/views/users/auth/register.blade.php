
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/register.css', 'resources/js/app.js'])
    <script>
    const slideDirection = sessionStorage.getItem("authSlideDirection");

    if (slideDirection) {
        sessionStorage.removeItem("authSlideDirection");

        document.documentElement.dataset.slideIn = slideDirection;

        document.documentElement.classList.add(
            Number(slideDirection) < 0
                ? "auth-slide-in-left"
                : "auth-slide-in-right"
        );
    }
</script>
    <title>Daftar Akun | PekenMojo</title>
</head>
<body data-auth-page="register">

    <main class="auth-container register-container">

        <!-- PANEL KIRI -->
        <section class="brand-panel">

            <div class="brand-logo">
                <img src="{{ asset('images/LOGOOO.png') }}" alt="Logo PekenMojo">
                <img src="{{ asset('images/TEKS LOGO.png') }}" alt="PekenMojo">
            </div>

            <div class="brand-content">
                <h2>Bergabung dan tumbuh<br>bersama UMKM lokal.</h2>
                <p>
                    Kenali usaha, jelajahi karya, dan dukung
                    potensi lokal Mojokerto.
                </p>
            </div>

            <a href="{{ route('home') }}" class="back-home">
                Kembali ke Beranda <span>←</span>
            </a>

        </section>


        <!-- PANEL KANAN -->
        <section class="form-panel">

            <div class="form-wrapper">

                <header class="form-header">
                    <h2>Buat akun baru</h2>
                    <p>Mulai perjalanan Anda bersama PekenMojo.</p>
                </header>
                @if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="name">Nama pengguna</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Masukkan nama pengguna"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

<div class="form-group">
    <label for="password">Kata sandi</label>

    <div class="password-wrapper">
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Buat kata sandi"
            required
        >

        <button type="button" class="toggle-password"
            onclick="togglePassword('password')">
            Tampilkan
        </button>
    </div>

    <!-- Persyaratan password -->
    <div class="password-requirements hidden">
    <p id="req-length">
        <span class="check-icon">○</span>
        Minimal 8 karakter
    </p>

    <p id="req-uppercase">
        <span class="check-icon">○</span>
        Minimal 1 huruf kapital (A-Z)
    </p>

    <p id="req-number">
        <span class="check-icon">○</span>
        Minimal 1 angka (0-9)
    </p>

    <p id="req-symbol">
        <span class="check-icon">○</span>
        Minimal 1 karakter spesial (@, #, !)
    </p>
    </div>
</div>


<div class="form-group">
    <label for="password_confirmation">
        Konfirmasi kata sandi
    </label>

    <div class="password-wrapper">
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Ulangi kata sandi"
            required
        >

        <button type="button" class="toggle-password"
            onclick="togglePassword('password_confirmation')">
            Tampilkan
        </button>
    </div>
</div>
       


                    <div class="terms-group">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">
                            Saya menyetujui
                            <a href="#">Syarat & Ketentuan</a>
                            serta <a href="#">Kebijakan Privasi</a>.
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">
                        Daftar
                    </button>

                </form>

                <div class="divider">
                    <span>atau lanjutkan dengan</span>
                </div>

                <a href="{{ route('google.redirect') }}" class="google-button">
                    <img src="{{ asset('images/Google.png') }}" alt="Google">
                    Lanjutkan dengan Google
                </a>

                <div class="form-footer">
                    <p>Sudah punya akun?</p>
                    <a href="{{ route('login') }}" class="btn-small">
                        Masuk
                    </a>
                </div>

            </div>

        </section>

    </main>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const button = input.parentElement.querySelector('.toggle-password');

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                button.textContent = 'Tampilkan';
            }
        }
    </script>

</body>
</html>
