<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/akun.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Days+One&family=Reem+Kufi+Fun:wght@400;500;600;700&family=Nico+Moji&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@800&display=swap" rel="stylesheet">
    <title>edit profile</title>
</head>
<body>
<div class="edit-profile-container">

    {{-- HEADER --}}
    <div class="edit-profile-header">
        <a href="{{ route('akun.index') }}" class="back-link">
            ← Kembali ke Akun
        </a>

        <h2>Edit Profil</h2>
        <p>Perbarui informasi akun Peken Mojo kamu.</p>
    </div>

    {{-- ALERT ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('akun.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- FOTO PROFIL --}}
        <div class="edit-photo-section">

            <div class="edit-photo-preview">
                @if ($user->foto)
                    <img
                        src="{{ asset('storage/' . $user->foto) }}"
                        alt="Foto Profil"
                    >
                @else
                    <div class="default-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="edit-photo-info">
                <h4>Foto Profil</h4>
                <p>JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

                <input type="file"
                       name="foto"
                       accept="image/jpeg,image/png,image/webp">

                @error('foto')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="edit-profile-divider"></div>

        {{-- NAMA --}}
        <div class="edit-form-group">
            <label>Nama Lengkap</label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $user->name) }}"
                   placeholder="Masukkan nama lengkap"
                   required>

            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div class="edit-form-group">
            <label>Email</label>

            <input type="email"
                   name="email"
                   value="{{ old('email', $user->email) }}"
                   placeholder="Masukkan email"
                   required>

            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- NOMOR HP --}}
        <div class="edit-form-group">
            <label>Nomor HP</label>

            <input type="text"
                   name="no_hp"
                   value="{{ old('no_hp', $user->no_hp) }}"
                   placeholder="Masukkan nomor HP">

            @error('no_hp')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- ALAMAT --}}
        <div class="edit-form-group">
            <label>Alamat</label>

            <textarea name="alamat"
                      placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>

            @error('alamat')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- BUTTON --}}
        <div class="edit-profile-actions">

            <a href="{{ route('akun.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

</body>
</html>