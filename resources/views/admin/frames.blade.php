@extends('admin.layout')
@section('title', 'Frame')
@section('content')
@php $card = function ($f) { return view('admin.partials.frame-card', ['f' => $f])->render(); }; @endphp
<div class="space-y-5">
  @foreach ($events as $ev)
    <details class="panel !rounded-2xl p-4 lg:p-5" {{ $loop->first ? 'open' : '' }}>
      <summary class="cursor-pointer flex flex-wrap items-center gap-3 font-black text-lg lg:text-xl">
        <span>📁 {{ $ev->name }}</span>
        <span class="text-sm font-bold bg-cream border-2 border-maroon-950 rounded-full px-3">{{ $ev->frames->count() }} frame</span>
        @if ($ev->is_active)<span class="text-sm font-bold bg-lime border-2 border-maroon-950 rounded-full px-3">tampil di kiosk</span>@endif
        <a href="{{ route('admin.events.show', $ev) }}" class="ml-auto text-sm underline font-bold">Atur di kegiatan →</a>
      </summary>
      <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
        @forelse ($ev->frames as $f) {!! $card($f) !!} @empty <p class="col-span-full opacity-60">Belum ada frame.</p> @endforelse
      </div>
    </details>
  @endforeach
  @if ($loose->count())
    <details class="panel !rounded-2xl p-4 lg:p-5">
      <summary class="cursor-pointer font-black text-lg lg:text-xl">📂 Belum masuk kegiatan <span class="text-sm font-bold">({{ $loose->count() }})</span></summary>
      <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
        @foreach ($loose as $f) {!! $card($f) !!} @endforeach
      </div>
    </details>
  @endif
</div>
<form method="POST" action="{{ route('admin.frames.store') }}" enctype="multipart/form-data" class="panel p-6 mt-10 max-w-2xl space-y-4">
  @csrf
  <h2 class="font-black text-xl">Tambah frame baru</h2>
  <p class="text-sm opacity-70">PNG 1200×1800 px, area foto transparan. Slot ditulis sebagai JSON (maks 10), contoh: <code class="font-mono">[{"x":60,"y":300,"w":520,"h":400,"r":0}]</code></p>
  <input name="name" placeholder="Nama frame" required class="w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2">
  <select name="event_id" class="w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2">
    <option value="">— Masukkan ke folder kegiatan —</option>
    @foreach ($events as $ev)<option value="{{ $ev->id }}">{{ $ev->name }}</option>@endforeach
  </select>
  <input name="image" type="file" accept="image/png" required class="block">
  <textarea name="slots" rows="3" required class="w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2 font-mono text-sm">[]</textarea>
  <button class="btn bg-maroon-700 text-cream px-6 py-2">Simpan Frame</button>
</form>
@endsection
