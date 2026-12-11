@extends('admin.layout')
@section('title', 'Operator')
@section('content')
<div class="panel p-5 lg:p-6 max-w-3xl overflow-x-auto">
  <table class="w-full text-left min-w-[520px]">
    <tr class="text-sm opacity-60"><th class="py-2">Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr>
    @foreach ($users as $u)
      <tr class="border-t-2 border-maroon-950/10">
        <td class="py-3 font-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td>
        <td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
        <td>@if ($u->id !== auth()->id())
          <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')<button class="text-sm font-bold underline">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
        @endif</td>
      </tr>
    @endforeach
  </table>
</div>
<form method="POST" action="{{ route('admin.users.store') }}" class="panel p-5 lg:p-6 max-w-3xl mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3">
  @csrf
  <h2 class="font-black text-xl sm:col-span-3">Tambah operator</h2>
  <input name="name" placeholder="Nama" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="email" type="email" placeholder="Email" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <input name="password" type="password" placeholder="Password (min 8)" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <button class="btn bg-maroon-700 text-cream py-2 sm:col-span-3">Tambah</button>
</form>
@endsection
