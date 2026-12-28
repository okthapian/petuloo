<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin Petuloo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/admin.css')
</head>
<body>
    <header class="admin-header">
        <a class="admin-brand" href="{{ route('products.index') }}">petuloo<span>.</span> <small>ADMIN</small></a>
        <nav aria-label="Navigasi admin">
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs ↗</a>
            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Keluar</button></form>
        </nav>
    </header>
    <main class="admin-main">
        @if (session('status'))
            <div class="notice" role="status">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
