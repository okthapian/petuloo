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
    <div class="min-h-[34px] bg-[#212820] px-5 py-[9px] text-center text-[10px] font-bold tracking-[.13em] text-white max-[760px]:text-[9px] max-[760px]:leading-[1.4] max-[390px]:text-[8px]">GOOD FOOD. GOOD COFFEE. GOOD DAYS. ✳</div>
    <header class="relative z-10 bg-[#f7f4ed]"><nav class="mx-auto grid min-h-[82px] max-w-[1600px] grid-cols-[1fr_auto_1fr] items-center gap-5 px-[4.5%] max-[1100px]:px-[3%] max-[760px]:h-[70px] max-[760px]:min-h-[70px] max-[760px]:grid-cols-[1fr_auto] max-[760px]:px-5" aria-label="Navigasi utama"><a href="{{ route('home') }}" class="font-display col-start-2 text-5xl leading-none font-bold tracking-[-.105em] max-[1100px]:text-[39px] max-[760px]:col-start-1 max-[760px]:text-[40px]">petuloo<span class="text-[#e86676]">.</span></a><div class="col-start-3 flex justify-self-end gap-[25px] text-[13px] font-bold max-[760px]:col-start-2 max-[760px]:gap-3 max-[760px]:text-[11px]"><a class="hover:text-[#d95468]" href="{{ route('home') }}">Beranda</a><a class="hover:text-[#d95468]" href="{{ route('menu.index') }}">Semua Menu ↗</a></div></nav></header>
    <main>@yield('content')</main>
    <footer class="bg-[#20271e] px-[5%] pt-[65px] pb-[26px] text-[#f8f5ef]"><div class="mx-auto flex max-w-[1450px] items-center justify-between gap-[35px] max-[760px]:flex-col max-[760px]:items-start"><a href="{{ route('home') }}" class="font-display text-[clamp(65px,10vw,140px)] leading-none font-bold tracking-[-.1em]">petuloo<span class="text-[#e86676]">.</span></a><div class="flex gap-8 text-[13px] font-semibold"><a class="hover:text-[#d95468]" href="{{ route('menu.index') }}">Menu Kami</a><a class="hover:text-[#d95468]" href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="mx-auto mt-[70px] flex max-w-[1450px] items-center justify-between gap-[35px] border-t border-[#6d766b] pt-[21px] text-[11px] tracking-[.06em]"><span>© {{ date('Y') }} Petuloo. Made for good days.</span></div></footer>
</body>
</html>
