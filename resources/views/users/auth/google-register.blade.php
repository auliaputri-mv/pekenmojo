
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/login.css', 'resources/js/app.js'])

    <title>Lengkapi Data | Peken Mojo</title>

    <style>
        .google-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .google-profile img {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
        }

        .google-profile p {
            margin: 3px 0 0;
            font-size: 13px;
            color: #777;
        }

        .form-group textarea {
            width: 100%;
            min-height: 105px;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font: inherit;
            resize: vertical;
            box-sizing: border-box;
        }

        .form-group input[readonly] {
            background: #f5f2ed;
            cursor: default;
        }

        .form-note {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        .login-error {
            margin-bottom: 16px;
        }
    </style>
</head>

<body>

<main class="auth-container">

    {{-- FORM PANEL --}}
    <section class="form-panel">

        <div class="form-wrapper">

            <header class="form-header">
                <h2>Lengkapi Data!</h2>
                <p>
                    Satu langkah lagi untuk bergabung
                    bersama Peken Mojo.
                </p>
            </header>

            {{-- ERROR --}}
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

            {{-- PROFIL GOOGLE --}}
            <div class="google-profile">

                @if (!empty($googleData['foto']))
                    <img
                        src="{{ $googleData['foto'] }}"
                        alt="Foto profil Google"
                        referrerpolicy="no-referrer"
                    >
                @else
                    <img
                        src="{{ asset('images/LOGOOO.png') }}"
                        alt="Profil Peken Mojo"
                    >
                @endif

                <div>
                    <strong>{{ $googleData['name'] }}</strong>
                    <p>Terhubung dengan Google</p>
                </div>

            </div>

            <form
                action="{{ route('google.register.store') }}"
                method="POST"
            >
                @csrf

                {{-- NAMA --}}
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        id="name"
                        value="{{ $googleData['name'] }}"
                        readonly
                    >

                    <p class="form-note">
                        Nama diambil otomatis dari akun Google.
                    </p>
                </div>

                {{-- EMAIL --}}
                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        value="{{ $googleData['email'] }}"
                        readonly
                    >
                </div>

                {{-- NOMOR HP --}}
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>

                    <input
                        type="tel"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Masukkan nomor HP"
                        maxlength="20"
                        required
                    >

                    @error('no_hp')
                        <small class="error-message">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- ALAMAT --}}
                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap, kecamatan, dan kota..."
                        required
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <small class="error-message">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">
                    Simpan dan Mulai Berbelanja
                </button>

            </form>

            <div class="form-footer">
                <p>Ingin menggunakan akun lain?</p>

                <a href="{{ route('login') }}" class="btn-small">
                    Kembali ke Login
                </a>
            </div>

        </div>

    </section>

    {{-- BRAND PANEL --}}
    <section class="brand-panel">

        <div class="brand-logo">
            <img
                src="{{ asset('images/LOGOOO.png') }}"
                alt="Logo Peken Mojo"
            >

            <img
                src="{{ asset('images/TEKS LOGO.png') }}"
                alt="Peken Mojo"
            >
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
