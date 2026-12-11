@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
<div class="grid grid-cols-6 gap-5">
  @forelse ($sessions as $s)
    <div class="panel !rounded-2xl !shadow-popsm p-3">
      <a href="{{ route('download', $s) }}" target="_blank"><img src="{{ asset('storage/'.$s->final_path) }}" class="rounded-lg border-2 border-maroon-950"></a>
      <div class="mt-2 text-xs"><b>{{ $s->frame->name }}</b><br>{{ $s->created_at->format('d M H:i') }} · retake {{ $s->retake_used }}x</div>
      <form method="POST" action="{{ route('admin.sessions.destroy', $s) }}" onsubmit="return confirm('Hapus sesi ini beserta fotonya?')" class="mt-2">@csrf @method('DELETE')
        <button class="text-xs font-bold text-maroon-700 underline">Hapus</button>
      </form>
    </div>
  @empty <p class="opacity-60">Belum ada sesi selesai.</p> @endforelse
</div>
<div class="mt-8">{{ $sessions->links() }}</div>
@endsection
