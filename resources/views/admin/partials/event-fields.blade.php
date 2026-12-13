{{-- Kolom form kegiatan, dipakai di "Kegiatan baru" dan "Detail & aturan". $event boleh null. --}}
@php $F = 'rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1 bg-white'; $v = fn ($k, $d = null) => old($k, $event?->$k ?? $d); @endphp
<fieldset class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
  <legend class="font-black text-sm uppercase tracking-wide opacity-60 mb-2">1 · Info kegiatan <span class="normal-case font-medium">(tampil di layar awal kiosk &amp; halaman QR pengunjung)</span></legend>
  <label class="sm:col-span-2 font-bold text-sm">Nama kegiatan <span class="text-maroon-700">*</span>
    <input name="name" value="{{ $v('name') }}" required maxlength="120" placeholder="contoh: Expo Capstone Project 2027" class="{{ $F }}">
    <span class="block text-xs font-medium opacity-60 mt-1">Judul besar di kiosk dan di halaman foto pengunjung ("Fotomu di …").</span></label>
  <label class="font-bold text-sm">Kategori <span class="text-maroon-700">*</span>
    <select name="event_category_id" required class="{{ $F }}">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $v('event_category_id'))>{{ $c->name }}</option>@endforeach</select>
    <span class="block text-xs font-medium opacity-60 mt-1">Untuk mengelompokkan kegiatan. Tambah kategori di panel kanan.</span></label>
  <label class="font-bold text-sm">Tanggal
    <input name="date_text" value="{{ $v('date_text') }}" maxlength="120" placeholder="contoh: Sabtu, 10 Jan 2027" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Tagline / sapaan
    <input name="tagline" value="{{ $v('tagline') }}" maxlength="120" placeholder="contoh: see you soon, maba 2027!" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Lokasi
    <input name="location" value="{{ $v('location') }}" maxlength="120" placeholder="contoh: Gedung Bangkit, Telkom University" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Hashtag
    <input name="hashtag" value="{{ $v('hashtag') }}" maxlength="60" placeholder="contoh: #DigitalAccounting" class="{{ $F }}">
    <span class="block text-xs font-medium opacity-60 mt-1">Ditampilkan di halaman QR, ajakan untuk upload ke medsos.</span></label>
  <label class="font-bold text-sm">Warna penanda <span class="font-medium opacity-60">(hanya di admin)</span>
    <input type="color" name="accent_color" value="{{ $event?->accent() ?? '#b31116' }}" class="mt-1 h-11 w-full rounded-xl border-[3px] border-maroon-950"></label>
  <label class="sm:col-span-2 font-bold text-sm">Banner <span class="font-medium opacity-60">(opsional · PNG/JPG/WebP maks 3 MB · tampil di layar awal kiosk)</span>
    @if ($event?->banner_path)<img src="{{ asset('media/'.$event->banner_path) }}" class="mt-2 max-h-24 rounded-lg border-2 border-maroon-950">@endif
    <input type="file" name="banner" accept="image/png,image/jpeg,image/webp" class="mt-2 block max-w-full font-medium text-sm"></label>
</fieldset>
<fieldset class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4 border-t-2 border-maroon-950/10 pt-4">
  <legend class="font-black text-sm uppercase tracking-wide opacity-60 mb-2">2 · Aturan foto <span class="normal-case font-medium">(kosongkan = ikut Pengaturan Sesi: {{ \App\Models\Setting::get('countdown_seconds') }} dtk, +{{ \App\Models\Setting::get('extra_takes') }} take, {{ \App\Models\Setting::get('max_retakes') }}x retake)</span></legend>
  @foreach (['countdown_seconds' => ['Countdown per jepret (detik)', 1, 30], 'extra_takes' => ['Take tambahan', 0, 4], 'max_retakes' => ['Maksimal retake', 0, 10]] as $k => [$l, $min, $max])
    <label class="font-bold text-sm">{{ $l }}<input type="number" min="{{ $min }}" max="{{ $max }}" name="{{ $k }}" value="{{ $v($k) }}" placeholder="ikut pengaturan" class="{{ $F }}"><span class="block text-xs font-medium opacity-60 mt-1">{{ $min }}–{{ $max }}</span></label>
  @endforeach
  <label class="sm:col-span-3 font-bold text-sm flex items-center gap-3"><input type="hidden" name="live_enabled" value="0"><input type="checkbox" name="live_enabled" value="1" @checked($event ? $event->live_enabled : true) class="w-6 h-6 accent-maroon-800"> Live Photo &amp; GIF <span class="font-medium opacity-60">— video bergerak di halaman QR</span></label>
</fieldset>
