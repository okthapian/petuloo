@extends('admin.layout')

@section('title', 'Produk')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">KELOLA MENU</p><h1>Daftar produk<span>.</span></h1><p class="muted">Semua menu makanan dan minuman di satu tempat.</p></div>
        <a class="primary-button" href="{{ route('products.create') }}">+ Tambah produk</a>
    </div>
    <form class="filter-bar" method="GET" action="{{ route('products.index') }}">
        <label class="sr-only" for="search">Cari produk</label>
        <input id="search" name="q" placeholder="Cari nama menu..." value="{{ request('q') }}">
        <label class="sr-only" for="category">Kategori</label>
        <select id="category" name="category"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select>
        <label class="sr-only" for="status">Status</label>
        <select id="status" name="status"><option value="">Semua status</option><option value="active" @selected(request('status') === 'active')>Tayang</option><option value="draft" @selected(request('status') === 'draft')>Draf</option></select>
        <button class="secondary-button" type="submit">Terapkan</button>
        <a href="{{ route('products.index') }}">Reset</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><div class="product-cell">@if ($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="">@else<span class="image-placeholder">✳</span>@endif<div><strong>{{ $product->name }}</strong><small>/menu/{{ $product->slug }}</small></div></div></td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $product->is_active ? 'badge-active' : '' }}">{{ $product->is_active ? 'Tayang' : 'Draf' }}</span>@unless ($product->is_available)<small class="sold-out">Habis</small>@endunless</td>
                    <td>{{ $product->sort_order }}</td>
                    <td><div class="row-actions"><a href="{{ route('products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini secara permanen?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-state">Belum ada produk yang cocok. <a href="{{ route('products.create') }}">Tambah produk pertama →</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links() }}</div>
@endsection
