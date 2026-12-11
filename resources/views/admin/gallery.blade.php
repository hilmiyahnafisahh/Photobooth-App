@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
<form class="mb-6 flex gap-3 max-w-md"><input name="q" value="{{ $q }}" placeholder="Cari nama pengunjung…" class="flex-1 rounded-xl border-[3px] border-maroon-950 px-4 py-2"><button class="btn bg-maroon-700 text-cream px-5">Cari</button></form>
<div class="grid grid-cols-6 gap-5">
  @forelse ($sessions as $s)
    <div class="panel !rounded-2xl !shadow-popsm p-3">
      <a href="{{ route('download', $s) }}" target="_blank"><img src="{{ asset('storage/'.$s->final_path) }}" class="rounded-lg border-2 border-maroon-950"></a>
      <div class="mt-2 text-xs"><b class="text-sm">{{ $s->visitor_name ?? '—' }}</b><br>{{ $s->frame->name }}<br>{{ $s->created_at->format('d M H:i') }} · retake {{ $s->retake_used }}x</div>
      <form method="POST" action="{{ route('admin.sessions.destroy', $s) }}" onsubmit="return confirm('Hapus sesi ini beserta fotonya?')" class="mt-2">@csrf @method('DELETE')
        <button class="text-xs font-bold text-maroon-700 underline">Hapus</button>
      </form>
    </div>
  @empty <p class="opacity-60">Belum ada sesi selesai.</p> @endforelse
</div>
<div class="mt-8">{{ $sessions->links() }}</div>
@endsection
