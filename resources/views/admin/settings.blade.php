@extends('admin.layout')
@section('title', 'Pengaturan Sesi')
@section('content')
<form method="POST" action="{{ route('admin.settings.save') }}" class="panel p-5 lg:p-8 max-w-2xl space-y-6">
  @csrf @method('PUT')
  @foreach ([
    'countdown_seconds' => ['Durasi countdown per take (detik)', 1, 30],
    'extra_takes' => ['Take tambahan di atas jumlah slot', 0, 4], 'live_enabled' => ['Live Photo (1 = nyala, 0 = mati)', 0, 1],
    'max_retakes' => ['Maksimal retake per sesi', 0, 10],
    'idle_timeout' => ['Reset otomatis saat idle (detik)', 15, 600],
    'download_expiry_days' => ['Masa berlaku link download (hari)', 1, 365],
  ] as $k => [$label, $min, $max])
    <div class="grid grid-cols-[1fr_96px] sm:grid-cols-[1fr_140px] items-center gap-3 sm:gap-6">
      <label class="font-bold">{{ $label }}<span class="block text-xs font-medium opacity-60">{{ $min }}–{{ $max }}</span></label>
      <input type="number" name="{{ $k }}" min="{{ $min }}" max="{{ $max }}" value="{{ old($k, $s[$k]) }}" class="rounded-xl border-[3px] border-maroon-950 px-4 py-2 text-xl font-black text-center">
    </div>
  @endforeach
  <p class="text-sm opacity-70">Perubahan berlaku untuk sesi baru. Sesi yang sedang berjalan memakai pengaturan saat sesi dimulai.</p>
  <button class="btn bg-maroon-700 text-cream px-8 py-3">Simpan</button>
</form>
@endsection
