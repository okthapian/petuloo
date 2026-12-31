@extends('menu.layout')

@section('title', 'Menu Kami')

@section('content')
    <section class="relative overflow-hidden bg-amber-300 px-5 py-20 sm:py-24" aria-labelledby="menu-title"><div class="relative z-10 mx-auto max-w-7xl lg:px-5"><span class="inline-flex rounded-full bg-white px-5 py-2 text-xs font-extrabold tracking-wider text-orange-700">✳ GOOD THINGS ON THE MENU</span><h1 id="menu-title" class="font-display mt-6 max-w-4xl text-6xl font-bold leading-none tracking-tighter sm:text-8xl">Pilih yang paling <span class="text-orange-600">kamu.</span></h1><p class="mt-6 max-w-lg text-base leading-relaxed sm:text-lg">Makanan dan minuman enak untuk setiap mood dan setiap momen kecil yang berarti.</p></div><span class="font-display absolute -right-8 -bottom-16 text-[250px] leading-none text-orange-500/30" aria-hidden="true">✳</span></section>
    <section class="mx-auto min-h-[460px] max-w-7xl px-5 py-16 lg:px-10 lg:py-24" aria-label="Daftar menu">
        <div class="mb-8 flex flex-wrap gap-3" aria-label="Kategori menu"><a @class(['rounded-full border-2 border-stone-900 px-5 py-3 text-sm font-bold transition-colors hover:bg-stone-900 hover:text-white', 'bg-stone-900 text-white' => !request('category')]) href="{{ route('menu.index') }}">Semua menu</a>@foreach ($categories as $category)<a @class(['rounded-full border-2 border-stone-900 px-5 py-3 text-sm font-bold transition-colors hover:bg-stone-900 hover:text-white', 'bg-stone-900 text-white' => request('category') === $category->slug]) href="{{ route('menu.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>@endforeach</div>
        @if ($products->isEmpty())
            <div class="rounded-3xl bg-lime-200 p-10 text-center"><p class="font-display text-2xl font-bold">Belum ada menu di kategori ini.</p><a class="mt-4 inline-block font-bold underline underline-offset-4" href="{{ route('menu.index') }}">Lihat semua menu ↗</a></div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <a class="group overflow-hidden rounded-3xl bg-white shadow-sm transition-transform hover:-translate-y-2" href="{{ route('menu.show', ['product' => $product->slug]) }}">
                        <div @class(['relative h-64 overflow-hidden sm:h-72', 'bg-orange-200' => $loop->index % 3 === 0, 'bg-lime-200' => $loop->index % 3 === 1, 'bg-sky-200' => $loop->index % 3 === 2])>
                            @if ($product->image_path)<img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="flex h-full items-center justify-center font-display text-8xl text-orange-600" aria-hidden="true">✳</span>@endif
                            <span class="absolute top-4 left-4 rounded-full bg-white px-4 py-2 text-xs font-extrabold">{{ $product->is_available ? $product->category->name : 'SEDANG HABIS' }}</span>
                        </div>
                        <div class="p-6"><div class="flex items-start justify-between gap-3"><h2 class="font-display text-2xl font-bold tracking-tight">{{ $product->name }}</h2><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xl text-white transition-transform group-hover:rotate-45" aria-hidden="true">↗</span></div><p class="mt-4 font-display text-xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p></div>
                    </a>
                @endforeach
            </div>
            <div class="mt-12">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
