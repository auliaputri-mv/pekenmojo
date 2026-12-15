<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi | PekenMojo</title>
</head>
<body>

    <h2>Lupa Kata Sandi?</h2>
    <p>Masukkan email yang terdaftar untuk mendapatkan tautan reset kata sandi.</p>

    <form method="POST" action="#">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="nama@email.com" required>

        <button type="submit">Kirim Link Reset</button>
    </form>

    <a href="{{ route('login') }}">Kembali ke Login</a>

</body>
</html>