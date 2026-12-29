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
<body class="bg-[#f6f7f5] font-sans text-[#1f2925]">
    @php
        $navItem = 'flex items-center gap-3 rounded-lg px-3.5 py-3 text-xs font-semibold text-[#b4c7ba] transition-colors hover:bg-[#2a3c32] hover:text-white focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-[#e87885] [&_svg]:size-[17px] [&_svg]:shrink-0';
        $activeNav = 'bg-[#d8e7da] font-bold text-[#1b3529]';
        $avatar = 'grid size-[34px] shrink-0 place-items-center rounded-full bg-[#e8b9a5] text-[13px] font-bold text-[#523425]';
    @endphp
    <div class="flex min-h-screen">
        <aside class="sticky top-0 flex h-screen w-[250px] shrink-0 flex-col bg-[#172721] px-4 pt-[31px] pb-[18px] text-[#eff4ef] max-[1150px]:w-[215px] max-[820px]:hidden" aria-label="Navigasi admin">
            <a class="flex items-center gap-[11px] px-[11px] font-display text-2xl leading-none font-bold tracking-[-.07em] text-white focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-[#e87885]" href="{{ route('dashboard') }}"><span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-[#ef9eaa] pr-[5px] font-display text-[28px] leading-none font-bold tracking-[-.14em] text-[#203329]">p<span class="text-white">.</span></span><span class="flex flex-col gap-1.5">petuloo<small class="font-sans text-[9px] leading-none font-bold tracking-[.19em] text-[#92ada0]">WORKSPACE</small></span></a>
            <div class="mx-2 mt-[35px] mb-[37px] flex items-center gap-[9px] rounded-lg border border-[#33483e] px-2.5 py-3 text-[11px] font-semibold text-[#d4e0d7]"><span class="inline-block size-[7px] shrink-0 rounded-full bg-[#a5dcb3]"></span> Internal workspace <span class="ml-auto text-[15px] text-[#9aad9f]">⌄</span></div>
            <nav class="flex flex-col gap-[5px]" aria-label="Menu utama">
                <p class="mb-[11px] px-[15px] text-[9px] font-bold tracking-[.19em] text-[#839e90]">MENU UTAMA</p>
                <a href="{{ route('dashboard') }}" class="{{ $navItem }} {{ request()->routeIs('dashboard') ? $activeNav : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg> Dashboard</a>
                <a href="{{ route('orders.index') }}" class="{{ $navItem }} {{ request()->routeIs('orders.*') ? $activeNav : '' }}" @if (request()->routeIs('orders.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"/><path d="M8 8h8M8 12h8"/></svg> Pembelian / Kasir</a>
                <a href="{{ route('products.index') }}" class="{{ $navItem }} {{ request()->routeIs('products.*') ? $activeNav : '' }}" @if (request()->routeIs('products.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg> Produk</a>
                <a href="{{ route('categories.index') }}" class="{{ $navItem }} {{ request()->routeIs('categories.*') ? $activeNav : '' }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg> Kategori</a>
                <p class="mt-[29px] mb-[11px] px-[15px] text-[9px] font-bold tracking-[.19em] text-[#839e90]">LAINNYA</p>
                <a href="{{ route('home') }}" class="{{ $navItem }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5M14 3h7v7M21 3 10 14"/></svg> Lihat website <span class="ml-auto text-[15px]">↗</span></a>
            </nav>
            <div class="mt-auto border-t border-[#35483c] pt-[22px]"><div class="flex items-center gap-2.5 px-2 pb-[17px]"><span class="{{ $avatar }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span class="flex min-w-0 flex-col gap-[3px]"><strong class="truncate text-[11px]">{{ auth()->user()->name }}</strong><small class="text-[10px] text-[#9db5a6]">Administrator</small></span></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="flex w-full cursor-pointer justify-between px-2 py-[11px] text-left text-[11px] font-semibold text-[#b3c8b9] hover:text-white focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-[#e87885]" type="submit">Keluar dari akun <span>↗</span></button></form></div>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex h-[70px] items-center justify-between border-b border-[#e9eeea] bg-white px-[43px] max-[1150px]:px-7 max-[820px]:h-16 max-[820px]:px-5"><div class="flex items-center gap-3 text-[11px] text-[#94a19a]"><span>Workspace</span><span class="text-[#c9d3cd]">/</span><strong class="font-bold text-[#28372e]">@yield('title')</strong></div><div class="flex items-center gap-6 max-[820px]:hidden"><span class="flex items-center gap-2 text-[11px] font-semibold text-[#778b7e]"><span class="inline-block size-[7px] shrink-0 rounded-full bg-[#56b887]"></span> Panel admin</span><span class="{{ $avatar }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span></div><details class="relative hidden max-[820px]:block"><summary class="cursor-pointer list-none rounded-md border border-[#e1e8e2] p-2.5 text-[13px] font-bold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-[#e87885] [&::-webkit-details-marker]:hidden">☰ <span class="ml-[5px] text-[11px]">Menu</span></summary><nav class="absolute top-12 right-0 z-10 flex w-[190px] flex-col rounded-lg border border-[#e1e8e2] bg-white p-2 shadow-[0_12px_35px_#10251a20] [&_a]:block [&_a]:w-full [&_a]:p-[11px] [&_a]:text-xs [&_a]:font-semibold [&_a:hover]:bg-[#f1f7f1] [&_button]:block [&_button]:w-full [&_button]:cursor-pointer [&_button]:p-[11px] [&_button]:text-left [&_button]:text-xs [&_button]:font-semibold [&_button:hover]:bg-[#f1f7f1] [&_a:focus-visible]:outline-3 [&_button:focus-visible]:outline-3 [&_a:focus-visible]:outline-[#e87885] [&_button:focus-visible]:outline-[#e87885]" aria-label="Navigasi mobile"><a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('orders.index') }}">Pembelian / Kasir</a><a href="{{ route('products.index') }}">Produk</a><a href="{{ route('categories.index') }}">Kategori</a><a href="{{ route('home') }}">Lihat website ↗</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></nav></details></header>
            <main class="mx-auto w-full max-w-[1520px] px-[43px] pt-11 pb-[90px] max-[1150px]:px-7 max-[820px]:px-5 max-[820px]:pt-[30px] max-[820px]:pb-[70px]">
                @if (session('status')) <div class="mb-[25px] flex items-center gap-2.5 rounded-lg border border-[#b9debf] bg-[#ecf8ed] px-[17px] py-[13px] text-xs font-semibold text-[#2b663f]" role="status"><span class="text-lg">✓</span>{{ session('status') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
