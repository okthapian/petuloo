@extends('menu.layout')

@section('title', 'Menu Kami')

@section('content')
    <section class="menu-hero"><span class="section-kicker">GOOD THINGS ON THE MENU</span><h1>Pilih yang paling <em>kamu.</em></h1><p>Temukan makanan dan minuman untuk setiap momen kecil yang berarti.</p></section>
    <section class="section menu-list" aria-label="Daftar menu">
        <nav class="menu-filters" aria-label="Kategori menu"><a class="{{ request('category') ? '' : 'selected' }}" href="{{ route('menu.index') }}">Semua menu</a>@foreach ($categories as $category)<a class="{{ request('category') === $category->slug ? 'selected' : '' }}" href="{{ route('menu.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>@endforeach</nav>
        @if ($products->isEmpty())
            <p class="menu-empty">Belum ada menu di kategori ini. <a href="{{ route('menu.index') }}">Lihat semua menu ↗</a></p>
        @else
            <div class="favourites-grid">@foreach ($products as $product)<a class="favourite-card" href="{{ route('menu.show', ['product' => $product->slug]) }}"><div class="favourite-image favourite-image-{{ ['rose', 'sand', 'lime'][$loop->index % 3] }}"><span class="product-tag">{{ $product->is_available ? $product->category->name : 'SEDANG HABIS' }}</span>@if ($product->image_path)<img loading="lazy" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="menu-image-empty" aria-hidden="true">✳</span>@endif</div><div class="favourite-meta"><div><span>{{ strtoupper($product->category->name) }}</span><h3>{{ $product->name }}</h3></div><span aria-hidden="true">↗</span></div><p>Rp {{ number_format($product->price, 0, ',', '.') }}</p></a>@endforeach</div>
            <div class="menu-pagination">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
