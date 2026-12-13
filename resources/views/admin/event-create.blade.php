@extends('admin.layout')
@section('title', 'Buat Kegiatan')
@section('content')
<a href="{{ route('admin.events') }}" class="inline-block mb-5 font-bold underline">← Kembali ke daftar kegiatan</a>
<form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" id="baru" class="panel p-5 lg:p-8">@csrf
      @include('admin.partials.event-fields', ['event' => null])
<section class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-4 lg:gap-8 py-6 first:pt-0 border-b-2 border-dashed border-maroon-950/15 last:border-0">
  <div class="flex lg:block items-start gap-3"><span class="grid place-items-center w-10 h-10 rounded-full bg-maroon-800 text-cream font-black border-[3px] border-maroon-950 shrink-0">3</span>
    <div class="lg:mt-3"><h3 class="font-black text-lg">Frame awal</h3><p class="text-xs font-medium opacity-60 mt-1">Frame juga bisa ditambah nanti dari Bank Frame atau diupload di menu Frame.</p></div></div>
  <div class="grid grid-cols-1 gap-4">
        <label class="font-bold text-sm">Salin frame dari kegiatan lain <span class="font-medium opacity-60">(opsional)</span>
          <select name="copy_frames_from" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1 bg-white">
            <option value="">— Tidak, pilih frame nanti —</option>
            @foreach ($events as $e)<option value="{{ $e->id }}" @selected(old('copy_frames_from') == $e->id)>{{ $e->name }} ({{ $e->frames_count }} frame)</option>@endforeach
          </select>
          </label>
        <label class="font-bold text-sm flex items-center gap-3"><input type="checkbox" name="activate_now" value="1" @checked(old('activate_now')) class="w-6 h-6 accent-maroon-800"> Langsung tampilkan di kiosk <span class="font-medium opacity-60">(kegiatan yang sedang tampil otomatis di-off; perlu minimal 1 frame)</span></label>
  </div></section>
      <div class="flex flex-wrap items-center justify-end gap-4 pt-6 border-t-[3px] border-maroon-950/10"><a href="{{ route('admin.events') }}" class="font-bold underline">Batal</a><button class="btn bg-maroon-700 text-cream px-8 py-3">Buat Kegiatan</button></div>
    </form>
@endsection
