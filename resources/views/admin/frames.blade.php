@extends('admin.layout')
@section('title', 'Frame')
@section('content')
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
  @foreach ($frames as $f)
    <div class="panel !rounded-2xl !shadow-popsm p-3 {{ $f->is_active ? '' : 'opacity-50' }}">
      <img src="{{ asset($f->thumbnail_path) }}" class="w-full rounded-lg bg-white border-2 border-maroon-950">
      <div class="mt-2 font-bold text-sm">{{ $f->name }}</div>
      <div class="text-xs opacity-60">{{ $f->slotCount() }} slot foto</div>
      <form method="POST" action="{{ route('admin.frames.toggle', $f) }}" class="mt-2">@csrf @method('PATCH')
        <button class="btn !shadow-popsm w-full text-sm py-1 {{ $f->is_active ? 'bg-white' : 'bg-lime' }}">{{ $f->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
      </form>
    </div>
  @endforeach
</div>
<form method="POST" action="{{ route('admin.frames.store') }}" enctype="multipart/form-data" class="panel p-6 mt-10 max-w-2xl space-y-4">
  @csrf
  <h2 class="font-black text-xl">Tambah frame baru</h2>
  <p class="text-sm opacity-70">PNG 1200×1800 px, area foto transparan. Slot ditulis sebagai JSON (maks 10), contoh: <code class="font-mono">[{"x":60,"y":300,"w":520,"h":400,"r":0}]</code></p>
  <input name="name" placeholder="Nama frame" required class="w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2">
  <input name="image" type="file" accept="image/png" required class="block">
  <textarea name="slots" rows="3" required class="w-full rounded-xl border-[3px] border-maroon-950 px-4 py-2 font-mono text-sm">[]</textarea>
  <button class="btn bg-maroon-700 text-cream px-6 py-2">Simpan Frame</button>
</form>
@endsection
