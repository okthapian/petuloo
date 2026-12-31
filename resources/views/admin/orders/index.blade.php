@extends('admin.layout')

@section('title', 'Pembelian')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div><p class="text-[10px] font-bold tracking-[.16em] text-c0-400">KASIR / RIWAYAT</p><h1 class="mt-2 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Pembelian<span class="text-c3-500">.</span></h1><p class="mt-2 text-[13px] text-c0-500">Riwayat transaksi yang dicatat oleh admin.</p></div>
        <a href="{{ route('orders.create') }}" class="rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950">+ Buat order</a>
    </div>
    <section class="overflow-hidden rounded-xl border border-c0-200 bg-white">
        <div class="border-b border-c0-100 px-6 py-5 font-display text-lg font-bold">Order terbaru <span class="ml-2 font-sans text-xs font-normal text-c0-500">{{ $orders->total() }} transaksi</span></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left text-xs"><thead class="bg-c0-50 text-[10px] tracking-widest text-c0-500"><tr><th class="px-6 py-4">ORDER</th><th class="px-6 py-4">WAKTU</th><th class="px-6 py-4">PELANGGAN</th><th class="px-6 py-4">KASIR</th><th class="px-6 py-4">TOTAL</th><th class="px-6 py-4">AKSI</th></tr></thead><tbody>
            @forelse ($orders as $order)
                <tr class="border-t border-c0-100"><td class="px-6 py-4 font-bold">#{{ $order->id }}</td><td class="px-6 py-4">{{ $order->created_at->format('d/m/Y H:i') }}</td><td class="px-6 py-4">@if ($order->customer)<a href="{{ route('customers.show', $order->customer) }}" class="font-bold text-c4-500">{{ $order->customer->name }}</a>@else<span class="text-c0-500">Transaksi lama</span>@endif</td><td class="px-6 py-4">{{ $order->user?->name ?? 'Admin terhapus' }}</td><td class="px-6 py-4 font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td><td class="px-6 py-4"><a href="{{ route('orders.show', $order) }}" class="font-bold text-c4-500 hover:underline">Lihat detail</a></td></tr>
            @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-c0-500">Belum ada pembelian. <a href="{{ route('orders.create') }}" class="font-bold text-c4-500 underline">Buat order pertama</a></td></tr>
            @endforelse
        </tbody></table></div>
        @if ($orders->hasPages()) <div class="border-t border-c0-100 px-6 py-4">{{ $orders->links() }}</div> @endif
    </section>
@endsection
