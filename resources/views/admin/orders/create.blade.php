@extends('admin.layout')

@section('title', 'Buat Order')

@section('content')
    <div class="mb-8"><a href="{{ route('orders.index') }}" class="text-xs font-bold text-[#39684c] hover:underline">← Riwayat pembelian</a><h1 class="mt-4 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Order baru<span class="text-[#e67685]">.</span></h1><p class="mt-2 text-[13px] text-[#7b8981]">Pilih jumlah menu, masukkan uang tunai yang diterima, lalu simpan transaksi.</p></div>
    @if ($errors->any()) <div class="mb-6 rounded-lg border border-[#ebc8c8] bg-[#fff3f2] p-4 text-xs text-[#a14646]" role="alert"><strong>Order belum dapat disimpan:</strong><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form method="POST" action="{{ route('orders.store') }}" id="cashier-form" class="grid grid-cols-[minmax(0,1fr)_minmax(260px,320px)] items-start gap-5 max-[900px]:grid-cols-1">
        @csrf
        <section class="overflow-hidden rounded-xl border border-[#e5ebe6] bg-white"><div class="border-b border-[#eef1ed] px-6 py-5"><h2 class="font-display text-lg font-bold">Pilih menu</h2><p class="mt-1 text-xs text-[#81908a]">Isi jumlah pada produk yang dibeli.</p></div>
            @forelse ($products as $product)
                <div class="flex items-center gap-4 border-b border-[#f0f2ef] px-6 py-4 last:border-0 max-[560px]:px-4">
                    @if ($product->image_path)<img class="size-12 shrink-0 rounded-lg object-cover" src="{{ asset('storage/'.$product->image_path) }}" alt="">@else<span class="grid size-12 shrink-0 place-items-center rounded-lg bg-[#f8e7e8] text-[#d2828b]">✳</span>@endif
                    <div class="min-w-0 flex-1"><label class="block text-xs font-bold" for="quantity-{{ $product->id }}">{{ $product->name }}</label><p class="mt-1 text-[11px] text-[#81908a]">{{ $product->category->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}</p></div>
                    <input id="quantity-{{ $product->id }}" name="quantities[{{ $product->id }}]" type="number" inputmode="numeric" min="0" max="100" value="{{ old('quantities.'.$product->id, 0) }}" data-price="{{ $product->price }}" class="w-[72px] rounded-md border border-[#dce5df] px-2 py-2 text-center text-xs focus:border-[#7bae88] focus:outline-2 focus:outline-[#e8f3e9]" aria-label="Jumlah {{ $product->name }}">
                </div>
            @empty
                <p class="px-6 py-12 text-center text-xs text-[#81908a]">Belum ada menu aktif yang tersedia. <a href="{{ route('products.index') }}" class="font-bold text-[#39684c] underline">Kelola produk</a></p>
            @endforelse
        </section>
        <section class="rounded-xl border border-[#e5ebe6] bg-white p-6 max-[560px]:p-4"><h2 class="font-display text-lg font-bold">Ringkasan pembayaran</h2><div class="mt-6 flex justify-between border-b border-[#eef1ed] pb-4 text-xs"><span class="text-[#81908a]">Total belanja</span><strong id="order-total">Rp 0</strong></div><label for="cash_received" class="mt-6 block text-xs font-bold">Uang diterima (Rp)</label><input id="cash_received" name="cash_received" type="number" inputmode="numeric" min="0" required value="{{ old('cash_received') }}" class="mt-2 w-full rounded-md border border-[#dce5df] px-3 py-3 text-sm focus:border-[#7bae88] focus:outline-2 focus:outline-[#e8f3e9]" placeholder="Contoh: 50000"><div class="mt-5 flex justify-between text-xs"><span class="text-[#81908a]">Kembalian</span><strong id="order-change">Rp 0</strong></div><button type="submit" @disabled($products->isEmpty()) class="mt-7 w-full cursor-pointer rounded-lg bg-[#254735] px-5 py-3 text-xs font-bold text-white hover:bg-[#183726] disabled:cursor-not-allowed disabled:opacity-50">Simpan pembelian</button><p class="mt-3 text-center text-[11px] text-[#81908a]">Total dan kembalian dihitung ulang saat disimpan.</p></section>
    </form>
    <script>
        const form = document.getElementById('cashier-form');
        const rupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        function updateSummary() {
            const total = Array.from(form.querySelectorAll('[data-price]')).reduce((sum, input) => sum + Number(input.dataset.price) * (Number(input.value) || 0), 0);
            const received = Number(document.getElementById('cash_received').value) || 0;
            document.getElementById('order-total').textContent = rupiah(total);
            document.getElementById('order-change').textContent = rupiah(Math.max(0, received - total));
        }
        form.addEventListener('input', updateSummary);
        updateSummary();
    </script>
@endsection
