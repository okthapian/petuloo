@extends('admin.layout')

@section('title', 'Pelanggan')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-[10px] font-bold tracking-[.16em] text-c0-400">DATA PELANGGAN</p><h1 class="mt-2 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Pelanggan<span class="text-c3-500">.</span></h1><p class="mt-2 text-[13px] text-c0-500">Pantau pelanggan, lengkapi data sementara, dan lihat riwayat pembelian.</p></div>
        <a href="{{ route('customers.create') }}" class="rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950">+ Tambah pelanggan</a>
    </div>
    <div class="mb-5 grid grid-cols-3 gap-3 max-[600px]:grid-cols-1">
        <div class="rounded-xl border border-c0-200 bg-white p-5"><p class="text-xs text-c0-500">Total pelanggan</p><strong class="mt-2 block text-2xl">{{ number_format($totalCustomers, 0, ',', '.') }}</strong></div>
        <div class="rounded-xl border border-c0-200 bg-white p-5"><p class="text-xs text-c0-500">Kontak untuk promo</p><strong class="mt-2 block text-2xl">{{ number_format($contactableCount, 0, ',', '.') }}</strong></div>
        <div class="rounded-xl border border-c0-200 bg-white p-5"><p class="text-xs text-c0-500">Data sementara</p><strong class="mt-2 block text-2xl">{{ number_format($placeholderCount, 0, ',', '.') }}</strong></div>
    </div>
    <form method="GET" action="{{ route('customers.index') }}" class="mb-5 flex flex-wrap gap-2"><label class="sr-only" for="search-customer">Cari nama atau nomor HP</label><input id="search-customer" name="q" value="{{ $search }}" placeholder="Cari nama atau nomor HP" class="min-w-[220px] flex-1 rounded-lg border border-c0-200 bg-white px-4 py-3 text-xs"><button class="rounded-lg bg-c0-900 px-5 py-3 text-xs font-bold text-white">Cari</button>@if ($search !== '')<a href="{{ route('customers.index') }}" class="rounded-lg border border-c0-200 px-4 py-3 text-xs">Reset</a>@endif</form>
    <section class="overflow-hidden rounded-xl border border-c0-200 bg-white">
        <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left text-xs"><thead class="bg-c0-50 text-[10px] tracking-widest text-c0-500"><tr><th class="px-6 py-4">PELANGGAN</th><th class="px-6 py-4">NO. HP</th><th class="px-6 py-4">TRANSAKSI</th><th class="px-6 py-4">TOTAL BELANJA</th><th class="px-6 py-4">AKSI</th></tr></thead><tbody>
            @forelse ($customers as $customer)
                <tr class="border-t border-c0-100"><td class="px-6 py-4"><div class="flex items-center gap-3">@if ($customer->photo_path)<img class="size-9 rounded-full object-cover" src="{{ route('customers.photo', $customer) }}" alt="">@else<span class="grid size-9 place-items-center rounded-full bg-c0-100 font-bold">{{ mb_strtoupper(mb_substr($customer->name, 0, 1)) }}</span>@endif<div><strong>{{ $customer->name }}</strong>@if ($customer->is_placeholder)<small class="mt-1 block text-c3-500">Data sementara</small>@endif</div></div></td><td class="px-6 py-4">{{ $customer->phone ?? 'Belum diisi' }}</td><td class="px-6 py-4">{{ $customer->orders_count }}</td><td class="px-6 py-4">Rp {{ number_format($customer->orders_sum_total ?? 0, 0, ',', '.') }}</td><td class="px-6 py-4"><a href="{{ route('customers.show', $customer) }}" class="font-bold text-c4-500 hover:underline">Detail</a></td></tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-c0-500">Tidak ada pelanggan ditemukan.</td></tr>
            @endforelse
        </tbody></table></div>
        @if ($customers->hasPages())<div class="border-t border-c0-100 px-6 py-4">{{ $customers->links() }}</div>@endif
    </section>
@endsection
