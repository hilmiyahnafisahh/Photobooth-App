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
<form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="panel p-5 lg:p-6 mt-8 max-w-2xl grid grid-cols-1 sm:grid-cols-2 gap-4">@csrf @method('PUT')
  <h2 class="font-black text-xl sm:col-span-2">Detail &amp; aturan</h2>
  <label class="sm:col-span-2 font-bold text-sm">Nama kegiatan (tampil besar di kiosk)<input name="name" value="{{ old('name', $event->name) }}" required class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1"></label>
  <label class="font-bold text-sm">Kategori<select name="event_category_id" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1">@foreach($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $event->event_category_id)>{{ $c->icon }} {{ $c->name }}</option>@endforeach</select></label>
  <label class="font-bold text-sm">Warna penanda <span class="font-medium opacity-60">(hanya di admin)</span><input type="color" name="accent_color" value="{{ $event->accent() }}" class="mt-1 h-11 w-full rounded-xl border-[3px] border-maroon-950"></label>
  @foreach (['tagline' => ['Tagline', 'contoh: see you soon, maba 2027!'], 'date_text' => ['Tanggal', 'contoh: 15 Desember 2026'], 'location' => ['Lokasi', 'contoh: Telkom University'], 'hashtag' => ['Hashtag', 'contoh: #DigitalAccounting']] as $k => [$l, $ph])
    <label class="font-bold text-sm">{{ $l }}<input name="{{ $k }}" value="{{ old($k, $event->$k) }}" placeholder="{{ $ph }}" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1"></label>
  @endforeach
  <p class="sm:col-span-2 text-xs opacity-70 -mb-2">Aturan foto khusus kegiatan ini. Kosongkan untuk memakai Pengaturan Sesi (countdown {{ \App\Models\Setting::get('countdown_seconds') }} dtk, +{{ \App\Models\Setting::get('extra_takes') }} take, {{ \App\Models\Setting::get('max_retakes') }}x retake).</p>
  @foreach (['countdown_seconds' => ['Countdown per jepret (detik)', 1, 30], 'extra_takes' => ['Take tambahan', 0, 4], 'max_retakes' => ['Maksimal retake', 0, 10]] as $k => [$l, $min, $max])
    <label class="font-bold text-sm">{{ $l }}<input type="number" min="{{ $min }}" max="{{ $max }}" name="{{ $k }}" value="{{ old($k, $event->$k) }}" placeholder="ikut pengaturan" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1"></label>
  @endforeach
  <label class="font-bold text-sm flex items-center gap-2 self-end pb-2"><input type="hidden" name="live_enabled" value="0"><input type="checkbox" name="live_enabled" value="1" @checked($event->live_enabled) class="w-6 h-6 accent-maroon-800"> Live Photo &amp; GIF</label>
  <label class="sm:col-span-2 font-bold text-sm">Banner <span class="font-medium opacity-60">(opsional, tampil di layar awal kiosk)</span>
    @if ($event->banner_path)<img src="{{ asset('media/'.$event->banner_path) }}" class="mt-2 max-h-24 rounded-lg border-2 border-maroon-950">@endif
    <input type="file" name="banner" accept="image/*" class="mt-2 block max-w-full font-medium"></label>
  <button class="btn bg-maroon-700 text-cream px-6 py-2 sm:col-span-2 justify-self-start">Simpan</button>
</form>
@endsection
