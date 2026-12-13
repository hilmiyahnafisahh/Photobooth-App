@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="mb-6 lg:mb-8 flex flex-col sm:flex-row border-[3px] border-maroon-950 rounded-3xl overflow-hidden shadow-pop">
  <div class="flex-1 bg-maroon-800 text-cream p-5 lg:p-6 relative"><div class="absolute inset-0 dots opacity-20"></div>
    <div class="relative text-xs font-bold uppercase tracking-widest text-mustard">{{ $active ? 'Kegiatan aktif' : 'Kiosk belum dibuka' }}</div>
    <div class="relative text-2xl lg:text-3xl font-black mt-1">{{ $active?->name ?? 'Belum ada kegiatan aktif' }}</div>
    @if ($active)<div class="relative text-sm opacity-80 mt-1">{{ collect([$active->category?->name, $active->date_text, $active->location])->filter()->join(' · ') }}</div>@endif
  </div>
  <div class="sm:w-56 bg-cream border-t-[3px] sm:border-t-0 sm:border-l-[3px] border-dashed border-maroon-950 grid place-items-center p-4">
    <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border-[3px] px-5 py-2 font-extrabold select-none cursor-default {{ $active ? 'border-maroon-950 bg-mustard text-maroon-950' : 'border-maroon-950/30 bg-white text-maroon-950/40' }}">{{ $active ? '● Tampil di kiosk' : 'Kiosk off' }}</span>
  </div>
</div>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-6">
  @foreach ($stats as $label => $val)
    <div class="panel p-6"><div class="text-sm font-bold opacity-60">{{ $label }}</div><div class="text-3xl lg:text-5xl font-black mt-2 text-maroon-700">{{ $val }}</div></div>
  @endforeach
</div>
<div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-4 lg:gap-6 mt-6 lg:mt-8">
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
    <div class="mt-4 grid grid-cols-3 sm:grid-cols-4 gap-3 lg:gap-4">
      @forelse ($recent as $s)
        <a href="{{ route('download', $s) }}" target="_blank"><img src="{{ route('download.view', [$s, 'final']) }}" class="rounded-lg border-2 border-maroon-950"></a>
      @empty <p class="opacity-60 col-span-4">Belum ada foto.</p> @endforelse
    </div>
  </div>
</div>
<div class="panel p-6 mt-8">
  <h2 class="font-black text-xl">Per kegiatan</h2>
  <div class="overflow-x-auto"><table class="mt-4 w-full text-left min-w-[420px]"><tr class="text-sm opacity-60"><th>Kegiatan</th><th>Status</th><th class="text-right">Sesi selesai</th></tr>
    @foreach ($perEvent as $e)<tr class="border-t-2 border-maroon-950/10"><td class="py-2 font-semibold"><a class="underline" href="{{ route('admin.gallery', ['event' => $e->id]) }}">{{ $e->name }}</a></td><td>{{ $e->is_active ? '● Tampil' : 'Off' }}</td><td class="text-right font-black">{{ $e->sessions_count }}</td></tr>@endforeach
  </table></div>
</div>
@endsection
