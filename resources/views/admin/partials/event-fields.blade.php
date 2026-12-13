{{-- Kolom form kegiatan, dipakai di "Kegiatan baru" dan "Detail & aturan". $event boleh null. --}}
@php $F = 'rounded-xl border-[3px] border-maroon-950 px-3 py-2 font-medium w-full mt-1 bg-white'; $v = fn ($k, $d = null) => old($k, $event?->$k ?? $d); @endphp
<section class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-4 lg:gap-8 py-6 first:pt-0 border-b-2 border-dashed border-maroon-950/15 last:border-0">
  <div class="flex lg:block items-start gap-3"><span class="grid place-items-center w-10 h-10 rounded-full bg-maroon-800 text-cream font-black border-[3px] border-maroon-950 shrink-0">1</span>
    <div class="lg:mt-3"><h3 class="font-black text-lg">Info kegiatan</h3><p class="text-xs font-medium opacity-60 mt-1">Tampil di layar awal kiosk &amp; halaman QR pengunjung.</p></div></div>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
  <label class="sm:col-span-2 font-bold text-sm">Nama kegiatan <span class="text-maroon-700">*</span>
    <input name="name" value="{{ $v('name') }}" required maxlength="120" placeholder="contoh: Expo Capstone Project 2027" class="{{ $F }}">
    <span class="block text-xs font-medium opacity-60 mt-1">Judul besar di kiosk dan di halaman foto pengunjung ("Fotomu di …").</span></label>
  <label class="font-bold text-sm">Kategori <span class="text-maroon-700">*</span>
    <select name="event_category_id" required class="{{ $F }}">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected($c->id == $v('event_category_id'))>{{ $c->name }}</option>@endforeach</select>
    <span class="block text-xs font-medium opacity-60 mt-1">Untuk mengelompokkan kegiatan. Tambah kategori di halaman Kegiatan.</span></label>
  <label class="font-bold text-sm">Tanggal
    <input name="date_text" value="{{ $v('date_text') }}" maxlength="120" placeholder="contoh: Sabtu, 10 Jan 2027" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Tagline / sapaan
    <input name="tagline" value="{{ $v('tagline') }}" maxlength="120" placeholder="contoh: see you soon, maba 2027!" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Lokasi
    <input name="location" value="{{ $v('location') }}" maxlength="120" placeholder="contoh: Gedung Bangkit, Telkom University" class="{{ $F }}"></label>
  <label class="font-bold text-sm">Hashtag
    <input name="hashtag" value="{{ $v('hashtag') }}" maxlength="60" placeholder="contoh: #DigitalAccounting" class="{{ $F }}">
    <span class="block text-xs font-medium opacity-60 mt-1">Ditampilkan di halaman QR, ajakan untuk upload ke medsos.</span></label>
  <div class="font-bold text-sm">Warna penanda <span class="font-medium opacity-60">(hanya di admin)</span>
    @include('admin.partials.color-picker', ['name' => 'accent_color', 'value' => $event?->accent_color ?? $event?->category?->accent_color])</div>
  <label class="sm:col-span-2 font-bold text-sm">Banner <span class="font-medium opacity-60">(opsional · PNG/JPG/WebP maks 3 MB · tampil di layar awal kiosk)</span>
    @if ($event?->banner_path)<img src="{{ asset('media/'.$event->banner_path) }}" class="mt-2 max-h-24 rounded-lg border-2 border-maroon-950">@endif
    <input type="file" name="banner" accept="image/png,image/jpeg,image/webp" class="mt-2 block max-w-full font-medium text-sm"></label>
</fieldset>
</div></section>
<section class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-4 lg:gap-8 py-6 first:pt-0 border-b-2 border-dashed border-maroon-950/15 last:border-0">
  <div class="flex lg:block items-start gap-3"><span class="grid place-items-center w-10 h-10 rounded-full bg-maroon-800 text-cream font-black border-[3px] border-maroon-950 shrink-0">2</span>
    <div class="lg:mt-3"><h3 class="font-black text-lg">Aturan foto</h3><p class="text-xs font-medium opacity-60 mt-1">Kosongkan = ikut Pengaturan Sesi ({{ \App\Models\Setting::get('countdown_seconds') }} dtk, +{{ \App\Models\Setting::get('extra_takes') }} take, {{ \App\Models\Setting::get('max_retakes') }}x retake).</p></div></div>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  @foreach (['countdown_seconds' => ['Countdown per jepret (detik)', 1, 30], 'extra_takes' => ['Take tambahan', 0, 4], 'max_retakes' => ['Maksimal retake', 0, 10]] as $k => [$l, $min, $max])
    <label class="font-bold text-sm">{{ $l }}<input type="number" min="{{ $min }}" max="{{ $max }}" name="{{ $k }}" value="{{ $v($k) }}" placeholder="ikut pengaturan" class="{{ $F }}"><span class="block text-xs font-medium opacity-60 mt-1">{{ $min }}–{{ $max }}</span></label>
  @endforeach
  <label class="sm:col-span-3 font-bold text-sm flex items-center gap-3"><input type="hidden" name="live_enabled" value="0"><input type="checkbox" name="live_enabled" value="1" @checked($event ? $event->live_enabled : true) class="w-6 h-6 accent-maroon-800"> Live Photo &amp; GIF <span class="font-medium opacity-60">— video bergerak di halaman QR</span></label>
</div></section>
