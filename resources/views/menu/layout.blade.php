<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Petuloo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="announcement">GOOD FOOD. GOOD COFFEE. GOOD DAYS. ✳</div>
    <header class="site-header"><nav class="nav-shell menu-shell" aria-label="Navigasi utama"><a href="{{ route('home') }}" class="brand">petuloo<span class="brand-dot">.</span></a><div class="menu-nav"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('menu.index') }}">Semua Menu ↗</a></div></nav></header>
    <main>@yield('content')</main>
    <footer class="footer"><div class="footer-top"><a href="{{ route('home') }}" class="footer-brand">petuloo<span>.</span></a><div class="footer-links"><a href="{{ route('menu.index') }}">Menu Kami</a><a href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="footer-bottom"><span>© {{ date('Y') }} Petuloo. Made for good days.</span></div></footer>
</body>
</html>
