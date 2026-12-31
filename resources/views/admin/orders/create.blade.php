@extends('admin.layout')

@section('title', 'Buat Order')

@section('content')
    <div class="mb-8"><a href="{{ route('orders.index') }}" class="text-xs font-bold text-c4-500 hover:underline">← Riwayat pembelian</a><h1 class="mt-4 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Order baru<span class="text-c3-500">.</span></h1><p class="mt-2 text-[13px] text-c0-500">Tanyakan data pelanggan, pilih menu, lalu catat pembayaran.</p></div>
    @if ($errors->any()) <div class="mb-6 rounded-lg border border-c3-300 bg-c3-50 p-4 text-xs text-c3-700" role="alert"><strong>Order belum dapat disimpan:</strong><ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data" id="cashier-form" class="grid grid-cols-[minmax(0,1fr)_minmax(260px,320px)] items-start gap-5 max-[900px]:grid-cols-1">
        @csrf
        <div class="space-y-5">
        <section class="rounded-xl border border-c0-200 bg-white p-6 max-[560px]:p-4"><h2 class="font-display text-lg font-bold">Data pelanggan</h2><p class="mt-1 text-xs text-c0-500">Tanyakan data pelanggan. Jika belum tersedia, biarkan kosong dan sistem mencatat buyer sementara.</p>
            <label for="customer_id" class="mt-5 block text-xs font-bold">Pilih pelanggan terdaftar</label><select id="customer_id" name="customer_id" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-xs"><option value="">-- Pelanggan baru / belum diketahui --</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id', request('customer_id')) == $customer->id)>#{{ $customer->id }} · {{ $customer->name }} {{ $customer->phone ? '('.$customer->phone.')' : '' }}</option>@endforeach</select>
            <p class="mt-2 text-[11px] text-c0-500">Untuk pelanggan yang sudah dipilih, kosongkan kolom pelanggan baru di bawah.</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-2"><div><label for="customer_name" class="block text-xs font-bold">Nama pelanggan baru</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" maxlength="255" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-xs" placeholder="Opsional"></div><div><label for="customer_phone" class="block text-xs font-bold">Nomor HP</label><input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-xs" placeholder="08xxxxxxxxxx"></div></div>
            <div class="mt-4"><label for="customer_address" class="block text-xs font-bold">Alamat</label><textarea id="customer_address" name="customer_address" rows="2" maxlength="2000" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-xs" placeholder="Opsional">{{ old('customer_address') }}</textarea></div><div class="mt-4"><label for="customer_photo" class="block text-xs font-bold">Foto (maks. 2 MB)</label><input id="customer_photo" name="customer_photo" type="file" accept="image/*" class="mt-2 block w-full text-xs"></div>
        </section>
        <section class="overflow-hidden rounded-xl border border-c0-200 bg-white"><div class="border-b border-c0-100 px-6 py-5"><h2 class="font-display text-lg font-bold">Pilih menu</h2><p class="mt-1 text-xs text-c0-500">Isi jumlah pada produk yang dibeli.</p></div>
            @forelse ($products as $product)
                <div class="flex items-center gap-4 border-b border-c0-100 px-6 py-4 last:border-0 max-[560px]:px-4">
                    @if ($product->image_path)<img class="size-12 shrink-0 rounded-lg object-cover" src="{{ asset('storage/'.$product->image_path) }}" alt="">@else<span class="grid size-12 shrink-0 place-items-center rounded-lg bg-c3-200 text-c3-500">✳</span>@endif
                    <div class="min-w-0 flex-1"><label class="block text-xs font-bold" for="quantity-{{ $product->id }}">{{ $product->name }}</label><p class="mt-1 text-[11px] text-c0-500">{{ $product->category->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}</p></div>
                    <input id="quantity-{{ $product->id }}" name="quantities[{{ $product->id }}]" type="number" inputmode="numeric" min="0" max="100" value="{{ old('quantities.'.$product->id, 0) }}" data-price="{{ $product->price }}" class="w-[72px] rounded-md border border-c0-200 px-2 py-2 text-center text-xs focus:border-c4-500 focus:outline-2 focus:outline-c4-50" aria-label="Jumlah {{ $product->name }}">
                </div>
            @empty
                <p class="px-6 py-12 text-center text-xs text-c0-500">Belum ada menu aktif yang tersedia. <a href="{{ route('products.index') }}" class="font-bold text-c4-500 underline">Kelola produk</a></p>
            @endforelse
        </section>
        </div>
        <section class="rounded-xl border border-c0-200 bg-white p-6 max-[560px]:p-4"><h2 class="font-display text-lg font-bold">Ringkasan pembayaran</h2><div class="mt-6 flex justify-between border-b border-c0-100 pb-4 text-xs"><span class="text-c0-500">Total belanja</span><strong id="order-total">Rp 0</strong></div><label for="cash_received" class="mt-6 block text-xs font-bold">Uang diterima (Rp)</label><input id="cash_received" name="cash_received" type="number" inputmode="numeric" min="0" required value="{{ old('cash_received') }}" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm focus:border-c4-500 focus:outline-2 focus:outline-c4-50" placeholder="Contoh: 50000"><div class="mt-5 flex justify-between text-xs"><span class="text-c0-500">Kembalian</span><strong id="order-change">Rp 0</strong></div><button type="submit" @disabled($products->isEmpty()) class="mt-7 w-full cursor-pointer rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950 disabled:cursor-not-allowed disabled:opacity-50">Simpan pembelian</button><p class="mt-3 text-center text-[11px] text-c0-500">Total dan kembalian dihitung ulang saat disimpan.</p></section>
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
