@extends('menu.layout')

@section('title', 'Menu Kami')

@section('content')
    <section class="bg-c3-400 px-[max(5%,calc((100vw_-_1450px)/2))] pt-[95px] pb-[90px] max-[760px]:px-6 max-[760px]:py-[65px]"><span class="text-[11px] font-bold tracking-[.18em]">GOOD THINGS ON THE MENU</span><h1 class="font-display my-[25px] max-w-[900px] text-[clamp(52px,8vw,110px)] leading-none font-bold tracking-[-.075em]">Pilih yang paling <em class="not-italic text-c3-50">kamu.</em></h1><p class="max-w-[470px] text-[17px] leading-[1.6]">Temukan makanan dan minuman untuk setiap momen kecil yang berarti.</p></section>
    <section class="mx-auto min-h-[460px] max-w-[1600px] px-[4.5%] py-[115px] max-[760px]:px-5 max-[760px]:py-[75px]" aria-label="Daftar menu">
        <nav class="mb-[42px] flex flex-wrap gap-[10px]" aria-label="Kategori menu"><a @class(['border border-c4-950 px-[18px] py-[11px] text-xs font-bold hover:bg-c4-950 hover:text-white', 'bg-c4-950 text-white' => !request('category')]) href="{{ route('menu.index') }}">Semua menu</a>@foreach ($categories as $category)<a @class(['border border-c4-950 px-[18px] py-[11px] text-xs font-bold hover:bg-c4-950 hover:text-white', 'bg-c4-950 text-white' => request('category') === $category->slug]) href="{{ route('menu.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>@endforeach</nav>
        @if ($products->isEmpty())
            <p class="bg-c5-300 p-10 text-[17px] leading-[1.6]">Belum ada menu di kategori ini. <a class="underline" href="{{ route('menu.index') }}">Lihat semua menu ↗</a></p>
        @else
            <div class="grid grid-cols-3 gap-5 max-[760px]:grid-cols-1 max-[760px]:gap-[42px]">@foreach ($products as $product)<a class="group" href="{{ route('menu.show', ['product' => $product->slug]) }}"><div @class(['relative h-[clamp(300px,35vw,480px)] overflow-hidden max-[760px]:h-[85vw] max-[760px]:max-h-[540px]', 'bg-c3-300' => $loop->index % 3 === 0, 'bg-c5-500' => $loop->index % 3 === 1, 'bg-c4-100' => $loop->index % 3 === 2])><span class="absolute top-[18px] left-[18px] z-1 bg-c5-100 px-3 py-[9px] text-[10px] font-bold tracking-[.12em]">{{ $product->is_available ? $product->category->name : 'SEDANG HABIS' }}</span>@if ($product->image_path)<img class="h-full w-full object-cover saturate-[.75] transition-transform duration-500 group-hover:scale-105" loading="lazy" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="grid h-full min-h-[200px] place-items-center text-[85px] text-c3-700" aria-hidden="true">✳</span>@endif</div><div class="flex items-end justify-between pt-[22px]"><div><span class="text-[10px] font-bold tracking-[.13em]">{{ strtoupper($product->category->name) }}</span><h3 class="font-display mt-[7px] text-[clamp(24px,2.25vw,34px)] tracking-[-.065em] max-[760px]:text-[30px]">{{ $product->name }}</h3></div><span class="text-2xl" aria-hidden="true">↗</span></div><p class="mt-2 text-[13px] text-c0-500">Rp {{ number_format($product->price, 0, ',', '.') }}</p></a>@endforeach</div>
            <div class="mt-10 text-[13px]">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
