{{-- Pilihan warna penanda (selain merah, serasi dengan latar maroon/krem). $name, $value --}}
@php
$palette = ['#f4b740' => 'Mustard', '#e07a2f' => 'Oranye', '#e48989' => 'Pink', '#7b3f61' => 'Plum', '#4f5d7a' => 'Biru slate', '#1f3a5f' => 'Navy', '#2a7f7a' => 'Teal', '#8a5a3c' => 'Cokelat', '#6b6b6b' => 'Abu'];
$cur = strtolower(old($name, $value ?? '#f4b740'));
if (! isset($palette[$cur])) { $cur = '#f4b740'; }
@endphp
<div class="flex flex-wrap gap-2 mt-1" role="radiogroup">
  @foreach ($palette as $hex => $label)
    <label class="cursor-pointer" title="{{ $label }}">
      <input type="radio" name="{{ $name }}" value="{{ $hex }}" class="peer sr-only" @checked($cur === $hex)>
      <span class="block w-9 h-9 rounded-full border-[3px] border-maroon-950/30 peer-checked:border-maroon-950 peer-checked:ring-4 peer-checked:ring-maroon-950/20 peer-focus-visible:ring-4" style="background:{{ $hex }}"></span>
      <span class="sr-only">{{ $label }}</span>
    </label>
  @endforeach
</div>
