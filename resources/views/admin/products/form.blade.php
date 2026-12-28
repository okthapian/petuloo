@extends('admin.layout')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="page-heading"><div><a class="back-link" href="{{ route('products.index') }}">← Kembali ke produk</a><p class="eyebrow">KELOLA MENU</p><h1>{{ $product->exists ? 'Edit produk' : 'Produk baru' }}<span>.</span></h1><p class="muted">{{ $product->exists ? 'URL menu tetap sama meskipun namanya diubah.' : 'Isi informasi menu sebelum ditampilkan di situs.' }}</p></div></div>
    @if ($errors->any()) <div class="error-summary" role="alert">Periksa kembali kolom yang ditandai di bawah.</div> @endif
    <form class="editor-grid" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <section class="editor-card">
            <h2>Informasi produk</h2>
            <label for="name">Nama menu <span>*</span></label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="255" required>
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
            <label for="category_id">Kategori <span>*</span></label>
            <select id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            @if ($categories->isEmpty()) <p class="muted">Belum ada kategori. <a class="inline-link" href="{{ route('categories.index') }}">Tambah kategori dahulu →</a></p> @endif
            <label for="description">Deskripsi <span>*</span></label>
            <textarea id="description" name="description" rows="6" maxlength="5000" required>{{ old('description', $product->description) }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
            <div class="form-columns"><div><label for="price">Harga (Rp) <span>*</span></label><input id="price" type="number" name="price" min="0" step="1" value="{{ old('price', $product->price) }}" required>@error('price') <p class="field-error">{{ $message }}</p> @enderror</div><div><label for="sort_order">Urutan tampil <span>*</span></label><input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" required>@error('sort_order') <p class="field-error">{{ $message }}</p> @enderror</div></div>
        </section>
        <aside class="editor-side">
            <section class="editor-card"><h2>Foto menu</h2>@if ($product->image_path)<img class="current-image" src="{{ asset('storage/'.$product->image_path) }}" alt="Foto {{ $product->name }}">@endif<label for="image">{{ $product->image_path ? 'Ganti foto' : 'Unggah foto' }}</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"><p class="muted">JPG, PNG, WebP atau GIF, maksimal 4 MB.</p>@error('image') <p class="field-error">{{ $message }}</p> @enderror</section>
            <section class="editor-card"><h2>Penayangan</h2><label class="check-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))><span>Tampilkan di situs<small>Produk draf tidak dapat dibuka publik.</small></span></label><label class="check-row"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->exists ? $product->is_available : true))><span>Sedang tersedia<small>Jika tidak, tampilkan label “Habis”.</small></span></label><label class="check-row"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))><span>Jadikan favorit<small>Tampilkan di bagian favorit beranda.</small></span></label></section>
            <button class="primary-button full-button" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Tambah produk' }} <span>↗</span></button>
        </aside>
    </form>
@endsection
