
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/login.css', 'resources/js/app.js'])

    <title>Buat Password | Peken Mojo</title>
</head>
<body>

<main class="auth-container">

    <section class="form-panel">
        <div class="form-wrapper">

            <div class="form-header">
                <h2>Buat Password!</h2>
                <p>Buat password untuk akun Peken Mojo kamu.</p>
            </div>

            <div class="form-group">
    <label>Email</label>
    <input type="email" value="{{ $email }}" disabled>
</div>

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

          <form action="{{ route('login.password.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="{{ $mode === 'login' ? 'Masukkan password akun' : 'Buat password baru' }}"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                    >
                        Lihat
                    </button>
                </div>
            </div>

                @if ($mode === 'register')

    {{-- SYARAT PASSWORD --}}
    <div class="password-requirements">
        <p class="requirement-title">Syarat password:</p>

        <p id="length" class="requirement">
            <span>○</span> Minimal 8 karakter
        </p>

        <p id="uppercase" class="requirement">
            <span>○</span> Minimal 1 huruf kapital (A-Z)
        </p>

        <p id="lowercase" class="requirement">
            <span>○</span> Minimal 1 huruf kecil (a-z)
        </p>

        <p id="number" class="requirement">
            <span>○</span> Minimal 1 angka (0-9)
        </p>
    </div>

    {{-- KONFIRMASI PASSWORD --}}
    <div class="form-group">
        <label>Konfirmasi Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                placeholder="Ulangi password"
                required
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword('password_confirmation', this)">
                Lihat
            </button>
        </div>

        <p id="match-message" class="match-message"></p>
    </div>

@endif

<button type="submit" class="btn-primary" id="submit-button">
    Lanjutkan
</button>

            </form>

            <div class="form-footer">
                <a href="{{ route('login') }}" class="btn-small">
                    Kembali ke Login
                </a>
            </div>

        </div>
    </section>

    <section class="brand-panel">

        <div class="brand-logo">
            <img src="{{ asset('images/LOGOOO.png') }}" alt="Logo Peken Mojo">
            <img src="{{ asset('images/TEKS LOGO.png') }}" alt="Peken Mojo">
        </div>

        <div class="brand-content">
            <h2>Sugeng Rawuh!</h2>

            <p>
                Satu langkah lagi untuk bergabung
                dan mendukung pelaku UMKM lokal Mojokerto.
            </p>
        </div>

        <a href="{{ route('home') }}" class="back-home">
            Kembali ke Beranda <span>↗</span>
        </a>

    </section>

</main>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Sembunyikan';
        } else {
            input.type = 'password';
            button.textContent = 'Lihat';
        }
    }

    @if ($mode === 'register')

    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const submitButton = document.getElementById('submit-button');
    const matchMessage = document.getElementById('match-message');

    function updateRequirement(id, valid) {
        const element = document.getElementById(id);

        element.classList.toggle('valid', valid);
        element.querySelector('span').textContent = valid ? '✓' : '○';
    }

    function validatePassword() {
        const value = password.value;
        const confirmValue = confirmation.value;

        const rules = {
            length: value.length >= 8,
            uppercase: /[A-Z]/.test(value),
            lowercase: /[a-z]/.test(value),
            number: /[0-9]/.test(value)
        };

        Object.entries(rules).forEach(([key, valid]) => {
            updateRequirement(key, valid);
        });

        const allValid = Object.values(rules).every(Boolean);
        const passwordMatch =
            value !== '' && value === confirmValue;

        if (confirmValue === '') {
            matchMessage.textContent = '';
            matchMessage.className = 'match-message';
        } else if (passwordMatch) {
            matchMessage.textContent = '✓ Password cocok';
            matchMessage.className = 'match-message valid';
        } else {
            matchMessage.textContent = '✕ Password belum cocok';
            matchMessage.className = 'match-message invalid';
        }

        submitButton.disabled = !(allValid && passwordMatch);
    }

    password.addEventListener('input', validatePassword);
    confirmation.addEventListener('input', validatePassword);

    validatePassword();

    @endif
</script>

</body>
</html>
