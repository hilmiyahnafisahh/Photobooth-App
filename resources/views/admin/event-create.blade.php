@extends('admin.layout')
@section('title', 'Buat Kegiatan')
@section('content')
<a href="{{ route('admin.events') }}" class="inline-block mb-5 font-bold underline">← Kembali ke daftar kegiatan</a>
<form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" id="baru" class="panel p-5 lg:p-6 max-w-3xl grid grid-cols-1 sm:grid-cols-2 gap-4">@csrf
      
      @include('admin.partials.event-fields', ['event' => null])
      <fieldset class="sm:col-span-2 grid grid-cols-1 gap-3 border-t-2 border-maroon-950/10 pt-4">
        <legend class="font-black text-sm uppercase tracking-wide opacity-60 mb-2">3 · Frame awal</legend>
        <label class="font-bold text-sm">Salin frame dari kegiatan lain <span class="font-medium opacity-60">(opsional)</span>
          <select name="copy_frames_from" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1 bg-white">
            <option value="">— Tidak, pilih frame nanti —</option>
            @foreach ($events as $e)<option value="{{ $e->id }}" @selected(old('copy_frames_from') == $e->id)>{{ $e->name }} ({{ $e->frames_count }} frame)</option>@endforeach
          </select>
          <span class="block text-xs font-medium opacity-60 mt-1">Frame juga bisa ditambah dari Bank Frame atau diupload baru di menu Frame setelah kegiatan dibuat.</span></label>
        <label class="font-bold text-sm flex items-center gap-3"><input type="checkbox" name="activate_now" value="1" @checked(old('activate_now')) class="w-6 h-6 accent-maroon-800"> Langsung tampilkan di kiosk <span class="font-medium opacity-60">(kegiatan yang sedang tampil otomatis di-off; perlu minimal 1 frame)</span></label>
      </fieldset>
      <button class="btn bg-maroon-700 text-cream px-8 py-3 sm:col-span-2 justify-self-start">Buat Kegiatan</button>
    </form>
@endsection
