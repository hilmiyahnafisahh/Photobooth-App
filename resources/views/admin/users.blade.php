@extends('admin.layout')
@section('title', 'Operator')
@section('content')
<p class="mb-5 font-medium opacity-75">Operator hanya bisa membuka kiosk foto. Satu akun hanya aktif di satu perangkat: login di perangkat baru otomatis mengeluarkan perangkat lama, jadi buat satu akun untuk tiap perangkat kiosk. Kiosk keluar sendiri bila tidak dipakai lebih dari 4 jam.</p>
<div class="space-y-6">
<div class="space-y-3">
  @foreach ($users as $u)
    <div class="panel !rounded-2xl !shadow-popsm p-4 lg:px-6 flex flex-wrap items-center gap-x-6 gap-y-3 {{ $u->is_active ? '' : 'opacity-60' }}">
      <div class="flex items-center gap-4 flex-1 min-w-[16rem]">
        <div class="min-w-0"><b class="text-lg break-words">{{ $u->name }}</b>@if ($u->id === auth()->id()) <span class="text-xs">(kamu)</span>@endif
          <div class="text-sm break-all opacity-80">{{ $u->email }}</div>
          <div class="text-xs mt-1 opacity-70">{{ $u->sessions_count }} sesi difoto</div></div>
        <div class="flex gap-1 shrink-0 order-first">
          <span class="text-xs font-bold rounded-full border-2 border-maroon-950 px-2 {{ $u->role === 'admin' ? 'bg-maroon-700 text-cream' : 'bg-cream' }}">{{ $u->role }}</span>
          <span class="text-xs font-bold rounded-full border-2 border-maroon-950 px-2 {{ $u->is_active ? 'bg-mustard' : 'bg-blush' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
      </div>
      @if ($u->id === auth()->id())
        <a href="{{ route('admin.account') }}" class="text-sm font-bold underline">Ganti nama / email / password di Akun Saya →</a>
      @else
        <form method="POST" action="{{ route('admin.users.password', $u) }}" class="flex gap-2 w-full sm:w-80">@csrf @method('PATCH')
          <input name="password" type="password" minlength="8" required autocomplete="new-password" placeholder="Password baru (min 8)" class="flex-1 min-w-0 rounded-lg border-2 border-maroon-950 px-3 py-1.5 text-sm">
          <button class="btn bg-maroon-700 text-cream px-3 py-1.5 text-sm">Ganti</button></form>
        <div class="flex gap-4 text-sm font-bold">
          <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')<button class="underline">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
          @if ($u->role !== 'admin')
            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus operator {{ $u->name }}? Foto hasil sesinya tetap tersimpan.')">@csrf @method('DELETE')<button class="underline text-maroon-700">Hapus</button></form>
          @endif
        </div>
      @endif
    </div>
  @endforeach
</div>
<form method="POST" action="{{ route('admin.users.store') }}" class="panel p-5 lg:p-6 grid grid-cols-1 lg:grid-cols-[1fr_1fr_1fr_auto] gap-3 items-end">
  @csrf
  <h2 class="font-black text-xl lg:col-span-4">Tambah operator</h2>
  <input name="name" value="{{ old('name') }}" placeholder="Nama" required class="min-w-0 w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="email" value="{{ old('email') }}" type="email" placeholder="Email" required class="min-w-0 w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="password" type="password" minlength="8" autocomplete="new-password" placeholder="Password (min 8)" required class="min-w-0 w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <button class="btn bg-maroon-700 text-cream px-8 py-2">Tambah</button>
</form>
</div>
@endsection
