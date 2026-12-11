@extends('admin.layout')
@section('title', $event->name)
@section('content')
<div class="mb-6 flex flex-wrap gap-3">
  <form method="POST" action="{{ route($event->is_active ? 'admin.events.deactivate' : 'admin.events.activate', $event) }}">@csrf
    <button class="btn px-6 py-3 {{ $event->is_active ? 'bg-white' : 'bg-lime' }}">{{ $event->is_active ? '● Tampil di kiosk — klik untuk Off' : '▶ Aktifkan di Kiosk' }}</button></form>
  <a href="{{ route('admin.events.zip', $event) }}" class="btn bg-white px-6 py-3">⬇ Download ZIP semua foto</a>
  <a href="{{ route('admin.gallery', ['event' => $event->id]) }}" class="btn bg-white px-6 py-3">📷 Galeri kegiatan</a>
  @if (! $event->is_active)
  <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus kegiatan ini?')">@csrf @method('DELETE')<button class="btn bg-white px-6 py-3 text-maroon-700">Hapus</button></form>
  @endif
</div>
<h2 class="font-black text-xl mb-3">Frame kegiatan ini</h2>
<div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-5 gap-5">
  @foreach ($event->frames as $f)
    <div class="panel !rounded-2xl !shadow-popsm p-3 {{ $f->pivot->is_visible ? '' : 'opacity-50' }}">
      <img src="{{ asset($f->thumbnail_path) }}" class="w-full rounded-lg border-2 border-maroon-950">
      <div class="mt-2 font-bold text-sm">{{ $f->name }} <span class="opacity-60">· {{ $f->slotCount() }} slot</span></div>
      <div class="flex flex-wrap gap-1 mt-2">
        <form method="POST" action="{{ route('admin.events.frames.update', [$event, $f]) }}" class="basis-full">@csrf @method('PATCH')<input type="hidden" name="is_visible" value="{{ $f->pivot->is_visible ? 0 : 1 }}"><button class="btn !shadow-popsm w-full text-xs py-1 {{ $f->pivot->is_visible ? 'bg-white' : 'bg-lime' }}">{{ $f->pivot->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
        @foreach (['up' => '↑', 'down' => '↓'] as $m => $l)<form method="POST" action="{{ route('admin.events.frames.update', [$event, $f]) }}">@csrf @method('PATCH')<input type="hidden" name="move" value="{{ $m }}"><button class="btn !shadow-popsm bg-white text-xs w-7 py-1">{{ $l }}</button></form>@endforeach
        <span class="ml-auto text-xs font-bold self-center">{{ $f->pivot->is_visible ? '● tampil' : 'tersembunyi' }}</span>
      </div>
      <form method="POST" action="{{ route('admin.events.frames.detach', [$event, $f]) }}">@csrf @method('DELETE')<button class="text-xs underline text-maroon-700 mt-1">Keluarkan</button></form>
    </div>
  @endforeach
</div>
@if ($available->count())
<form method="POST" action="{{ route('admin.events.frames.attach', $event) }}" class="panel p-6 mt-8">@csrf
  <h2 class="font-black text-xl">Tambah dari Bank Frame</h2>
  <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 xl:grid-cols-8 gap-3 mt-3">@foreach ($available as $f)<label class="text-xs"><img src="{{ asset($f->thumbnail_path) }}" class="rounded border-2 border-maroon-950"><span class="flex items-center gap-1 mt-1"><input type="checkbox" name="frames[]" value="{{ $f->id }}"> {{ $f->name }}</span></label>@endforeach</div>
  <button class="btn bg-maroon-700 text-cream px-6 py-2 mt-4">Tambahkan</button>
</form>
@endif
<form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="panel p-5 lg:p-6 mt-8 max-w-2xl grid grid-cols-1 sm:grid-cols-2 gap-3">@csrf @method('PUT')
  <h2 class="font-black text-xl sm:col-span-2">Detail & aturan</h2>
  <input name="name" value="{{ $event->name }}" required class="sm:col-span-2 rounded-xl border-[3px] border-maroon-950 px-3 py-2">
  <select name="event_category_id" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">@foreach($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $event->event_category_id)>{{ $c->name }}</option>@endforeach</select>
  <input type="color" name="accent_color" value="{{ $event->accent() }}" class="h-11 w-full">
  @foreach (['tagline' => 'Tagline', 'date_text' => 'Tanggal', 'location' => 'Lokasi', 'hashtag' => 'Hashtag'] as $k => $l)<input name="{{ $k }}" value="{{ $event->$k }}" placeholder="{{ $l }}" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">@endforeach
  @foreach (['countdown_seconds' => 'Countdown (dtk, kosong=3)', 'extra_takes' => 'Take tambahan (kosong=2)', 'max_retakes' => 'Retake (kosong=2)'] as $k => $l)<input type="number" name="{{ $k }}" value="{{ $event->$k }}" placeholder="{{ $l }}" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2">@endforeach
  <label class="font-semibold"><input type="hidden" name="live_enabled" value="0"><input type="checkbox" name="live_enabled" value="1" @checked($event->live_enabled)> Live Photo</label>
  <input type="file" name="banner" accept="image/*" class="sm:col-span-2 max-w-full">
  <button class="btn bg-maroon-700 text-cream px-6 py-2">Simpan</button>
</form>
@endsection
