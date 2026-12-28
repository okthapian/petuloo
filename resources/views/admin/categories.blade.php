@extends('admin.layout')

@section('title', 'Kategori')

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KELOLA MENU</p><h1>Kategori<span>.</span></h1><p class="muted">Kelompokkan menu agar mudah ditemukan.</p></div></div>
    <div class="category-grid">
        <form class="editor-card" method="POST" action="{{ route('categories.store') }}">
            @csrf
            <h2>Tambah kategori</h2>
            <label for="name">Nama kategori</label><input id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Kopi" required maxlength="255">@error('name') <p class="field-error">{{ $message }}</p> @enderror
            <label for="sort_order">Urutan tampil</label><input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', 0) }}" required>@error('sort_order') <p class="field-error">{{ $message }}</p> @enderror
            <button class="primary-button" type="submit">Tambah kategori ↗</button>
        </form>
        <div class="table-wrap"><table><thead><tr><th>Kategori</th><th>Produk</th><th>Urutan</th></tr></thead><tbody>@forelse ($categories as $category)<tr><td><strong>{{ $category->name }}</strong><br><small>{{ $category->slug }}</small></td><td>{{ $category->products_count }}</td><td>{{ $category->sort_order }}</td></tr>@empty<tr><td colspan="3" class="empty-state">Belum ada kategori. Tambahkan kategori pertama.</td></tr>@endforelse</tbody></table></div>
    </div>
@endsection
