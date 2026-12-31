@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    @if (auth()->user()->role === 'karyawan')
        <div class="mb-8"><p class="text-[11px] font-semibold text-c0-500">Workspace kasir</p><h1 class="mt-2 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Selamat datang, {{ auth()->user()->name }}<span class="text-c3-500">.</span></h1><p class="mt-2 text-xs text-c0-500">Catat pembelian dan lengkapi data pelanggan setiap transaksi.</p></div>
        <div class="grid gap-4 sm:grid-cols-2"><a href="{{ route('orders.create') }}" class="rounded-xl border border-c0-200 bg-white p-6 text-lg font-bold hover:border-c4-500">+ Buat pembelian baru</a><a href="{{ route('customers.index') }}" class="rounded-xl border border-c0-200 bg-white p-6 text-lg font-bold hover:border-c4-500">Lihat pelanggan ↗</a></div>
    @else
    @php
        $stat = 'flex min-h-[146px] flex-col rounded-xl border border-c0-200 bg-white p-[18px] shadow-sm transition-[border-color,box-shadow] hover:border-c0-400 hover:shadow-md max-[560px]:min-h-[130px] max-[560px]:p-3.5';
        $statLabel = 'flex items-center justify-between gap-2 text-xs font-semibold text-c0-600 [&_svg]:size-[17px] [&_svg]:text-c0-500';
        $statValue = 'mt-[19px] text-[29px] leading-none font-bold tracking-[-.055em] text-c0-900 max-[560px]:text-[25px]';
        $statDetail = 'mt-2 text-[11px] text-c0-500';
        $panel = 'overflow-hidden rounded-xl border border-c0-200 bg-white shadow-sm';
        $panelHeader = 'flex items-center justify-between gap-3 border-b border-c0-200 px-5 py-[19px]';
    @endphp
    <div class="mb-6 flex items-end justify-between gap-5 max-[560px]:flex-col max-[560px]:items-start">
        <div><span class="text-[11px] font-semibold text-c0-500">Ringkasan workspace · {{ date('d M Y') }}</span><h1 class="mt-1 mb-2 text-[clamp(27px,3vw,34px)] leading-tight font-bold tracking-[-.045em] text-c0-900">Dashboard</h1><p class="text-xs text-c0-500">Selamat datang kembali, {{ auth()->user()->name }}. Berikut ringkasan menu Petuloo hari ini.</p></div>
        <a class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-c0-900 bg-c0-900 px-4 py-2 text-xs font-semibold whitespace-nowrap text-white hover:bg-c0-700" href="{{ route('products.create') }}"><span aria-hidden="true">＋</span> Tambah produk</a>
    </div>
    <div class="mb-5 grid grid-cols-4 gap-3.5 max-[1100px]:grid-cols-2 max-[560px]:gap-2.5">
        <a class="{{ $stat }}" href="{{ route('products.index') }}"><span class="{{ $statLabel }}">Total produk <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg></span><strong class="{{ $statValue }}">{{ number_format($productCount, 0, ',', '.') }}</strong><small class="{{ $statDetail }}">Semua menu terdaftar</small></a>
        <a class="{{ $stat }}" href="{{ route('products.index', ['status' => 'active']) }}"><span class="{{ $statLabel }}">Sedang tayang <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg></span><strong class="{{ $statValue }}">{{ number_format($activeCount, 0, ',', '.') }}</strong><small class="{{ $statDetail }}">Terlihat di website</small></a>
        <a class="{{ $stat }}" href="{{ route('products.index', ['status' => 'draft']) }}"><span class="{{ $statLabel }}">Produk draf <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h5"/></svg></span><strong class="{{ $statValue }}">{{ number_format($draftCount, 0, ',', '.') }}</strong><small class="{{ $statDetail }}">Belum ditampilkan</small></a>
        <a class="{{ $stat }}" href="{{ route('categories.index') }}"><span class="{{ $statLabel }}">Kategori <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg></span><strong class="{{ $statValue }}">{{ number_format($categoryCount, 0, ',', '.') }}</strong><small class="{{ $statDetail }}">Kelompok menu</small></a>
    </div>
    <div class="grid grid-cols-[minmax(0,1.7fr)_minmax(260px,.8fr)] items-start gap-[18px] max-[1100px]:grid-cols-1">
        <section class="{{ $panel }}"><div class="{{ $panelHeader }}"><div><h2 class="text-[15px] font-bold text-c0-900">Produk terbaru</h2><p class="mt-1 text-xs text-c0-500">Menu yang baru ditambahkan ke katalog</p></div><a class="text-[11px] font-semibold text-c0-900" href="{{ route('products.index') }}">Lihat semua ↗</a></div><div class="overflow-x-auto"><table class="w-full min-w-[550px] border-collapse text-left text-xs [&_th]:bg-c0-50 [&_th]:px-5 [&_th]:py-3 [&_th]:text-[10px] [&_th]:font-semibold [&_th]:tracking-[.04em] [&_th]:text-c0-500 [&_td]:border-b [&_td]:border-c0-100 [&_td]:px-5 [&_td]:py-4 [&_td]:text-c0-600 [&_tbody_tr:hover]:bg-c0-50"><thead><tr><th>Produk</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse ($recentProducts as $product)
                <tr><td><div class="flex min-w-[180px] items-center gap-2.5">@if ($product->image_path)<img class="size-[38px] shrink-0 rounded-lg object-cover" src="{{ asset('storage/'.$product->image_path) }}" alt="">@else<span class="grid size-[38px] shrink-0 place-items-center rounded-lg bg-c0-100 text-c0-500" aria-hidden="true">✳</span>@endif<div><strong class="text-c0-900">{{ $product->name }}</strong><small class="mt-1 block text-[11px] text-c0-500">Rp {{ number_format($product->price, 0, ',', '.') }}</small></div></div></td><td>{{ $product->category->name }}</td><td><span class="inline-flex rounded-md px-2 py-1 text-[11px] font-semibold {{ $product->is_active ? 'bg-c4-50 text-c4-700' : 'bg-c0-100 text-c0-600' }}">{{ $product->is_active ? 'Tayang' : 'Draf' }}</span></td><td><a class="font-semibold text-c0-900" href="{{ route('products.edit', $product) }}" aria-label="Edit {{ $product->name }}">Edit ↗</a></td></tr>
            @empty
                <tr><td colspan="4" class="py-10 text-center">Belum ada produk. <a class="font-semibold text-c0-900 underline" href="{{ route('products.create') }}">Tambah produk pertama</a></td></tr>
            @endforelse
        </tbody></table></div></section>
        <section class="{{ $panel }}"><div class="{{ $panelHeader }}"><div><h2 class="text-[15px] font-bold text-c0-900">Akses cepat</h2><p class="mt-1 text-xs text-c0-500">Kelola aktivitas harian</p></div></div><div class="px-3.5 pt-1.5 pb-3.5 [&_a]:flex [&_a]:items-center [&_a]:justify-between [&_a]:border-b [&_a]:border-c0-100 [&_a]:px-2 [&_a]:py-3 [&_a]:text-xs [&_a]:font-semibold [&_a:hover]:text-c0-500 [&_a:last-child]:border-0"><a href="{{ route('orders.create') }}">Buat pembelian baru <span aria-hidden="true">↗</span></a><a href="{{ route('orders.index') }}">Riwayat pembelian <span aria-hidden="true">↗</span></a><a href="{{ route('products.create') }}">Tambah produk <span aria-hidden="true">↗</span></a><a href="{{ route('categories.index') }}">Kelola kategori <span aria-hidden="true">↗</span></a><a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat website <span aria-hidden="true">↗</span></a></div></section>
    </div>
    @endif
@endsection
