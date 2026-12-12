@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
<form class="mb-6 flex flex-wrap gap-3 max-w-3xl"><input name="q" value="{{ $q }}" placeholder="Cari nama pengunjung…" class="flex-1 min-w-[12rem] rounded-xl border-[3px] border-maroon-950 px-4 py-2">
  <select name="event" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2"><option value="">Semua kegiatan</option>@foreach ($events as $e)<option value="{{ $e->id }}" @selected($eventId == $e->id)>{{ $e->name }}</option>@endforeach</select><button class="btn bg-maroon-700 text-cream px-5">Cari</button></form>
<p class="mb-4 text-sm font-semibold opacity-70">{{ $sessions->total() }} sesi selesai ditemukan · waktu dalam WIB</p>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
  @forelse ($sessions as $s)
    <div class="panel !rounded-2xl !shadow-popsm p-3">
      <a href="{{ route('download', $s) }}" target="_blank"><img src="{{ route('download.view', [$s, 'final']) }}" class="rounded-lg border-2 border-maroon-950"></a>
      <div class="mt-2 text-xs"><b class="text-sm">{{ $s->visitor_name ?? '—' }}</b><br>{{ $s->event?->name }}<br>{{ $s->frame->name }}@if ($s->live_path) · ✨Live @endif<br>{{ $s->created_at->timezone('Asia/Jakarta')->format('d M H:i') }} WIB · retake {{ $s->retake_used }}x</div>
      <form method="POST" action="{{ route('admin.sessions.destroy', $s) }}" onsubmit="return confirm('Hapus sesi ini beserta fotonya?')" class="mt-2">@csrf @method('DELETE')
        <button class="text-xs font-bold text-maroon-700 underline">Hapus</button>
      </form>
    </div>
  @empty <p class="col-span-full opacity-60">@if ($q || $eventId) Tidak ada sesi yang cocok dengan pencarian. <a href="{{ route('admin.gallery') }}" class="underline font-bold">Tampilkan semua</a> @else Belum ada foto. Sesi yang selesai di kiosk akan muncul di sini. @endif</p> @endforelse
</div>
<div class="mt-8">{{ $sessions->links() }}</div>
@endsection
