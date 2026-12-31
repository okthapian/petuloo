<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Petuloo. Kopi enak untuk setiap momen, dari biji pilihan hingga seduhan favoritmu di rumah.">
    <title>Petuloo — Kopi enak, hari lebih baik.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-h-[34px] bg-c4-900 px-5 py-[9px] text-center text-[10px] font-bold tracking-[.13em] text-white max-[760px]:text-[9px] max-[760px]:leading-[1.4] max-[390px]:text-[8px]">KOPI PILIHAN UNTUK HARI-HARI YANG LEBIH SERU <span class="mx-3 text-c3-300 max-[760px]:hidden" aria-hidden="true">✳</span> KENALAN DENGAN PETULOO <a class="whitespace-nowrap underline underline-offset-[3px] focus-visible:outline-[3px] focus-visible:outline-offset-4 focus-visible:outline-c3-500 max-[760px]:ml-[6px]" href="#cerita">LIHAT CERITA KAMI <span aria-hidden="true">↗</span></a></div>

    <header class="relative z-10 bg-c5-200">
        <nav class="mx-auto grid min-h-[82px] max-w-[1600px] grid-cols-[1fr_auto_1fr] items-center gap-5 px-[4.5%] max-[1100px]:px-[3%] max-[760px]:h-[70px] max-[760px]:min-h-[70px] max-[760px]:grid-cols-[1fr_auto] max-[760px]:px-5" aria-label="Navigasi utama">
            <div class="flex items-center gap-[clamp(15px,2.2vw,36px)] whitespace-nowrap text-xs font-bold max-[1100px]:gap-[13px] max-[1100px]:text-[11px] max-[760px]:hidden">
                <a class="hover:text-c3-600" href="{{ route('menu.index') }}">Menu Kami</a>
                <a class="hover:text-c3-600" href="#pilihan">Favorit</a>
                <a class="hover:text-c3-600" href="#cerita">Cerita Kami</a>
            </div>
            <a href="/" class="font-display text-5xl leading-none font-bold tracking-[-.105em] max-[1100px]:text-[39px] max-[760px]:col-start-1 max-[760px]:row-start-1 max-[760px]:text-[40px]" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-c3-500">.</span></a>
            <div class="flex items-center justify-end gap-[clamp(15px,2.2vw,36px)] whitespace-nowrap text-xs font-bold max-[1100px]:gap-[13px] max-[1100px]:text-[11px] max-[760px]:hidden">
                <a class="hover:text-c3-600" href="#cara-kami">Cara Kami</a>
                <a class="hover:text-c3-600" href="#newsletter">Kontak</a>
                <a href="{{ route('menu.index') }}" class="border border-c4-950 px-[15px] py-3 transition-colors hover:bg-c4-950 hover:text-white">Jelajahi Menu <span class="ml-3" aria-hidden="true">↗</span></a>
            </div>
            <details class="relative hidden max-[760px]:col-start-2 max-[760px]:row-start-1 max-[760px]:block">
                <summary class="flex h-[42px] w-[42px] cursor-pointer list-none flex-col justify-center gap-[7px] focus-visible:outline-[3px] focus-visible:outline-offset-4 focus-visible:outline-c3-500 [&::-webkit-details-marker]:hidden" aria-label="Buka menu"><span class="block h-[2px] w-[27px] bg-c4-900"></span><span class="block h-[2px] w-[27px] bg-c4-900"></span></summary>
                <div class="absolute top-14 -right-5 flex w-[min(320px,100vw)] flex-col bg-c5-200 p-[22px] shadow-[0_15px_25px] shadow-c0-950/15 [&_a]:border-b [&_a]:border-c5-400 [&_a]:px-[5px] [&_a]:py-[13px] [&_a]:text-[15px] [&_a]:font-bold">
                    <a href="{{ route('menu.index') }}">Menu Kami</a>
                    <a href="#pilihan">Favorit</a>
                    <a href="#cerita">Cerita Kami</a>
                    <a href="#cara-kami">Cara Kami</a>
                    <a href="#newsletter">Kontak</a>
                </div>
            </details>
        </nav>
    </header>

    <main>
        <section class="grid min-h-[min(690px,51vw)] grid-cols-[49%_51%] overflow-hidden bg-c3-400 max-[760px]:grid-cols-1" aria-labelledby="hero-title">
            <div class="flex flex-col items-start pt-[clamp(60px,8vw,128px)] pr-[7%] pb-10 pl-[9.2%] max-[1100px]:pl-[7%] max-[760px]:min-h-[470px] max-[760px]:px-6 max-[760px]:pt-[62px] max-[760px]:pb-7">
                <div class="flex items-center gap-3 text-[11px] font-bold tracking-[.18em]"><span class="inline-block h-px w-7 bg-current"></span> YOUR DAILY COFFEE FIX</div>
                <h1 id="hero-title" class="font-display mt-10 mb-[22px] text-[clamp(64px,7.2vw,125px)] leading-[.93] font-bold tracking-[-.065em] whitespace-nowrap max-[1100px]:text-[clamp(58px,7vw,85px)] max-[760px]:mt-8 max-[760px]:mb-5 max-[760px]:text-[clamp(63px,12vw,94px)] max-[390px]:text-[60px]">Good coffee.<br><em class="not-italic text-c3-50">Good days.</em></h1>
                <p class="max-w-[390px] text-[clamp(15px,1.3vw,18px)] leading-[1.65] max-[760px]:text-[15px]">Kopi spesial untuk rutinitas yang nggak biasa. Diracik dengan hati, dinikmati dengan cara kamu sendiri.</p>
                <a class="mt-[33px] inline-flex items-center justify-between gap-11 bg-c4-950 px-[21px] py-[17px] text-[13px] font-bold text-white transition-[transform,background,color] duration-200 hover:-translate-y-[3px] hover:bg-c4-800" href="{{ route('menu.index') }}">Temukan menumu <span aria-hidden="true">↗</span></a>
                <div class="mt-auto flex items-center gap-[10px] pt-[38px] text-xs font-semibold max-[760px]:pt-[30px]"><span class="text-[25px] text-c3-50" aria-hidden="true">✳</span> A little joy in every cup.</div>
            </div>
            <div class="group relative min-h-[520px] overflow-hidden after:absolute after:inset-0 after:bg-[linear-gradient(90deg,color-mix(in_srgb,var(--color-c4-950)_6%,transparent),transparent_30%)] after:content-[''] max-[760px]:h-[62vw] max-[760px]:min-h-[410px] max-[390px]:min-h-[330px]">
                <img class="h-full w-full object-cover saturate-[.8] transition-transform duration-[800ms] group-hover:scale-[1.035]" src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1400&q=85" alt="Kopi segar disajikan di atas meja" fetchpriority="high">
                <div class="absolute top-[9%] right-[8%] z-1 flex h-[155px] w-[155px] rotate-12 flex-col items-center justify-center rounded-full bg-c2-200 text-center text-[9px] font-bold tracking-[.1em] shadow-[0_8px_18px] shadow-c4-950/15 max-[1100px]:h-[125px] max-[1100px]:w-[125px] max-[760px]:top-[8%] max-[760px]:right-[7%]" aria-label="Kopi untuk setiap hari"><span>BREWED FOR</span><strong class="font-display my-[7px] text-[22px] leading-[1.05] tracking-[-.06em] max-[1100px]:text-lg">the everyday</strong><span>GOOD MOMENTS ✳</span></div>
                <span class="absolute right-[5%] bottom-[5%] z-1 text-[10px] font-bold tracking-[.13em] text-white">01 / THE GOOD STUFF</span>
            </div>
        </section>

        <div class="flex h-[62px] items-center overflow-hidden bg-c4-900 text-c5-100 max-[760px]:h-[47px]" aria-label="Nilai Petuloo"><div class="w-max shrink-0 animate-[ticker-scroll_30s_linear_infinite] whitespace-nowrap font-display text-[15px] font-bold tracking-[.12em] max-[760px]:text-[10px] [&_span]:mx-9 [&_span]:text-c3-400 max-[760px]:[&_span]:mx-6" aria-hidden="true">FRESHLY ROASTED <span>✳</span> MADE TO SLOW DOWN <span>✳</span> GOOD COFFEE, GOOD ENERGY <span>✳</span> FRESHLY ROASTED <span>✳</span> MADE TO SLOW DOWN <span>✳</span> GOOD COFFEE, GOOD ENERGY <span>✳</span></div></div>

        <section id="koleksi" class="mx-auto max-w-[1600px] px-[4.5%] py-[115px] max-[760px]:px-5 max-[760px]:py-[75px]" aria-labelledby="collection-title">
            <div class="mb-11 flex items-end justify-between gap-10 max-[760px]:mb-7 max-[760px]:block">
                <div><span class="text-[11px] font-bold tracking-[.18em]">01 / YOUR COFFEE, YOUR WAY</span><h2 id="collection-title" class="font-display mt-[15px] text-[clamp(42px,5vw,76px)] leading-[1.02] font-bold tracking-[-.065em] max-[760px]:text-[clamp(43px,9vw,65px)]">Pilih yang paling <em class="not-italic text-c3-500">kamu.</em></h2></div>
                <p class="max-w-[285px] pb-[5px] text-[15px] leading-[1.6] max-[760px]:mt-[17px] max-[760px]:max-w-[430px]">Dari pagi yang pelan sampai sore yang panjang, selalu ada kopi yang pas buat setiap cerita.</p>
            </div>
            @if ($categories->isEmpty())
                <p class="bg-c5-300 p-10 text-[17px] leading-[1.6]">Menu pilihan sedang disiapkan. Kembali lagi sebentar, ya.</p>
            @else
                <div class="grid grid-cols-3 gap-5 max-[760px]:grid-cols-1 max-[760px]:gap-[30px]">
                    @foreach ($categories as $category)
                        <a class="group" href="{{ route('menu.index', ['category' => $category->slug]) }}">
                            <div class="h-[clamp(270px,32vw,470px)] overflow-hidden bg-c5-400 max-[760px]:h-[72vw] max-[760px]:max-h-[500px]">@if ($category->products->first()?->image_path)<img class="h-full w-full object-cover saturate-[.8] transition-transform duration-500 group-hover:scale-[1.055]" loading="lazy" src="{{ asset('storage/'.$category->products->first()->image_path) }}" alt="Menu kategori {{ $category->name }}">@else<span class="grid h-full min-h-[200px] place-items-center text-[85px] text-c3-700" aria-hidden="true">✳</span>@endif</div>
                            <div class="flex items-center justify-between px-px py-[21px] max-[760px]:px-0 max-[760px]:pt-[17px] max-[760px]:pb-0"><div><span class="text-[10px] font-bold tracking-[.13em]">MENU / {{ strtoupper($category->name) }}</span><h3 class="font-display mt-[7px] mb-1 text-[clamp(25px,2.4vw,36px)] tracking-[-.065em] max-[760px]:text-[32px]">{{ $category->name }}</h3><p class="text-[13px] text-c0-500">Temukan pilihan yang pas untukmu.</p></div><span class="grid h-[43px] w-[43px] place-items-center rounded-full border border-c4-950 text-[21px] transition-colors duration-200 group-hover:bg-c4-950 group-hover:text-white" aria-hidden="true">↗</span></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="cerita" class="grid min-h-[670px] grid-cols-2 bg-c4-100 max-[1100px]:min-h-[570px] max-[760px]:grid-cols-1" aria-labelledby="story-title">
            <div class="relative min-h-[600px] max-[1100px]:min-h-[570px] max-[760px]:h-[75vw] max-[760px]:min-h-[400px]"><img class="absolute inset-0 h-full w-full object-cover saturate-[.7]" loading="lazy" src="https://images.unsplash.com/photo-1493857671505-72967e2e2760?auto=format&fit=crop&w=1400&q=85" alt="Suasana hangat di kedai kopi"><span class="absolute bottom-[6%] left-[8%] text-[11px] font-bold tracking-[.15em] text-white">THE PETULOO WAY / EST. WITH LOVE</span></div>
            <div class="relative flex flex-col items-start overflow-hidden px-[9%] pt-[clamp(80px,9vw,145px)] pb-20 max-[1100px]:px-[7%] max-[1100px]:pt-20 max-[760px]:min-h-[460px] max-[760px]:px-6 max-[760px]:pt-[70px] max-[760px]:pb-[85px]"><span class="text-[11px] font-bold tracking-[.18em]">02 / A LITTLE ABOUT US</span><h2 id="story-title" class="font-display my-[30px] text-[clamp(42px,5vw,76px)] leading-[1.02] font-bold tracking-[-.065em] max-[760px]:my-6 max-[760px]:text-[clamp(43px,9vw,65px)]">Bukan cuma kopi.<br><em class="not-italic text-c3-600">Ini soal rasa.</em></h2><p class="max-w-[430px] text-base leading-[1.8] max-[760px]:text-[15px]">Kami percaya secangkir kopi yang enak bisa mengubah hari biasa jadi sedikit lebih istimewa. Karena itu, kami memilih biji dengan sepenuh hati dan meraciknya untuk semua momen kecil yang berarti.</p><a href="#cara-kami" class="mt-[35px] border-b border-c4-950 pb-2 text-[13px] font-bold">Kenali cara kami <span class="ml-[50px]" aria-hidden="true">↗</span></a><div class="font-display absolute right-[6%] bottom-[4%] -rotate-12 text-xl leading-none font-bold text-c3-600 max-[760px]:bottom-[5%] max-[760px]:text-base" aria-hidden="true">good things<br>take time. <span class="text-[35px]">✳</span></div></div>
        </section>

        <section id="pilihan" class="mx-auto max-w-[1600px] px-[4.5%] pt-[120px] pb-[130px] max-[760px]:px-5 max-[760px]:py-[75px]" aria-labelledby="favourites-title">
            <div class="mb-11 flex items-end justify-between gap-10 max-[760px]:mb-7 max-[760px]:block"><div><span class="text-[11px] font-bold tracking-[.18em]">03 / THE CROWD PLEASERS</span><h2 id="favourites-title" class="font-display mt-[15px] text-[clamp(42px,5vw,76px)] leading-[1.02] font-bold tracking-[-.065em] max-[760px]:text-[clamp(43px,9vw,65px)]">Selalu jadi <em class="not-italic text-c3-500">favorit.</em></h2></div><p class="max-w-[285px] pb-[5px] text-[15px] leading-[1.6] max-[760px]:mt-[17px] max-[760px]:max-w-[430px]">Kenalan sama rasa-rasa yang bikin kami jatuh cinta sama kopi, lagi dan lagi.</p></div>
            @if ($featured->isEmpty())
                <p class="bg-c5-300 p-10 text-[17px] leading-[1.6]">Produk favorit akan hadir di sini. <a class="underline" href="{{ route('menu.index') }}">Lihat semua menu ↗</a></p>
            @else
                <div class="grid grid-cols-3 gap-5 max-[760px]:grid-cols-1 max-[760px]:gap-[42px]">
                    @foreach ($featured as $product)
                        <a class="group" href="{{ route('menu.show', ['product' => $product->slug]) }}"><div @class(['relative h-[clamp(300px,35vw,480px)] overflow-hidden max-[760px]:h-[85vw] max-[760px]:max-h-[540px]', 'bg-c3-300' => $loop->index % 3 === 0, 'bg-c5-500' => $loop->index % 3 === 1, 'bg-c4-100' => $loop->index % 3 === 2])><span class="absolute top-[18px] left-[18px] z-1 bg-c5-100 px-3 py-[9px] text-[10px] font-bold tracking-[.12em]">{{ $product->is_available ? 'FAVORIT' : 'SEDANG HABIS' }}</span>@if ($product->image_path)<img class="h-full w-full object-cover saturate-[.75] transition-transform duration-500 group-hover:scale-105" loading="lazy" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="grid h-full min-h-[200px] place-items-center text-[85px] text-c3-700" aria-hidden="true">✳</span>@endif</div><div class="flex items-end justify-between pt-[22px]"><div><span class="text-[10px] font-bold tracking-[.13em]">{{ strtoupper($product->category->name) }}</span><h3 class="font-display mt-[7px] text-[clamp(24px,2.25vw,34px)] tracking-[-.065em] max-[760px]:text-[30px]">{{ $product->name }}</h3></div><span class="text-2xl" aria-hidden="true">↗</span></div><p class="mt-2 text-[13px] text-c0-500">Rp {{ number_format($product->price, 0, ',', '.') }} · {{ \Illuminate\Support\Str::limit($product->description, 75) }}</p></a>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="cara-kami" class="relative overflow-hidden bg-c3-400 px-5 pt-[110px] text-center max-[760px]:pt-[75px]" aria-labelledby="promise-title"><div class="mb-5 text-[84px] leading-none text-c3-100" aria-hidden="true">✳</div><span class="text-[11px] font-bold tracking-[.18em]">04 / MADE WITH INTENTION</span><h2 id="promise-title" class="font-display mx-auto mt-5 mb-[25px] text-[clamp(48px,6vw,92px)] leading-[1.02] font-bold tracking-[-.065em]">Kopi yang baik<br>dimulai dari <em class="not-italic text-c5-50">hal baik.</em></h2><p class="mx-auto max-w-[555px] text-base leading-[1.75]">Dari biji yang dipilih dengan saksama hingga secangkir kopi di tanganmu, kami percaya setiap langkah punya arti. Lebih perhatian pada rasa, pada proses, dan pada hari-hari kecilmu.</p><a href="#newsletter" class="mx-auto mt-[30px] mb-[100px] inline-flex items-center justify-between gap-11 border border-c4-950 px-[21px] py-[17px] text-[13px] font-bold transition-[transform,background,color] duration-200 hover:-translate-y-[3px] hover:bg-c4-950 hover:text-white">Ngobrol dengan kami <span aria-hidden="true">↗</span></a><div class="mx-auto flex max-w-[1600px] justify-between border-t border-c4-950 px-[4%] py-[19px] text-[11px] font-bold tracking-[.16em] max-[390px]:text-[7px]"><span>GOOD BEANS.</span><span>GOOD PEOPLE.</span><span>GOOD DAYS.</span></div></section>

        <section id="newsletter" class="flex items-center justify-between gap-[35px] bg-c5-300 px-[8%] py-[100px] max-[760px]:flex-col max-[760px]:items-start max-[760px]:px-6 max-[760px]:py-[75px]" aria-labelledby="contact-title"><div><span class="text-[11px] font-bold tracking-[.18em]">STAY IN THE LOOP</span><h2 id="contact-title" class="font-display my-3 text-[clamp(42px,5vw,76px)] leading-[1.02] font-bold tracking-[-.065em] max-[760px]:text-[clamp(43px,9vw,65px)]">Let's keep in <em class="not-italic text-c3-500">touch.</em></h2><p class="text-[15px] leading-[1.6]">Ada pertanyaan atau cuma mau ngobrol soal kopi? Kami senang mendengar ceritamu.</p></div><a class="inline-flex items-center justify-between gap-11 bg-c4-950 px-[21px] py-[17px] text-[13px] font-bold whitespace-nowrap text-white transition-[transform,background,color] duration-200 hover:-translate-y-[3px] hover:bg-c4-800" href="mailto:hello@petuloo.com">Say hello <span aria-hidden="true">↗</span></a></section>
    </main>

    <footer class="bg-c4-900 px-[5%] pt-[65px] pb-[26px] text-c5-100"><div class="mx-auto flex max-w-[1450px] items-center justify-between gap-[35px] max-[760px]:flex-col max-[760px]:items-start"><a href="/" class="font-display text-[clamp(65px,10vw,140px)] leading-none font-bold tracking-[-.1em]" aria-label="Petuloo, kembali ke beranda">petuloo<span class="text-c3-500">.</span></a><div class="flex gap-8 text-[13px] font-semibold max-[760px]:flex-wrap"><a class="hover:text-c3-600" href="{{ route('menu.index') }}">Menu Kami</a><a class="hover:text-c3-600" href="#cerita">Cerita Kami</a><a class="hover:text-c3-600" href="#cara-kami">Cara Kami</a><a class="hover:text-c3-600" href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="mx-auto mt-[70px] flex max-w-[1450px] items-center justify-between gap-[35px] border-t border-c4-600 pt-[21px] text-[11px] tracking-[.06em] max-[760px]:flex-wrap"><span>© {{ date('Y') }} Petuloo. Made for good days.</span><span>GOOD COFFEE, NO BAD DAYS ✳</span><a class="underline underline-offset-4 hover:text-c3-600" href="#hero-title">Kembali ke atas ↑</a></div></footer>
</body>
</html>
