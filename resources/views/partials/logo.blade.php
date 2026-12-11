{{-- Logo prodi: taruh file di public/images/logo-prodi.png --}}
<div class="flex items-center gap-3 {{ $class ?? '' }}">
  @if (file_exists(public_path('images/logo-prodi.png')))
    <img src="{{ asset('images/logo-prodi.png') }}" alt="Logo D3 Sistem Informasi Akuntansi" class="h-12 w-auto">
  @else
    <div class="h-12 w-12 rounded-2xl bg-maroon-800 border-[3px] border-maroon-950 grid place-items-center text-cream font-black text-[11px] leading-none text-center">D3<br>SIA</div>
  @endif
  <div class="leading-tight">
    <div class="font-black tracking-widest text-xs uppercase">Digital Accounting</div>
    <div class="text-[11px] opacity-70">Telkom University</div>
  </div>
</div>
