@extends('admin.layout')
@section('title', 'Akun Saya')
@section('content')
<form method="POST" action="{{ route('admin.account.save') }}" class="panel p-5 lg:p-8 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
  @csrf @method('PUT')
  <label class="block font-bold">Nama<input name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2 font-medium"></label>
  <label class="block font-bold">Email login<input name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2 font-medium"></label>
  <hr class="md:col-span-2 border-maroon-950/20">
  <label class="block font-bold">Password baru <span class="text-xs font-medium opacity-60">(kosongkan jika tidak diganti, min. 8 karakter)</span>
    <input name="password" type="password" autocomplete="new-password" class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2"></label>
  <label class="block font-bold">Ulangi password baru<input name="password_confirmation" type="password" autocomplete="new-password" class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2"></label>
  <hr class="md:col-span-2 border-maroon-950/20">
  <label class="block font-bold md:col-span-2">Password saat ini <span class="text-xs font-medium opacity-60">(wajib untuk menyimpan)</span>
    <input name="current_password" type="password" required autocomplete="current-password" class="mt-1 w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2"></label>
  <button class="md:col-span-2 justify-self-start btn bg-maroon-700 text-cream px-8 py-3">Simpan</button>
</form>
@endsection
