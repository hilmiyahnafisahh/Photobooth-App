@extends('admin.layout')
@section('title', 'Pengaturan Sesi')
@section('content')
<form method="POST" action="{{ route('admin.settings.save') }}" class="panel p-5 lg:p-8 grid grid-cols-1 xl:grid-cols-2 gap-x-12 gap-y-6">
  @csrf @method('PUT')
  @foreach ([
    'countdown_seconds' => ['Durasi countdown per take (detik)', 1, 30],
    'extra_takes' => ['Take tambahan di atas jumlah slot', 0, 4],
    'max_retakes' => ['Maksimal retake per sesi', 0, 10],
    'idle_timeout' => ['Reset otomatis saat idle (detik)', 15, 600],
    'download_expiry_days' => ['Masa berlaku link download (hari)', 1, 365],
  ] as $k => [$label, $min, $max])
    <div class="grid grid-cols-[1fr_96px] sm:grid-cols-[1fr_140px] items-center gap-3 sm:gap-6">
      <label class="font-bold">{{ $label }}<span class="block text-xs font-medium opacity-60">{{ $min }}–{{ $max }}</span></label>
      <input type="number" name="{{ $k }}" min="{{ $min }}" max="{{ $max }}" value="{{ old($k, $s[$k]) }}" class="rounded-xl border-[3px] border-maroon-950 px-4 py-2 text-xl font-black text-center">
    </div>
  @endforeach
  <label class="flex items-center justify-between gap-4 font-bold self-center"><span>Live Photo &amp; GIF<span class="block text-xs font-medium opacity-60">Video bergerak di halaman QR pengunjung</span></span>
    <input type="hidden" name="live_enabled" value="0"><input type="checkbox" name="live_enabled" value="1" @checked(old('live_enabled', $s['live_enabled'])) class="w-7 h-7 accent-maroon-800"></label>
  <p class="xl:col-span-2 text-sm opacity-70">Pengaturan ini dipakai semua kegiatan, kecuali kegiatan yang punya aturan sendiri di halaman Kegiatan. Perubahan berlaku untuk sesi baru. Sesi yang sedang berjalan memakai pengaturan saat sesi dimulai.</p>
  <button class="xl:col-span-2 justify-self-start btn bg-maroon-700 text-cream px-8 py-3">Simpan</button>
</form>
@endsection
