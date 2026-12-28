<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Petuloo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite('resources/css/admin.css')
</head>
<body class="login-page">
    <main class="login-card">
        <a class="admin-brand" href="{{ route('home') }}">petuloo<span>.</span></a>
        <p class="eyebrow">RUANG KERJA PETULOO</p>
        <h1>Selamat datang<br><em>kembali.</em></h1>
        <p class="muted">Masuk untuk mengelola menu dan produk.</p>
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            @error('password') <p class="field-error" role="alert">{{ $message }}</p> @enderror
            <button class="primary-button full-button" type="submit">Masuk ke admin <span>↗</span></button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Kembali ke situs</a>
    </main>
</body>
</html>
