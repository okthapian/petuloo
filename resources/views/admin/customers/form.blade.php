@extends('admin.layout')

@section('title', $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
    <div class="mb-8"><a href="{{ $customer->exists ? route('customers.show', $customer) : route('customers.index') }}" class="text-xs font-bold text-c4-500 hover:underline">← Kembali ke pelanggan</a><h1 class="mt-4 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">{{ $customer->exists ? 'Edit pelanggan' : 'Tambah pelanggan' }}<span class="text-c3-500">.</span></h1></div>
    @if ($errors->any())<div class="mb-6 rounded-lg border border-c3-300 bg-c3-50 p-4 text-xs text-c3-700" role="alert"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" method="POST" enctype="multipart/form-data" class="max-w-[640px] space-y-5 rounded-xl border border-c0-200 bg-white p-6">
        @csrf @if ($customer->exists)@method('PUT')@endif
        <div><label for="name" class="block text-xs font-bold">Nama *</label><input id="name" name="name" required maxlength="255" value="{{ old('name', $customer->is_placeholder ? '' : $customer->name) }}" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" placeholder="Nama pelanggan"></div>
        <div><label for="phone" class="block text-xs font-bold">Nomor HP</label><input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $customer->phone) }}" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" placeholder="08xxxxxxxxxx"><p class="mt-1 text-[11px] text-c0-500">Nomor HP unik dan diperlukan untuk menghubungi pelanggan terkait promo.</p></div>
        <div><label for="address" class="block text-xs font-bold">Alamat</label><textarea id="address" name="address" rows="3" maxlength="2000" class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm">{{ old('address', $customer->address) }}</textarea></div>
        <div><label for="photo" class="block text-xs font-bold">Foto (maks. 2 MB)</label>@if ($customer->photo_path)<img class="mt-2 size-20 rounded-lg object-cover" src="{{ route('customers.photo', $customer) }}" alt="Foto {{ $customer->name }}">@endif<input id="photo" name="photo" type="file" accept="image/*" class="mt-2 block w-full text-xs"></div>
        <button type="submit" class="cursor-pointer rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950">Simpan pelanggan</button>
    </form>
@endsection
