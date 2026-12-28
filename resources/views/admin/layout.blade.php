<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Petuloo Workspace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/admin.css')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <a class="sidebar-brand" href="{{ route('dashboard') }}"><span class="brand-mark">p<span>.</span></span><span>petuloo<small>WORKSPACE</small></span></a>
            <div class="workspace-label"><span class="workspace-dot"></span> Internal workspace <span class="workspace-chevron">⌄</span></div>
            <nav class="sidebar-nav" aria-label="Menu utama">
                <p class="nav-label">MENU UTAMA</p>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg> Dashboard</a>
                <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'is-active' : '' }}" @if (request()->routeIs('products.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg> Produk</a>
                <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'is-active' : '' }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg> Kategori</a>
                <p class="nav-label nav-label-secondary">LAINNYA</p>
                <a href="{{ route('home') }}" class="nav-item" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5M14 3h7v7M21 3 10 14"/></svg> Lihat website <span class="nav-trailing">↗</span></a>
            </nav>
            <div class="sidebar-bottom"><div class="profile-card"><span class="profile-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span class="profile-info"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar dari akun <span>↗</span></button></form></div>
        </aside>
        <div class="admin-content">
            <header class="admin-topbar"><div class="topbar-location"><span>Workspace</span><span class="topbar-divider">/</span><strong>@yield('title')</strong></div><div class="topbar-right"><span class="live-indicator"><span></span> Panel admin</span><span class="topbar-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div><details class="mobile-navigation"><summary aria-label="Buka navigasi admin">☰ <span>Menu</span></summary><nav aria-label="Navigasi mobile"><a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('products.index') }}">Produk</a><a href="{{ route('categories.index') }}">Kategori</a><a href="{{ route('home') }}">Lihat website ↗</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></nav></details></header>
            <main class="admin-main">
                @if (session('status')) <div class="notice" role="status"><span>✓</span>{{ session('status') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
