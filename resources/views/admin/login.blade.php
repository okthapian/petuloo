<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Petuloo Workspace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/admin.css')
</head>
<body class="login-page">
    <div class="login-shell"><div class="login-intro"><a class="sidebar-brand" href="{{ route('home') }}"><span class="brand-mark">p<span>.</span></span><span>petuloo<small>WORKSPACE</small></span></a><div><span class="eyebrow">YOUR CREATIVE CORNER</span><h2>Satu tempat untuk<br>semua menu <em>baik.</em></h2><p>Kelola produk, kategori, dan cerita rasa Petuloo dengan lebih mudah.</p></div><span class="login-footnote">PETULOO INTERNAL · {{ date('Y') }}</span></div><main class="login-main"><div class="login-card"><span class="login-kicker"><span></span> ADMIN ACCESS</span><h1>Selamat datang<br>kembali<span>.</span></h1><p class="muted">Masuk untuk melanjutkan ke dashboard Petuloo.</p><form method="POST" action="{{ route('login.submit') }}">@csrf<label for="email">Alamat email</label><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@petuloo.com" autocomplete="username" required autofocus>@error('email') <p class="field-error" role="alert">{{ $message }}</p> @enderror<label for="password">Password</label><input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>@error('password') <p class="field-error" role="alert">{{ $message }}</p> @enderror<button class="primary-button full-button" type="submit">Masuk ke dashboard <span>↗</span></button></form><a class="back-link" href="{{ route('home') }}">← Kembali ke website</a></div></main></div>
</body>
</html>
