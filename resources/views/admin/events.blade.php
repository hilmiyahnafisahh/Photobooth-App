@extends('admin.layout')
@section('title', 'Kegiatan')
@section('content')
<div class="flex flex-wrap items-center gap-4 mb-6"><p class="flex-1 min-w-[16rem] font-medium opacity-75">Hanya <b>satu kegiatan</b> yang tampil di kiosk. Kegiatan yang di-off tetap menyimpan fotonya dan link QR pengunjung tetap bisa dibuka.</p>
  <a href="{{ route('admin.events.create') }}" class="btn bg-maroon-700 text-cream px-6 py-3 inline-flex items-center gap-2">@include('partials.icon', ['n' => 'plus']) Buat Kegiatan</a></div>
<div class="grid grid-cols-1 xl:grid-cols-[2fr_1fr] gap-6 lg:gap-8 items-start">
  <div class="space-y-4">
    @forelse ($events as $e)
      <div class="panel !rounded-2xl p-4 lg:p-5 flex flex-wrap items-center gap-3 lg:gap-4" style="border-left:12px solid {{ $e->accent() }}">
        @if ($e->banner_path)<img src="{{ asset('media/'.$e->banner_path) }}" class="h-14 w-20 object-cover rounded-lg border-2 border-maroon-950">@endif
        <div class="flex-1 min-w-[12rem]">
          <div class="font-black text-lg lg:text-xl">{{ $e->name }} @if($e->is_active)<span class="ml-2 inline-block whitespace-nowrap text-xs bg-lime border-2 border-maroon-950 rounded-full px-2 align-middle">● TAMPIL DI KIOSK</span>@endif</div>
          <div class="text-sm opacity-70">{{ $e->category?->name }}@if($e->date_text) · {{ $e->date_text }}@endif @if($e->location) · {{ $e->location }}@endif</div>
          <div class="text-sm font-semibold mt-1">{{ $e->frames_count }} frame · {{ $e->sessions_count }} sesi selesai @if (! $e->frames_count)<span class="text-maroon-700">· @include('partials.icon', ['n' => 'alert']) belum ada frame</span>@endif</div>
        </div>
        <a href="{{ route('admin.events.show', $e) }}" class="btn bg-white px-4 py-2 text-sm">Kelola</a>
        <form method="POST" action="{{ route($e->is_active ? 'admin.events.deactivate' : 'admin.events.activate', $e) }}">@csrf
          <button class="btn px-4 py-2 text-sm {{ $e->is_active ? 'bg-white' : 'bg-lime' }}" @if(! $e->is_active && ! $e->frames_count) disabled title="Tambahkan frame dulu" @endif>{{ $e->is_active ? 'Off-kan' : 'Tampilkan di kiosk' }}</button></form>
      </div>
    @empty
      <p class="panel !rounded-2xl p-5 opacity-70">Belum ada kegiatan. Klik <b>Buat Kegiatan</b> untuk mulai.</p>
    @endforelse


  </div>
  <div class="space-y-6 xl:sticky xl:top-6">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="panel p-5 lg:p-6 space-y-3">@csrf
      <h2 class="font-black text-xl">Kategori</h2>
      <p class="text-xs opacity-70">Contoh: Expo, Campus Visit, Seminar. Kategori yang masih dipakai tidak bisa dihapus.</p>
      <ul class="text-sm space-y-1">@foreach($categories as $c)
        <li class="flex items-center gap-2"><span class="w-4 h-4 rounded-full border-2 border-maroon-950" style="background:{{ $c->accent_color }}"></span><b>{{ $c->name }}</b><span class="opacity-60">· {{ $c->events_count }} kegiatan</span>
          @if (! $c->events_count)<button form="del-cat-{{ $c->id }}" class="ml-auto underline text-maroon-700">hapus</button>@endif</li>
      @endforeach</ul>
      <div class="grid grid-cols-[1fr_3rem] gap-2 items-end">
        <label class="text-xs font-bold">Nama kategori<input name="name" required maxlength="60" placeholder="Seminar" class="w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2"></label>
        <label class="text-xs font-bold">Warna<input type="color" name="accent_color" value="#b31116" class="w-full h-11"></label>
      </div>
      <button class="btn bg-white px-5 py-2">Tambah kategori</button>
    </form>
  </div>
</div>
@foreach($categories as $c)<form id="del-cat-{{ $c->id }}" method="POST" action="{{ route('admin.categories.destroy', $c) }}">@csrf @method('DELETE')</form>@endforeach
@endsection
