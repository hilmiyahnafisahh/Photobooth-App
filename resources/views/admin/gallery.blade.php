@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
@php $base = rtrim(config('app.public_url') ?: url('/'), '/'); @endphp
<form class="mb-6 flex flex-wrap gap-3 max-w-3xl"><input name="q" value="{{ $q }}" placeholder="Cari nama pengunjung…" class="flex-1 min-w-[12rem] rounded-xl border-[3px] border-maroon-950 px-4 py-2">
  <select name="event" class="rounded-xl border-[3px] border-maroon-950 px-3 py-2"><option value="">Semua kegiatan</option>@foreach ($events as $e)<option value="{{ $e->id }}" @selected($eventId == $e->id)>{{ $e->name }}</option>@endforeach</select><button class="btn bg-maroon-700 text-cream px-5">Cari</button></form>
<p class="mb-4 text-sm font-semibold opacity-70">{{ $sessions->total() }} sesi selesai ditemukan · waktu dalam WIB</p>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
  @forelse ($sessions as $s)
    <div class="panel !rounded-2xl !shadow-popsm p-3">
      <button type="button" class="js-qr block w-full relative group" title="Tampilkan QR"
              data-url="{{ $base }}/p/{{ $s->token }}" data-name="{{ $s->visitor_name ?? 'Tanpa nama' }}"
              data-exp="{{ $s->expires_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}" data-expired="{{ $s->expires_at?->isPast() ? 1 : 0 }}">
        <img src="{{ route('download.view', [$s, 'final']) }}" class="w-full rounded-lg border-2 border-maroon-950">
        <span class="absolute inset-0 grid place-items-center rounded-lg bg-maroon-950/0 group-hover:bg-maroon-950/40 transition"><span class="opacity-0 group-hover:opacity-100 bg-lime border-2 border-maroon-950 rounded-full px-3 py-1 text-xs font-black">Lihat QR</span></span>
      </button>
      <div class="mt-2 text-xs"><b class="text-sm">{{ $s->visitor_name ?? '—' }}</b><br>{{ $s->event?->name }}<br>{{ $s->frame->name }}@if ($s->live_path) · Live @endif<br>{{ $s->created_at->timezone('Asia/Jakarta')->format('d M H:i') }} WIB · retake {{ $s->retake_used }}x</div>
      <div class="mt-2 flex items-center justify-between gap-2">
        <button type="button" class="js-qr btn bg-lime !shadow-popsm px-3 py-1 text-xs inline-flex items-center gap-1"
                data-url="{{ $base }}/p/{{ $s->token }}" data-name="{{ $s->visitor_name ?? 'Tanpa nama' }}"
                data-exp="{{ $s->expires_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}" data-expired="{{ $s->expires_at?->isPast() ? 1 : 0 }}">@include('partials.icon', ['n' => 'scan', 'size' => 'w-4 h-4']) QR</button>
        <form method="POST" action="{{ route('admin.sessions.destroy', $s) }}" onsubmit="return confirm('Hapus sesi ini beserta fotonya?')">@csrf @method('DELETE')
          <button class="text-xs font-bold text-maroon-700 underline">Hapus</button>
        </form>
      </div>
    </div>
  @empty <p class="col-span-full opacity-60">@if ($q || $eventId) Tidak ada sesi yang cocok dengan pencarian. <a href="{{ route('admin.gallery') }}" class="underline font-bold">Tampilkan semua</a> @else Belum ada foto. Sesi yang selesai di kiosk akan muncul di sini. @endif</p> @endforelse
</div>
<div class="mt-8">{{ $sessions->links() }}</div>

{{-- QR sesi: sama dengan QR yang tampil di kiosk setelah foto selesai --}}
<dialog id="qrDlg" class="rounded-3xl border-[3px] border-maroon-950 p-0 shadow-pop backdrop:bg-maroon-950/60 w-[min(92vw,380px)]">
  <div class="bg-cream p-6 text-center">
    <div class="font-black tracking-widest text-sm">SCAN QR CODE</div>
    <div id="qrName" class="mt-1 text-xl font-black text-maroon-700"></div>
    <div class="mt-4 inline-block p-3 bg-white rounded-2xl border-[3px] border-maroon-950"><div id="qrBox"></div></div>
    <p id="qrExp" class="mt-3 text-sm font-bold"></p>
    <input id="qrUrl" readonly class="mt-3 w-full rounded-xl border-2 border-maroon-950/30 bg-white px-3 py-2 text-xs font-mono text-center">
    <div class="mt-4 grid grid-cols-3 gap-2 text-sm">
      <button type="button" id="qrCopy" class="btn bg-white !shadow-popsm py-2">Salin link</button>
      <a id="qrOpen" target="_blank" class="btn bg-white !shadow-popsm py-2">Buka</a>
      <button type="button" id="qrClose" class="btn bg-maroon-700 text-cream !shadow-popsm py-2">Tutup</button>
    </div>
  </div>
</dialog>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(() => {
  const dlg = document.getElementById('qrDlg'), box = document.getElementById('qrBox'), $ = id => document.getElementById(id);
  document.querySelectorAll('.js-qr').forEach(b => b.addEventListener('click', () => {
    const d = b.dataset;
    box.innerHTML = '';
    new QRCode(box, { text: d.url, width: 220, height: 220, colorDark: '#380404' });
    $('qrName').textContent = d.name; $('qrUrl').value = d.url; $('qrOpen').href = d.url;
    $('qrExp').textContent = d.expired === '1' ? 'Link sudah kedaluwarsa (' + d.exp + ')' : 'Berlaku sampai ' + d.exp;
    $('qrExp').className = 'mt-3 text-sm font-bold ' + (d.expired === '1' ? 'text-maroon-700' : 'opacity-70');
    dlg.showModal();
  }));
  $('qrClose').onclick = () => dlg.close();
  dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
  $('qrCopy').onclick = async () => { try { await navigator.clipboard.writeText($('qrUrl').value); } catch { $('qrUrl').select(); document.execCommand('copy'); } $('qrCopy').textContent = 'Tersalin ✓'; setTimeout(() => $('qrCopy').textContent = 'Salin link', 1500); };
})();
</script>
@endsection
