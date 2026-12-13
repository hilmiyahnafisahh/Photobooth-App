<div class="rounded-2xl border-[3px] border-maroon-950 bg-white shadow-popsm p-3 {{ $f->is_active ? '' : 'opacity-50' }}">
  <img src="{{ asset($f->thumbnail_path) }}" class="w-full rounded-lg bg-white border-2 border-maroon-950" loading="lazy">
  <div class="mt-2 font-bold text-sm">{{ $f->name }}</div>
  <div class="text-xs opacity-60">{{ $f->slotCount() }} slot foto</div>
  <a href="{{ route('admin.frames.edit', $f) }}" class="mt-2 btn bg-white !shadow-popsm w-full text-sm py-1 block text-center">@include('partials.icon', ['n' => 'edit']) Edit</a>
  <form method="POST" action="{{ route('admin.frames.toggle', $f) }}" class="mt-2">@csrf @method('PATCH')
    <button class="btn !shadow-popsm w-full text-sm py-1 {{ $f->is_active ? 'bg-white' : 'bg-lime' }}">{{ $f->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
    <p class="mt-1 text-[10px] leading-tight opacity-60">Berlaku di semua kegiatan</p>
  </form>
</div>
