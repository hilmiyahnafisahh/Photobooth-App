@extends('admin.layout')
@section('title', 'Operator')
@section('content')
<p class="mb-5 max-w-3xl font-medium opacity-75">Operator hanya bisa membuka kiosk foto. Admin bisa membuka semua menu ini. Operator yang dinonaktifkan langsung keluar dari kiosk.</p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl">
  @foreach ($users as $u)
    <div class="panel !rounded-2xl !shadow-popsm p-4 {{ $u->is_active ? '' : 'opacity-60' }}">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0"><b class="text-lg break-words">{{ $u->name }}</b>@if ($u->id === auth()->id()) <span class="text-xs">(kamu)</span>@endif
          <div class="text-sm break-all opacity-80">{{ $u->email }}</div>
          <div class="text-xs mt-1 opacity-70">{{ $u->sessions_count }} sesi difoto</div></div>
        <div class="flex flex-col items-end gap-1 shrink-0">
          <span class="text-xs font-bold rounded-full border-2 border-maroon-950 px-2 {{ $u->role === 'admin' ? 'bg-maroon-700 text-cream' : 'bg-cream' }}">{{ $u->role }}</span>
          <span class="text-xs font-bold rounded-full border-2 border-maroon-950 px-2 {{ $u->is_active ? 'bg-lime' : 'bg-blush' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
      </div>
      @if ($u->id === auth()->id())
        <a href="{{ route('admin.account') }}" class="mt-3 inline-block text-sm font-bold underline">Ganti nama / email / password di Akun Saya →</a>
      @else
        <form method="POST" action="{{ route('admin.users.password', $u) }}" class="mt-3 flex gap-2">@csrf @method('PATCH')
          <input name="password" type="password" minlength="8" required autocomplete="new-password" placeholder="Password baru (min 8)" class="flex-1 min-w-0 rounded-lg border-2 border-maroon-950 px-3 py-1.5 text-sm">
          <button class="btn bg-maroon-700 text-cream px-3 py-1.5 text-sm">Ganti</button></form>
        <div class="mt-3 flex gap-4 text-sm font-bold">
          <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')<button class="underline">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
          @if ($u->role !== 'admin')
            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus operator {{ $u->name }}? Foto hasil sesinya tetap tersimpan.')">@csrf @method('DELETE')<button class="underline text-maroon-700">Hapus</button></form>
          @endif
        </div>
      @endif
    </div>
  @endforeach
</div>
<form method="POST" action="{{ route('admin.users.store') }}" class="panel p-5 lg:p-6 max-w-4xl mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3">
  @csrf
  <h2 class="font-black text-xl sm:col-span-3">Tambah operator</h2>
  <input name="name" value="{{ old('name') }}" placeholder="Nama" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="email" value="{{ old('email') }}" type="email" placeholder="Email" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="password" type="password" minlength="8" autocomplete="new-password" placeholder="Password (min 8)" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <button class="btn bg-maroon-700 text-cream py-2 sm:col-span-3">Tambah</button>
</form>
@endsection
