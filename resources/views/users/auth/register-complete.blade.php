<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/login.css', 'resources/js/app.js'])

    <title>Lengkapi Data | PekenMojo</title>
</head>
<body>

    <main class="auth-container">

        <section class="auth-form">
            <div class="form-content">

                <h1>Lengkapi Data</h1>
                <p class="subtitle">
                    Selangkah lagi untuk bergabung dengan PekenMojo.
                </p>

                <form action="{{ route('register.complete.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- EMAIL --}}
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email"
                               value="{{ $email }}"
                               disabled>
                    </div>

                    {{-- NAMA --}}
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                        @error('name')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- NOMOR HP --}}
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="tel"
                               name="no_hp"
                               value="{{ old('no_hp') }}"
                               placeholder="Masukkan nomor HP"
                               required>
                        @error('no_hp')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  placeholder="Masukkan alamat lengkap"
                                  required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- FOTO PROFIL --}}
                    <div class="form-group">
                        <label>Foto Profil (Opsional)</label>
                        <input type="file"
                               name="foto"
                               accept="image/png,image/jpeg,image/webp">
                        @error('foto')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary">
                        Buat Akun
                    </button>

                </form>
            </div>
        </section>

    </main>

</body>
</html>