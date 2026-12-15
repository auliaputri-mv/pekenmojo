
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/admin-login.css', 'resources/js/app.js'])

    <title>Admin Login | Peken Mojo</title>
</head>
<body>

    <main class="auth-container">

        {{-- FORM PANEL --}}
        <section class="form-panel">
            <div class="form-wrapper">

                <div class="form-header">
                    <h2>Login Administrator</h2>
                    <p>Masuk ke dashboard pengelolaan Peken Mojo.</p>
                </div>

                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Email Administrator</label>
                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email admin"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="admin-password"
                                placeholder="Masukkan password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="toggleAdminPassword()"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="form-footer">
                    <p>
                        Halaman khusus administrator.<br>
                        Akses hanya diberikan kepada pengelola Peken Mojo.
                    </p>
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
                <h2>Welcome, Administrator!</h2>

                <p>
                    Kelola dan kembangkan Peken Mojo.
                    Satu ruang untuk mengatur produk,
                    UMKM, serta seluruh aktivitas platform.
                </p>
            </div>

            <a href="{{ route('home') }}" class="back-home">
                Kembali ke Beranda <span>↗</span>
            </a>

        </section>

    </main>

    <script>
        function toggleAdminPassword() {
            const password = document.getElementById('admin-password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
