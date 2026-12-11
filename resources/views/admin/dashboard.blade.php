@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-4 gap-6">
  @foreach ($stats as $label => $val)
    <div class="panel p-6"><div class="text-sm font-bold opacity-60">{{ $label }}</div><div class="text-5xl font-black mt-2 text-maroon-700">{{ $val }}</div></div>
  @endforeach
</div>
<div class="grid grid-cols-[1fr_2fr] gap-6 mt-8">
  <div class="panel p-6">
    <h2 class="font-black text-xl">Frame terpopuler</h2>
    <ol class="mt-4 space-y-3">
      @forelse ($popular as $p)
        <li class="flex items-center gap-3"><img src="{{ asset($p->frame->thumbnail_path) }}" class="w-10 rounded border-2 border-maroon-950"><span class="font-semibold flex-1">{{ $p->frame->name }}</span><span class="font-black">{{ $p->c }}</span></li>
      @empty <li class="opacity-60">Belum ada sesi.</li> @endforelse
    </ol>
  </div>
  <div class="panel p-6">
    <h2 class="font-black text-xl">Sesi terbaru</h2>
    <div class="mt-4 grid grid-cols-4 gap-4">
      @forelse ($recent as $s)
        <a href="{{ route('download', $s) }}" target="_blank"><img src="{{ asset('storage/'.$s->final_path) }}" class="rounded-lg border-2 border-maroon-950"></a>
      @empty <p class="opacity-60 col-span-4">Belum ada foto.</p> @endforelse
    </div>
  </div>
</div>
@endsection
