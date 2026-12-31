@extends('admin.layout')

@section('title', 'Akun Staf')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4"><div><h1 class="font-display text-[clamp(34px,4vw,47px)] font-bold tracking-[-.065em]">Akun staf<span class="text-c3-500">.</span></h1><p class="mt-2 text-[13px] text-c0-500">Owner mengelola produk dan staf; karyawan menangani kasir dan pelanggan.</p></div><a href="{{ route('staff.create') }}" class="rounded-lg bg-c4-800 px-5 py-3 text-xs font-bold text-white hover:bg-c4-950">+ Tambah staf</a></div>
    <section class="overflow-hidden rounded-xl border border-c0-200 bg-white"><div class="overflow-x-auto"><table class="w-full min-w-[500px] text-left text-xs"><thead class="bg-c0-50 text-c0-500"><tr><th class="px-6 py-4">NAMA</th><th class="px-6 py-4">EMAIL</th><th class="px-6 py-4">PERAN</th><th class="px-6 py-4">AKSI</th></tr></thead><tbody>@foreach ($staffMembers as $staff)<tr class="border-t border-c0-100"><td class="px-6 py-4 font-bold">{{ $staff->name }}</td><td class="px-6 py-4">{{ $staff->email }}</td><td class="px-6 py-4">{{ $staff->role === 'owner' ? 'Owner' : 'Karyawan' }}</td><td class="px-6 py-4"><a class="font-bold text-c4-500" href="{{ route('staff.edit', $staff) }}">Edit</a></td></tr>@endforeach</tbody></table></div>@if ($staffMembers->hasPages())<div class="border-t border-c0-100 px-6 py-4">{{ $staffMembers->links() }}</div>@endif</section>
@endsection
