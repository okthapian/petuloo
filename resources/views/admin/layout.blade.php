<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Petuloo Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/admin.css')
</head>
<body class="admin-app">
    @php
        $navigation = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'dashboard'],
            ['label' => 'Pembelian / Kasir', 'route' => 'orders.index', 'active' => 'orders.*', 'icon' => 'orders'],
            ['label' => 'Produk', 'route' => 'products.index', 'active' => 'products.*', 'icon' => 'products'],
            ['label' => 'Kategori', 'route' => 'categories.index', 'active' => 'categories.*', 'icon' => 'categories'],
        ];
        $initial = mb_strtoupper(mb_substr(auth()->user()->name, 0, 1));
    @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <a href="{{ route('dashboard') }}" class="admin-brand"><span class="admin-brand-mark">p.</span><span>petuloo<small>ADMIN WORKSPACE</small></span></a>
            <div class="admin-workspace"><span class="admin-workspace-icon">P</span><span>Petuloo Workspace<small>Panel pengelolaan</small></span><span class="admin-workspace-chevron" aria-hidden="true">⌄</span></div>
            <nav class="admin-navigation" aria-label="Menu utama">
                <p class="admin-nav-label">Workspace</p>
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="admin-nav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                        @include('admin.partials.nav-icon', ['icon' => $item['icon']])
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <p class="admin-nav-label admin-nav-label-secondary">Lainnya</p>
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">@include('admin.partials.nav-icon', ['icon' => 'external']) Lihat website <span class="admin-nav-external" aria-hidden="true">↗</span></a>
            </nav>
            <div class="admin-sidebar-footer">
                <div class="admin-account"><span class="admin-avatar">{{ $initial }}</span><span class="admin-account-name">{{ auth()->user()->name }}<small>Administrator</small></span></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="admin-logout">Keluar dari akun <span aria-hidden="true">↗</span></button></form>
            </div>
        </aside>
        <div class="admin-content">
            <header class="admin-topbar">
                <div class="admin-breadcrumb"><span>Workspace</span><span class="admin-breadcrumb-separator">/</span><strong>@yield('title')</strong></div>
                <div class="admin-topbar-account"><span class="admin-topbar-role">Administrator</span><span class="admin-avatar">{{ $initial }}</span></div>
                <details class="admin-mobile-menu"><summary aria-label="Buka menu navigasi">☰ <span>Menu</span></summary><nav aria-label="Navigasi mobile">@foreach ($navigation as $item)<a href="{{ route($item['route']) }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a>@endforeach<a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website ↗</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></nav></details>
            </header>
            <main class="admin-main">
                @if (session('status')) <div class="admin-notice" role="status">{{ session('status') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
