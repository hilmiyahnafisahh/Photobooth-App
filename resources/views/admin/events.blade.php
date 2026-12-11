@extends('admin.layout')
@section('title', 'Kegiatan')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-6 lg:gap-8">
  <div class="space-y-4">
    @foreach ($events as $e)
      <div class="panel !rounded-2xl p-4 lg:p-5 flex flex-wrap items-center gap-3 lg:gap-4" style="border-left:12px solid {{ $e->accent() }}">
        <div class="flex-1 min-w-[12rem]">
          <div class="font-black text-lg lg:text-xl">{{ $e->name }} @if($e->is_active)<span class="ml-2 text-xs bg-lime border-2 border-maroon-950 rounded-full px-2">● TAMPIL DI KIOSK</span>@endif</div>
          <div class="text-sm opacity-70">{{ $e->category?->icon }} {{ $e->category?->name }} · {{ $e->date_text }} · {{ $e->frames_count }} frame · {{ $e->sessions_count }} sesi</div>
        </div>
        <a href="{{ route('admin.events.show', $e) }}" class="btn bg-white px-4 py-2 text-sm">Kelola</a>
        <form method="POST" action="{{ route($e->is_active ? 'admin.events.deactivate' : 'admin.events.activate', $e) }}">@csrf
          <button class="btn px-4 py-2 text-sm {{ $e->is_active ? 'bg-white' : 'bg-lime' }}">{{ $e->is_active ? 'Off' : 'Aktifkan' }}</button></form>
      </div>
    @endforeach
  </div>
  <div class="space-y-6">
    <form method="POST" action="{{ route('admin.events.store') }}" class="panel p-6 space-y-3">@csrf
      <h2 class="font-black text-xl">Kegiatan baru</h2>
      <input name="name" required placeholder="Nama kegiatan" class="w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
      <select name="event_category_id" required class="w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->icon }} {{ $c->name }}</option>@endforeach</select>
      <input name="tagline" placeholder="Tagline" class="w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
      <input name="date_text" placeholder="Tanggal, mis. Sabtu, 10 Jan 2027" class="w-full rounded-xl border-[3px] border-maroon-950 px-3 py-2">
      <button class="btn bg-maroon-700 text-cream px-6 py-2">Buat</button>
    </form>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="panel p-6 space-y-3">@csrf
      <h2 class="font-black text-xl">Kategori</h2>
      <ul class="text-sm space-y-1">@foreach($categories as $c)
        <li class="flex items-center gap-2"><span class="w-4 h-4 rounded-full border-2 border-maroon-950" style="background:{{ $c->accent_color }}"></span>{{ $c->icon }} <b>{{ $c->name }}</b><span class="opacity-60">· {{ $c->events_count }} kegiatan</span>
          @if (! $c->events_count)<button form="del-cat-{{ $c->id }}" class="ml-auto underline text-maroon-700">hapus</button>@endif</li>
      @endforeach</ul>
      <div class="flex gap-2"><input name="icon" placeholder="🎓" class="w-16 rounded-xl border-[3px] border-maroon-950 px-2 py-2"><input name="name" required placeholder="Nama kategori" class="flex-1 rounded-xl border-[3px] border-maroon-950 px-3 py-2"><input type="color" name="accent_color" value="#b31116" class="w-12 h-11"></div>
      <button class="btn bg-white px-5 py-2">Tambah</button>
    </form>
  </div>
</div>
@foreach($categories as $c)<form id="del-cat-{{ $c->id }}" method="POST" action="{{ route('admin.categories.destroy', $c) }}">@csrf @method('DELETE')</form>@endforeach
@endsection
