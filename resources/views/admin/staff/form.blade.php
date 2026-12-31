@extends('admin.layout')

@section('title', $staff->exists ? 'Edit Staf' : 'Tambah Staf')

@section('content')
    <div class="mb-8"><a href="{{ route('staff.index') }}" class="text-xs font-bold text-c4-500 hover:underline">← Akun staf</a><h1 class="mt-4 font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">{{ $staff->exists ? 'Edit staf' : 'Tambah staf' }}<span class="text-c3-500">.</span></h1></div>
    @if ($errors->any())<div class="mb-6 rounded-lg border border-c3-300 bg-c3-50 p-4 text-xs text-c3-700" role="alert"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form action="{{ $staff->exists ? route('staff.update', $staff) : route('staff.store') }}" method="POST" class="max-w-[640px] space-y-5 rounded-xl border border-c0-200 bg-white p-6">@csrf @if ($staff->exists)@method('PUT')@endif
        <div><label class="block text-xs font-bold" for="name">Nama</label><input class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" id="name" name="name" required value="{{ old('name', $staff->name) }}"></div>
        <div><label class="block text-xs font-bold" for="email">Email login</label><input class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" id="email" name="email" type="email" required value="{{ old('email', $staff->email) }}"></div>
        <div><label class="block text-xs font-bold" for="role">Peran</label><select class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" id="role" name="role"><option value="karyawan" @selected(old('role', $staff->role) === 'karyawan')>Karyawan (kasir dan pelanggan)</option><option value="owner" @selected(old('role', $staff->role) === 'owner')>Owner (akses penuh)</option></select></div>
        <div><label class="block text-xs font-bold" for="password">Password {{ $staff->exists ? '(kosongkan jika tidak diganti)' : '(minimal 8 karakter)' }}</label><input class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" id="password" name="password" type="password" @if (! $staff->exists) required @endif autocomplete="new-password"></div>
        <div><label class="block text-xs font-bold" for="password_confirmation">Ulangi password</label><input class="mt-2 w-full rounded-md border border-c0-200 px-3 py-3 text-sm" id="password_confirmation" name="password_confirmation" type="password" @if (! $staff->exists) required @endif autocomplete="new-password"></div>
        <button class="cursor-pointer rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950">Simpan staf</button>
    </form>
@endsection
