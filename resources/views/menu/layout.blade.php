<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Petuloo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 text-stone-900">
    <div class="bg-orange-600 px-4 py-2 text-center text-xs font-bold tracking-wider text-white sm:text-sm">LAGI LAPAR? ADA YANG ENAK DI PETULOO! <span aria-hidden="true">✳</span></div>
    <header class="relative z-10 bg-amber-50">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-5 lg:px-10" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="font-display text-4xl font-bold leading-none tracking-tighter sm:text-5xl" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-orange-600">.</span></a>
            <div class="flex items-center gap-5 text-sm font-bold sm:gap-8"><a class="transition-colors hover:text-orange-600" href="{{ route('home') }}">Beranda</a><a class="rounded-full bg-stone-900 px-4 py-3 text-white transition-colors hover:bg-orange-600 sm:px-6" href="{{ route('menu.index') }}">Semua Menu ↗</a></div>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="bg-stone-900 px-5 pt-16 pb-8 text-amber-50 lg:px-10"><div class="mx-auto max-w-7xl"><div class="flex flex-col justify-between gap-10 sm:flex-row sm:items-end"><div><a href="{{ route('home') }}" class="font-display text-6xl font-bold leading-none tracking-tighter sm:text-8xl" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-orange-400">.</span></a><p class="mt-4 max-w-xs text-sm text-amber-100/80">Makanan enak, momen seru, dan hari yang lebih berwarna.</p></div><div class="flex flex-wrap gap-7 text-sm font-bold"><a class="hover:text-orange-400" href="{{ route('menu.index') }}">Menu</a><a class="hover:text-orange-400" href="{{ route('home') }}#kategori">Kategori</a><a class="hover:text-orange-400" href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="mt-14 border-t border-white/20 pt-6 text-xs text-amber-100/70">© {{ date('Y') }} Petuloo. Made for good days.</div></div></footer>
</body>
</html>
