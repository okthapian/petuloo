@extends('menu.layout')

@section('title', $product->name)

@section('content')
    <div class="product-detail"><div class="detail-image">@if ($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">@else<span class="menu-image-empty" aria-hidden="true">✳</span>@endif</div><div class="detail-copy"><a class="detail-back" href="{{ route('menu.index', ['category' => $product->category->slug]) }}">← Kembali ke menu</a><span class="section-kicker">{{ strtoupper($product->category->name) }} / PETULOO MENU</span><h1>{{ $product->name }}<em>.</em></h1><p class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p><p class="detail-description">{{ $product->description }}</p><div class="detail-availability">{{ $product->is_available ? '✳ Sedang tersedia' : '✳ Sedang habis' }}</div><a class="button button-dark" href="{{ route('menu.index') }}">Jelajahi menu lain <span aria-hidden="true">↗</span></a></div></div>
@endsection
