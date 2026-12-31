@extends('menu.layout')

@section('title', $product->name)

@section('content')
    <div class="mx-auto grid max-w-7xl gap-8 px-5 py-10 lg:grid-cols-2 lg:gap-16 lg:px-10 lg:py-20">
        <div class="aspect-square overflow-hidden rounded-3xl bg-orange-200 sm:aspect-auto sm:min-h-[550px]">@if ($product->image_path)<img class="h-full w-full object-cover" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="flex h-full min-h-80 items-center justify-center font-display text-9xl text-orange-600" aria-hidden="true">✳</span>@endif</div>
        <div class="flex flex-col items-start justify-center py-5"><a class="mb-10 text-sm font-bold underline underline-offset-4 lg:mb-16" href="{{ route('menu.index', ['category' => $product->category->slug]) }}">← Kembali ke menu</a><span class="rounded-full bg-lime-200 px-5 py-2 text-xs font-extrabold tracking-wider">{{ strtoupper($product->category->name) }} / PETULOO MENU</span><h1 class="font-display mt-6 text-5xl font-bold leading-tight tracking-tighter sm:text-7xl">{{ $product->name }}<span class="text-orange-600">.</span></h1><p class="font-display mt-5 text-3xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p><p class="my-8 max-w-lg whitespace-pre-line text-base leading-relaxed text-stone-700">{{ $product->description }}</p><div class="mb-9 rounded-full bg-amber-200 px-5 py-2 text-sm font-bold">{{ $product->is_available ? '✳ Sedang tersedia' : '✳ Sedang habis' }}</div><a class="inline-flex items-center gap-8 rounded-full bg-stone-900 px-7 py-4 text-sm font-bold text-white transition-colors hover:bg-orange-600" href="{{ route('menu.index') }}">Jelajahi menu lain <span aria-hidden="true">↗</span></a></div>
    </div>
@endsection
