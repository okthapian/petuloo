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
<body class="min-w-80 bg-c0-50 font-sans text-sm text-c0-900">
    @php
        $navigation = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'dashboard'],
            ['label' => 'Pembelian / Kasir', 'route' => 'orders.index', 'active' => 'orders.*', 'icon' => 'orders'],
            ['label' => 'Pelanggan', 'route' => 'customers.index', 'active' => 'customers.*', 'icon' => 'customers'],
        ];
        if (auth()->user()->role === 'owner') {
            $navigation[] = ['label' => 'Produk', 'route' => 'products.index', 'active' => 'products.*', 'icon' => 'products'];
            $navigation[] = ['label' => 'Kategori', 'route' => 'categories.index', 'active' => 'categories.*', 'icon' => 'categories'];
            $navigation[] = ['label' => 'Akun staf', 'route' => 'staff.index', 'active' => 'staff.*', 'icon' => 'staff'];
        }
        $initial = mb_strtoupper(mb_substr(auth()->user()->name, 0, 1));
        $navClass = 'flex min-h-9 items-center gap-3 rounded-lg px-3 py-2 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white [&_svg]:size-[17px] [&_svg]:shrink-0';
    @endphp
    <div class="flex min-h-screen">
        <aside class="sticky top-0 flex h-screen w-[254px] shrink-0 flex-col border-r border-c0-800 bg-c0-900 px-3 pt-6 pb-4 text-c0-100 max-[820px]:hidden" aria-label="Navigasi admin">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 pb-6 text-[19px] leading-none font-bold tracking-[-.055em] text-c0-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"><span class="grid size-[35px] place-items-center rounded-[10px] bg-c0-100 text-[21px] tracking-[-.09em] text-c0-900">p.</span><span>petuloo<small class="mt-1 block text-[9px] font-medium tracking-[.11em] text-c0-400">ADMIN WORKSPACE</small></span></a>
            <div class="mx-1 mb-7 flex items-center gap-2.5 rounded-lg border border-c0-700 bg-c0-800 p-2 text-xs font-bold"><span class="grid size-[31px] shrink-0 place-items-center rounded-lg bg-c0-700 text-sm">P</span><span>Petuloo Workspace<small class="mt-1 block text-[10px] font-medium text-c0-400">Panel pengelolaan</small></span><span class="ml-auto text-base text-c0-400" aria-hidden="true">⌄</span></div>
            <nav class="flex flex-col gap-1" aria-label="Menu utama">
                <p class="px-3 pb-2 text-[11px] font-semibold text-c0-400">Workspace</p>
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="{{ $navClass }} {{ request()->routeIs($item['active']) ? 'bg-c0-700 font-bold text-white' : 'text-c0-300 hover:bg-c0-800 hover:text-white' }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                        @include('admin.partials.nav-icon', ['icon' => $item['icon']])
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <p class="px-3 pt-7 pb-2 text-[11px] font-semibold text-c0-400">Lainnya</p>
                <a href="{{ route('home') }}" class="{{ $navClass }} text-c0-300 hover:bg-c0-800 hover:text-white" target="_blank" rel="noopener">@include('admin.partials.nav-icon', ['icon' => 'external']) Lihat website <span class="ml-auto" aria-hidden="true">↗</span></a>
            </nav>
            <div class="mt-auto border-t border-c0-700 px-1.5 pt-3">
                <div class="flex items-center gap-2.5 px-1 py-2"><span class="grid size-[34px] shrink-0 place-items-center rounded-full border border-c0-600 bg-c0-700 text-xs font-bold text-c0-50">{{ $initial }}</span><span class="min-w-0 truncate text-xs font-bold">{{ auth()->user()->name }}<small class="mt-1 block text-[10px] font-medium text-c0-400">{{ auth()->user()->role === 'owner' ? 'Owner' : 'Karyawan' }}</small></span></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex w-full cursor-pointer justify-between rounded-lg px-2 py-2.5 text-left text-xs text-c0-300 hover:bg-c0-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Keluar dari akun <span aria-hidden="true">↗</span></button></form>
            </div>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex h-[62px] items-center justify-between gap-4 border-b border-c0-200 bg-white px-8 max-[820px]:h-[58px] max-[820px]:px-5">
                <div class="flex items-center gap-3 text-xs text-c0-500"><span>Workspace</span><span class="text-c0-300">/</span><strong class="font-semibold text-c0-900">@yield('title')</strong></div>
                <div class="flex items-center gap-3 max-[820px]:hidden"><span class="text-[11px] text-c0-500">{{ auth()->user()->role === 'owner' ? 'Owner' : 'Karyawan' }}</span><span class="grid size-[34px] place-items-center rounded-full border border-c0-200 bg-c0-100 text-xs font-bold text-c0-700">{{ $initial }}</span></div>
                <details class="relative hidden max-[820px]:block"><summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-c0-200 px-2.5 py-2 text-xs focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-c0-900 [&::-webkit-details-marker]:hidden">☰ <span>Menu</span></summary><nav class="absolute top-11 right-0 z-20 flex w-[215px] flex-col gap-0.5 rounded-lg border border-c0-200 bg-white p-2 shadow-lg [&_a]:block [&_a]:rounded-md [&_a]:p-2.5 [&_a]:text-xs [&_a:hover]:bg-c0-100 [&_button]:w-full [&_button]:cursor-pointer [&_button]:rounded-md [&_button]:p-2.5 [&_button]:text-left [&_button]:text-xs [&_button:hover]:bg-c0-100 [&_[aria-current=page]]:bg-c0-100" aria-label="Navigasi mobile">@foreach ($navigation as $item)<a href="{{ route($item['route']) }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a>@endforeach<a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website ↗</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form></nav></details>
            </header>
            <main class="mx-auto w-full max-w-[1500px] px-8 pt-9 pb-20 max-[820px]:px-5 max-[820px]:pt-7 max-[820px]:pb-16">
                @if (session('status')) <div class="mb-6 rounded-lg border border-c4-200 bg-c4-50 px-4 py-3 text-xs font-semibold text-c4-700" role="status">{{ session('status') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
