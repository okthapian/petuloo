<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Petuloo, tempat menemukan makanan dan minuman enak untuk bikin harimu lebih seru.">
    <title>Petuloo | Makan enak, mood naik!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-amber-50 text-stone-900">
    <div class="bg-orange-600 px-4 py-2 text-center text-xs font-bold tracking-wider text-white sm:text-sm">LAGI LAPAR? ADA YANG ENAK DI PETULOO! <span aria-hidden="true">✳</span></div>

    <header class="relative z-20 bg-amber-50">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-5 lg:px-10" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="font-display text-4xl font-bold leading-none tracking-tighter text-stone-900 sm:text-5xl" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-orange-600">.</span></a>
            <div class="hidden items-center gap-8 text-sm font-bold lg:flex">
                <a class="transition-colors hover:text-orange-600" href="{{ route('menu.index') }}">Semua Menu</a>
                <a class="transition-colors hover:text-orange-600" href="#kategori">Kategori</a>
                <a class="transition-colors hover:text-orange-600" href="#favorit">Favorit</a>
                <a class="transition-colors hover:text-orange-600" href="#tentang">Tentang Kami</a>
            </div>
            <a href="{{ route('menu.index') }}" class="hidden items-center gap-3 rounded-full bg-stone-900 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-orange-600 sm:inline-flex">Jelajahi Menu <span aria-hidden="true">↗</span></a>
            <details class="relative sm:hidden">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-full border-2 border-stone-900 text-xl font-bold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 [&::-webkit-details-marker]:hidden" aria-label="Buka navigasi">☰</summary>
                <div class="absolute top-14 right-0 flex w-48 flex-col gap-1 rounded-2xl border-2 border-stone-900 bg-amber-50 p-3 text-sm font-bold shadow-lg [&_a]:rounded-lg [&_a]:px-3 [&_a]:py-2 [&_a:hover]:bg-amber-200">
                    <a href="{{ route('menu.index') }}">Semua Menu</a>
                    <a href="#kategori">Kategori</a>
                    <a href="#favorit">Favorit</a>
                    <a href="#tentang">Tentang Kami</a>
                </div>
            </details>
        </nav>
    </header>

    <main>
        <section class="relative overflow-hidden bg-amber-300" aria-labelledby="hero-title">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-5 pt-16 pb-20 lg:min-h-[650px] lg:grid-cols-2 lg:gap-0 lg:px-10 lg:py-20">
                <div class="relative z-10">
                    <span class="inline-flex -rotate-2 items-center gap-2 rounded-full bg-white px-5 py-2 text-xs font-extrabold tracking-wider text-orange-700 shadow-sm sm:text-sm"><span aria-hidden="true">✳</span> GOOD FOOD, GOOD MOOD</span>
                    <h1 id="hero-title" class="font-display mt-8 max-w-2xl text-6xl leading-[0.98] font-bold tracking-tighter sm:text-7xl lg:text-8xl">Makan enak,<br><span class="text-orange-600">mood naik!</span></h1>
                    <p class="mt-7 max-w-md text-base leading-relaxed sm:text-lg">Pilih rasa favoritmu, nikmati setiap suapnya. Di Petuloo, momen makan selalu jadi momen yang seru.</p>
                    <div class="mt-9 flex flex-wrap items-center gap-5">
                        <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-8 rounded-full bg-stone-900 px-7 py-4 text-sm font-bold text-white shadow-lg transition-transform hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-900">Lihat Semua Menu <span class="text-lg" aria-hidden="true">↗</span></a>
                        <a href="#favorit" class="border-b-2 border-stone-900 pb-1 text-sm font-bold transition-colors hover:text-orange-700">Intip yang favorit ↓</a>
                    </div>
                    <div class="mt-12 flex items-center gap-3 text-sm font-semibold"><span class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-600 text-xl text-white" aria-hidden="true">♥</span> Dibuat untuk hari yang lebih menyenangkan.</div>
                </div>
                <div class="relative mx-auto flex w-full max-w-xl items-center justify-center lg:max-w-none">
                    <div class="absolute inset-x-8 top-8 bottom-4 rotate-6 rounded-full bg-orange-500 sm:inset-x-10 lg:inset-x-4"></div>
                    <div class="relative aspect-square w-[88%] overflow-hidden rounded-full border-[10px] border-amber-100 shadow-2xl sm:w-[82%] lg:w-[92%]">
                        <img class="h-full w-full object-cover" src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1100&q=85" alt="Semangkuk makanan segar penuh warna" fetchpriority="high">
                    </div>
                    <div class="font-display absolute top-5 right-0 flex h-24 w-24 rotate-12 flex-col items-center justify-center rounded-full bg-lime-300 text-center text-sm font-bold leading-tight shadow-lg sm:top-10 sm:h-32 sm:w-32 sm:text-lg lg:right-0">fresh<br>and fun! <span aria-hidden="true">✳</span></div>
                    <div class="absolute bottom-3 left-0 -rotate-6 rounded-2xl bg-white px-5 py-3 text-xs font-extrabold shadow-xl sm:bottom-8 sm:text-sm">ENAKNYA BIKIN BALIK LAGI <span aria-hidden="true">↗</span></div>
                </div>
            </div>
            <span class="font-display absolute -bottom-9 -left-5 hidden text-9xl text-orange-500/40 lg:block" aria-hidden="true">✳</span>
        </section>

        <div class="overflow-hidden bg-stone-900 py-4 text-center text-sm font-bold tracking-widest text-amber-100" aria-label="Petuloo, makanan enak dan hari menyenangkan">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-6 gap-y-2 px-5 sm:justify-between"><span>GOOD FOOD</span><span class="text-orange-400" aria-hidden="true">✳</span><span>GOOD MOOD</span><span class="text-orange-400" aria-hidden="true">✳</span><span>GOOD DAYS</span><span class="text-orange-400" aria-hidden="true">✳</span><span>MADE WITH LOVE</span></div>
        </div>

        <section id="kategori" class="mx-auto max-w-7xl px-5 py-20 lg:px-10 lg:py-28" aria-labelledby="categories-title">
            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div><span class="text-sm font-extrabold tracking-widest text-orange-600">01 / PILIH SESUAI MOOD</span><h2 id="categories-title" class="font-display mt-3 text-4xl font-bold leading-tight tracking-tighter sm:text-6xl">Lagi pengin <span class="text-orange-600">apa?</span></h2></div>
                <p class="max-w-sm text-sm leading-relaxed text-stone-600 sm:text-base">Dari yang bikin kenyang sampai yang bikin segar, temukan teman makan yang pas untuk hari ini.</p>
            </div>
            @if ($categories->isEmpty())
                <div class="rounded-3xl bg-amber-200 p-10 text-center"><p class="font-display text-2xl font-bold">Pilihan seru sedang disiapkan!</p><a href="{{ route('menu.index') }}" class="mt-4 inline-block font-bold underline underline-offset-4">Lihat semua menu ↗</a></div>
            @else
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($categories as $category)
                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}" @class(['group relative flex min-h-80 flex-col overflow-hidden rounded-3xl p-6 transition-transform hover:-translate-y-2 sm:min-h-96', 'bg-orange-200' => $loop->index % 3 === 0, 'bg-lime-200' => $loop->index % 3 === 1, 'bg-sky-200' => $loop->index % 3 === 2])>
                            <div class="flex items-start justify-between gap-3"><span class="rounded-full bg-white/80 px-4 py-2 text-xs font-extrabold tracking-wide">MENU / 0{{ $loop->iteration }}</span><span class="flex h-11 w-11 items-center justify-center rounded-full bg-stone-900 text-xl text-white transition-transform group-hover:rotate-45" aria-hidden="true">↗</span></div>
                            <div class="mx-auto my-4 h-48 w-48 overflow-hidden rounded-full border-8 border-white/60 shadow-lg sm:h-56 sm:w-56">
                                <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" src="{{ $category->products->first()?->image_path ? asset('storage/'.$category->products->first()->image_path) : ['https://images.unsplash.com/photo-1568909344668-6f14a07b56ae?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=600&q=80', 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=600&q=80'][$loop->index % 3] }}" alt="Pilihan menu {{ $category->name }}">
                            </div>
                            <div class="mt-auto"><h3 class="font-display text-3xl font-bold tracking-tight">{{ $category->name }}</h3><p class="mt-1 text-sm font-medium">Temukan rasa favoritmu di sini.</p><p class="mt-3 font-display text-xl font-bold">Mulai Rp {{ number_format($category->starting_price, 0, ',', '.') }}</p></div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-10 text-center"><a href="{{ route('menu.index') }}" class="inline-flex items-center gap-6 rounded-full border-2 border-stone-900 px-6 py-3 text-sm font-bold transition-colors hover:bg-stone-900 hover:text-white">Lihat semua kategori <span aria-hidden="true">↗</span></a></div>
            @endif
        </section>

        <section id="favorit" class="bg-lime-200 py-20 lg:py-28" aria-labelledby="favorites-title">
            <div class="mx-auto max-w-7xl px-5 lg:px-10">
                <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><span class="text-sm font-extrabold tracking-widest text-orange-700">02 / THE CROWD FAVORITES</span><h2 id="favorites-title" class="font-display mt-3 text-4xl font-bold leading-tight tracking-tighter sm:text-6xl">Yang selalu jadi <span class="text-orange-700">favorit.</span></h2></div><a href="{{ route('menu.index') }}" class="w-fit border-b-2 border-stone-900 pb-1 text-sm font-bold">Lihat semua menu ↗</a></div>
                @if ($featured->isEmpty())
                    <div class="rounded-3xl bg-white/70 p-10 text-center"><p class="font-display text-2xl font-bold">Menu favorit segera hadir.</p><a href="{{ route('menu.index') }}" class="mt-4 inline-block font-bold underline underline-offset-4">Jelajahi menu ↗</a></div>
                @else
                    <div class="grid gap-6 md:grid-cols-3">
                        @foreach ($featured as $product)
                            <a href="{{ route('menu.show', ['product' => $product->slug]) }}" class="group overflow-hidden rounded-3xl bg-amber-50 shadow-sm transition-transform hover:-translate-y-2">
                                <div class="relative h-64 overflow-hidden bg-amber-200 sm:h-72"><img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=700&q=80' }}" alt="{{ $product->name }}"><span class="absolute top-4 left-4 rounded-full bg-white px-4 py-2 text-xs font-extrabold">{{ $product->is_available ? 'PALING DISUKA ✳' : 'SEDANG HABIS' }}</span></div>
                                <div class="p-6"><span class="text-xs font-extrabold tracking-widest text-orange-700">{{ strtoupper($product->category->name) }}</span><div class="mt-2 flex items-start justify-between gap-3"><h3 class="font-display text-2xl font-bold tracking-tight">{{ $product->name }}</h3><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xl text-white transition-transform group-hover:rotate-45" aria-hidden="true">↗</span></div><p class="mt-2 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p><p class="mt-4 font-display text-xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p></div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="tentang" class="grid lg:grid-cols-2" aria-labelledby="about-title">
            <div class="relative min-h-80 overflow-hidden bg-orange-200 sm:min-h-[500px]"><img class="absolute inset-0 h-full w-full object-cover" loading="lazy" src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=85" alt="Suasana hangat menikmati makanan bersama"><span class="absolute bottom-6 left-6 rotate-[-6deg] rounded-full bg-amber-300 px-5 py-3 font-display text-lg font-bold shadow-lg sm:bottom-10 sm:left-10">good times, good bites! ✳</span></div>
            <div class="flex flex-col items-start justify-center bg-sky-200 px-6 py-20 sm:px-12 lg:px-20 lg:py-28"><span class="text-sm font-extrabold tracking-widest text-orange-700">03 / KENALAN YUK</span><h2 id="about-title" class="font-display mt-5 max-w-xl text-4xl font-bold leading-tight tracking-tighter sm:text-6xl">Bukan cuma soal makan. <span class="text-orange-700">Ini soal momen.</span></h2><p class="mt-7 max-w-lg text-base leading-relaxed">Makanan enak punya cara sederhana untuk bikin hari terasa lebih baik. Petuloo hadir buat nemenin obrolan, jeda sebentar, dan momen-momen kecil yang layak dirayakan.</p><a href="{{ route('menu.index') }}" class="mt-9 inline-flex items-center gap-7 rounded-full bg-stone-900 px-7 py-4 text-sm font-bold text-white transition-colors hover:bg-orange-600">Cari teman makanmu <span aria-hidden="true">↗</span></a></div>
        </section>

        <section class="relative overflow-hidden bg-orange-500 px-5 py-20 text-center text-white sm:py-28" aria-labelledby="cta-title"><div class="font-display absolute top-0 left-4 text-8xl text-amber-300/60" aria-hidden="true">✳</div><span class="text-sm font-extrabold tracking-widest">SOMETHING DELICIOUS AWAITS</span><h2 id="cta-title" class="font-display mx-auto mt-5 max-w-3xl text-5xl font-bold leading-tight tracking-tighter sm:text-7xl">Hari ini enaknya makan apa?</h2><p class="mx-auto mt-5 max-w-lg text-base leading-relaxed">Apa pun mood kamu, ada pilihan seru yang siap bikin harimu lebih berwarna.</p><a href="{{ route('menu.index') }}" class="mt-9 inline-flex items-center gap-8 rounded-full bg-white px-8 py-4 text-sm font-bold text-stone-900 transition-transform hover:-translate-y-1">Yuk, pilih menunya <span aria-hidden="true">↗</span></a><div class="font-display absolute right-4 bottom-0 text-8xl text-amber-300/60" aria-hidden="true">✳</div></section>
    </main>

    <footer class="bg-stone-900 px-5 pt-16 pb-8 text-amber-50 lg:px-10"><div class="mx-auto max-w-7xl"><div class="flex flex-col justify-between gap-10 sm:flex-row sm:items-end"><div><a href="{{ route('home') }}" class="font-display text-6xl font-bold leading-none tracking-tighter sm:text-8xl" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-orange-400">.</span></a><p class="mt-4 max-w-xs text-sm text-amber-100/80">Makanan enak, momen seru, dan hari yang lebih berwarna.</p></div><div class="flex flex-wrap gap-x-7 gap-y-3 text-sm font-bold"><a class="hover:text-orange-400" href="{{ route('menu.index') }}">Menu</a><a class="hover:text-orange-400" href="#kategori">Kategori</a><a class="hover:text-orange-400" href="#favorit">Favorit</a><a class="hover:text-orange-400" href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="mt-14 flex flex-wrap justify-between gap-4 border-t border-white/20 pt-6 text-xs text-amber-100/70"><span>© {{ date('Y') }} Petuloo. Made for good days.</span><a class="hover:text-white" href="#hero-title">Kembali ke atas ↑</a></div></div></footer>
</body>
</html>
