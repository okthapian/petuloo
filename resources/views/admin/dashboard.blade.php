@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="overview-heading">
        <div><span class="overview-eyebrow">Ringkasan workspace · {{ date('d M Y') }}</span><h1>Dashboard</h1><p>Selamat datang kembali, {{ auth()->user()->name }}. Berikut ringkasan menu Petuloo hari ini.</p></div>
        <a class="overview-button" href="{{ route('products.create') }}"><span aria-hidden="true">＋</span> Tambah produk</a>
    </div>
    <div class="overview-stats">
        <a class="overview-stat" href="{{ route('products.index') }}"><span class="overview-stat-label">Total produk <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg></span><strong>{{ number_format($productCount, 0, ',', '.') }}</strong><small>Semua menu terdaftar</small></a>
        <a class="overview-stat" href="{{ route('products.index', ['status' => 'active']) }}"><span class="overview-stat-label">Sedang tayang <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span><strong>{{ number_format($activeCount, 0, ',', '.') }}</strong><small>Terlihat di website</small></a>
        <a class="overview-stat" href="{{ route('products.index', ['status' => 'draft']) }}"><span class="overview-stat-label">Produk draf <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h5"/></svg></span><strong>{{ number_format($draftCount, 0, ',', '.') }}</strong><small>Belum ditampilkan</small></a>
        <a class="overview-stat" href="{{ route('categories.index') }}"><span class="overview-stat-label">Kategori <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg></span><strong>{{ number_format($categoryCount, 0, ',', '.') }}</strong><small>Kelompok menu</small></a>
    </div>
    <div class="overview-grid">
        <section class="overview-panel"><div class="overview-panel-heading"><div><h2>Produk terbaru</h2><p>Menu yang baru ditambahkan ke katalog</p></div><a href="{{ route('products.index') }}">Lihat semua ↗</a></div><div class="overview-table-wrap"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse ($recentProducts as $product)
                <tr><td><div class="overview-product">@if ($product->image_path)<img src="{{ asset('storage/'.$product->image_path) }}" alt="">@else<span class="overview-product-placeholder" aria-hidden="true">✳</span>@endif<div><strong>{{ $product->name }}</strong><small>Rp {{ number_format($product->price, 0, ',', '.') }}</small></div></div></td><td>{{ $product->category->name }}</td><td><span class="overview-badge {{ $product->is_active ? 'active' : 'draft' }}">{{ $product->is_active ? 'Tayang' : 'Draf' }}</span></td><td><a href="{{ route('products.edit', $product) }}" aria-label="Edit {{ $product->name }}">Edit ↗</a></td></tr>
            @empty
                <tr><td colspan="4" class="overview-empty">Belum ada produk. <a href="{{ route('products.create') }}">Tambah produk pertama</a></td></tr>
            @endforelse
        </tbody></table></div></section>
        <section class="overview-panel"><div class="overview-panel-heading"><div><h2>Akses cepat</h2><p>Kelola aktivitas harian</p></div></div><div class="overview-quicklinks"><a href="{{ route('orders.create') }}">Buat pembelian baru <span aria-hidden="true">↗</span></a><a href="{{ route('orders.index') }}">Riwayat pembelian <span aria-hidden="true">↗</span></a><a href="{{ route('products.create') }}">Tambah produk <span aria-hidden="true">↗</span></a><a href="{{ route('categories.index') }}">Kelola kategori <span aria-hidden="true">↗</span></a><a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website <span aria-hidden="true">↗</span></a></div></section>
    </div>
@endsection
