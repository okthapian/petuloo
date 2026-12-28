<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5eee8">
    <meta name="description" content="Petuloo. Kopi enak untuk setiap momen, dari biji pilihan hingga seduhan favoritmu di rumah.">
    <title>Petuloo — Kopi enak, hari lebih baik.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="announcement">KOPI PILIHAN UNTUK HARI-HARI YANG LEBIH SERU <span aria-hidden="true">✳</span> KENALAN DENGAN PETULOO <a href="#cerita">LIHAT CERITA KAMI <span aria-hidden="true">↗</span></a></div>

    <header class="site-header">
        <nav class="nav-shell" aria-label="Navigasi utama">
            <div class="nav-links nav-left">
                <a href="{{ route('menu.index') }}">Menu Kami</a>
                <a href="#pilihan">Favorit</a>
                <a href="#cerita">Cerita Kami</a>
            </div>
            <a href="/" class="brand" aria-label="Petuloo, kembali ke beranda">petuloo<span class="brand-dot">.</span></a>
            <div class="nav-links nav-right">
                <a href="#cara-kami">Cara Kami</a>
                <a href="#newsletter">Kontak</a>
                <a href="{{ route('menu.index') }}" class="nav-shop">Jelajahi Menu <span aria-hidden="true">↗</span></a>
            </div>
            <details class="mobile-menu">
                <summary aria-label="Buka menu"><span></span><span></span></summary>
                <div class="mobile-menu-panel">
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
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-line"></span> YOUR DAILY COFFEE FIX</div>
                <h1 id="hero-title">Good coffee.<br><em>Good days.</em></h1>
                <p>Kopi spesial untuk rutinitas yang nggak biasa. Diracik dengan hati, dinikmati dengan cara kamu sendiri.</p>
                <a class="button button-dark" href="{{ route('menu.index') }}">Temukan menumu <span aria-hidden="true">↗</span></a>
                <div class="hero-note"><span class="asterisk" aria-hidden="true">✳</span> A little joy in every cup.</div>
            </div>
            <div class="hero-visual">
                <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1400&q=85" alt="Kopi segar disajikan di atas meja" fetchpriority="high">
                <div class="hero-sticker" aria-label="Kopi untuk setiap hari"><span>BREWED FOR</span><strong>the everyday</strong><span>GOOD MOMENTS ✳</span></div>
                <span class="image-caption">01 / THE GOOD STUFF</span>
            </div>
        </section>

        <div class="ticker" aria-label="Nilai Petuloo"><div class="ticker-track" aria-hidden="true">FRESHLY ROASTED <span>✳</span> MADE TO SLOW DOWN <span>✳</span> GOOD COFFEE, GOOD ENERGY <span>✳</span> FRESHLY ROASTED <span>✳</span> MADE TO SLOW DOWN <span>✳</span> GOOD COFFEE, GOOD ENERGY <span>✳</span></div></div>

        <section id="koleksi" class="section collection" aria-labelledby="collection-title">
            <div class="section-heading">
                <div><span class="section-kicker">01 / YOUR COFFEE, YOUR WAY</span><h2 id="collection-title">Pilih yang paling <em>kamu.</em></h2></div>
                <p>Dari pagi yang pelan sampai sore yang panjang, selalu ada kopi yang pas buat setiap cerita.</p>
            </div>
            @if ($categories->isEmpty())
                <p class="menu-empty">Menu pilihan sedang disiapkan. Kembali lagi sebentar, ya.</p>
            @else
                <div class="collection-grid">
                    @foreach ($categories as $category)
                        <a class="category-card" href="{{ route('menu.index', ['category' => $category->slug]) }}">
                            <div class="category-image">@if ($category->products->first()?->image_path)<img loading="lazy" src="{{ asset('storage/'.$category->products->first()->image_path) }}" alt="Menu kategori {{ $category->name }}">@else<span class="menu-image-empty" aria-hidden="true">✳</span>@endif</div>
                            <div class="category-info"><div><span>MENU / {{ strtoupper($category->name) }}</span><h3>{{ $category->name }}</h3><p>Temukan pilihan yang pas untukmu.</p></div><span class="circle-arrow" aria-hidden="true">↗</span></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="cerita" class="story" aria-labelledby="story-title">
            <div class="story-photo"><img loading="lazy" src="https://images.unsplash.com/photo-1493857671505-72967e2e2760?auto=format&fit=crop&w=1400&q=85" alt="Suasana hangat di kedai kopi"><span class="story-photo-label">THE PETULOO WAY / EST. WITH LOVE</span></div>
            <div class="story-copy"><span class="section-kicker">02 / A LITTLE ABOUT US</span><h2 id="story-title">Bukan cuma kopi.<br><em>Ini soal rasa.</em></h2><p>Kami percaya secangkir kopi yang enak bisa mengubah hari biasa jadi sedikit lebih istimewa. Karena itu, kami memilih biji dengan sepenuh hati dan meraciknya untuk semua momen kecil yang berarti.</p><a href="#cara-kami" class="text-link">Kenali cara kami <span aria-hidden="true">↗</span></a><div class="story-doodle" aria-hidden="true">good things<br>take time. <span>✳</span></div></div>
        </section>

        <section id="pilihan" class="section favourites" aria-labelledby="favourites-title">
            <div class="section-heading"><div><span class="section-kicker">03 / THE CROWD PLEASERS</span><h2 id="favourites-title">Selalu jadi <em>favorit.</em></h2></div><p>Kenalan sama rasa-rasa yang bikin kami jatuh cinta sama kopi, lagi dan lagi.</p></div>
            @if ($featured->isEmpty())
                <p class="menu-empty">Produk favorit akan hadir di sini. <a href="{{ route('menu.index') }}">Lihat semua menu ↗</a></p>
            @else
                <div class="favourites-grid">
                    @foreach ($featured as $product)
                        <a class="favourite-card" href="{{ route('menu.show', ['product' => $product->slug]) }}"><div class="favourite-image favourite-image-{{ ['rose', 'sand', 'lime'][$loop->index % 3] }}"><span class="product-tag">{{ $product->is_available ? 'FAVORIT' : 'SEDANG HABIS' }}</span>@if ($product->image_path)<img loading="lazy" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="menu-image-empty" aria-hidden="true">✳</span>@endif</div><div class="favourite-meta"><div><span>{{ strtoupper($product->category->name) }}</span><h3>{{ $product->name }}</h3></div><span aria-hidden="true">↗</span></div><p>Rp {{ number_format($product->price, 0, ',', '.') }} · {{ \Illuminate\Support\Str::limit($product->description, 75) }}</p></a>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="cara-kami" class="promise" aria-labelledby="promise-title"><div class="promise-decoration" aria-hidden="true">✳</div><span class="section-kicker">04 / MADE WITH INTENTION</span><h2 id="promise-title">Kopi yang baik<br>dimulai dari <em>hal baik.</em></h2><p>Dari biji yang dipilih dengan saksama hingga secangkir kopi di tanganmu, kami percaya setiap langkah punya arti. Lebih perhatian pada rasa, pada proses, dan pada hari-hari kecilmu.</p><a href="#newsletter" class="button button-outline">Ngobrol dengan kami <span aria-hidden="true">↗</span></a><div class="promise-bottom"><span>GOOD BEANS.</span><span>GOOD PEOPLE.</span><span>GOOD DAYS.</span></div></section>

        <section id="newsletter" class="contact" aria-labelledby="contact-title"><div><span class="section-kicker">STAY IN THE LOOP</span><h2 id="contact-title">Let's keep in <em>touch.</em></h2><p>Ada pertanyaan atau cuma mau ngobrol soal kopi? Kami senang mendengar ceritamu.</p></div><a class="button button-dark" href="mailto:hello@petuloo.com">Say hello <span aria-hidden="true">↗</span></a></section>
    </main>

    <footer class="footer"><div class="footer-top"><a href="/" class="footer-brand" aria-label="Petuloo, kembali ke beranda">petuloo<span>.</span></a><div class="footer-links"><a href="{{ route('menu.index') }}">Menu Kami</a><a href="#cerita">Cerita Kami</a><a href="#cara-kami">Cara Kami</a><a href="mailto:hello@petuloo.com">Kontak</a></div></div><div class="footer-bottom"><span>© {{ date('Y') }} Petuloo. Made for good days.</span><span>GOOD COFFEE, NO BAD DAYS ✳</span><a href="#hero-title">Kembali ke atas ↑</a></div></footer>
</body>
</html>
