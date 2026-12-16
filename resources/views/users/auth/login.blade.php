
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/login.css', 'resources/js/app.js'])

    <title>Login | Peken Mojo</title>
</head>
<body>


    <main class="auth-container">

        {{-- FORM PANEL --}}
        <section class="form-panel">
            <div class="form-wrapper">

                <div class="form-header">
                    <h2>Mulai atau Masuk?</h2>
                    <p>Masuk atau buat akun Peken Mojo kamu.</p>
                </div>

                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="login-error">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- GOOGLE LOGIN --}}
                <a href="{{ route('google.redirect') }}" class="google-button">
                    <img src="{{ asset('images/Google.png') }}" alt="Google">
                    Lanjutkan dengan Google
                </a>

                <div class="divider">
                    <span>atau lanjutkan dengan email</span>
                </div>

                {{-- EMAIL FORM --}}
                <form action="{{ route('login.check-email') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email kamu"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>

                    <button type="submit" class="btn-primary">
                        Lanjutkan
                    </button>
                </form>

                <div class="form-footer">
                    <p>Sudah siap bergabung dengan kami?</p>

                    <a href="{{ route('home') }}" class="btn-small">
                        Jelajahi Peken Mojo
                    </a>
                </div>

            </div>
        </section>

        {{-- BRAND PANEL --}}
        <section class="brand-panel">
            

            <div class="brand-logo">
                <img src="{{ asset('images/LOGOOO.png') }}" alt="Logo Peken Mojo">
                <img src="{{ asset('images/TEKS LOGO.png') }}" alt="Peken Mojo">
            </div>

            <div class="brand-content">
                <h2>Sugeng Rawuh!</h2>

                <p>
                    Temukan berbagai produk unggulan,
                    jelajahi kreativitas, dan dukung
                    pelaku UMKM lokal Mojokerto.
                </p>
            </div>

            
<a href="{{ route('home') }}" class="back-home">
                Kembali ke Beranda <span>↗</span>
            </a>
        </section>

    </main>

</body>
</html>
