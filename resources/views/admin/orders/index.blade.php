@extends('admin.layout')

@section('title', 'Pembelian')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div><p class="text-[10px] font-bold tracking-[.16em] text-[#9baba3]">KASIR / RIWAYAT</p><h1 class="mt-2 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Pembelian<span class="text-[#e67685]">.</span></h1><p class="mt-2 text-[13px] text-[#7b8981]">Riwayat transaksi yang dicatat oleh admin.</p></div>
        <a href="{{ route('orders.create') }}" class="rounded-lg bg-[#254735] px-5 py-3 text-xs font-bold text-white hover:bg-[#183726]">+ Buat order</a>
    </div>
    <section class="overflow-hidden rounded-xl border border-[#e5ebe6] bg-white">
        <div class="border-b border-[#eef1ed] px-6 py-5 font-display text-lg font-bold">Order terbaru <span class="ml-2 font-sans text-xs font-normal text-[#81908a]">{{ $orders->total() }} transaksi</span></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[620px] text-left text-xs"><thead class="bg-[#fafbf9] text-[10px] tracking-widest text-[#81908a]"><tr><th class="px-6 py-4">ORDER</th><th class="px-6 py-4">WAKTU</th><th class="px-6 py-4">KASIR</th><th class="px-6 py-4">TOTAL</th><th class="px-6 py-4">AKSI</th></tr></thead><tbody>
            @forelse ($orders as $order)
                <tr class="border-t border-[#eef1ed]"><td class="px-6 py-4 font-bold">#{{ $order->id }}</td><td class="px-6 py-4">{{ $order->created_at->format('d/m/Y H:i') }}</td><td class="px-6 py-4">{{ $order->user?->name ?? 'Admin terhapus' }}</td><td class="px-6 py-4 font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td><td class="px-6 py-4"><a href="{{ route('orders.show', $order) }}" class="font-bold text-[#39684c] hover:underline">Lihat detail</a></td></tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-[#81908a]">Belum ada pembelian. <a href="{{ route('orders.create') }}" class="font-bold text-[#39684c] underline">Buat order pertama</a></td></tr>
            @endforelse
        </tbody></table></div>
        @if ($orders->hasPages()) <div class="border-t border-[#eef1ed] px-6 py-4">{{ $orders->links() }}</div> @endif
    </section>
@endsection
