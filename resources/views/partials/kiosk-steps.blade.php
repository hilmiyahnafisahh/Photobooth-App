{{-- Penanda langkah, dipasang di dalam kartu tiap layar --}}
  
  <nav class="mb-3 lg:mb-4 flex justify-center" aria-label="Langkah">
    <ol class="flex items-center gap-1 sm:gap-2 bg-cream border-2 border-maroon-950/20 rounded-full px-2 sm:px-3 py-1.5 text-[11px] sm:text-sm font-bold">
      <template x-for="(t,i) in ['Nama','Frame','Foto','Edit','QR']" :key="i">
        <li class="flex items-center gap-1 sm:gap-2">
          <span x-show="i" class="w-3 sm:w-6 h-[3px] rounded" :class="i <= ({name:0,frames:1,guide:2,shoot:2,review:3}[screen] ?? 0) ? 'bg-maroon-950' : 'bg-maroon-950/20'"></span>
          <span class="rounded-full border-2 px-2 sm:px-3 py-0.5 whitespace-nowrap"
                :class="i < ({name:0,frames:1,guide:2,shoot:2,review:3}[screen] ?? 0) ? 'bg-maroon-950 text-cream border-maroon-950' : (i === ({name:0,frames:1,guide:2,shoot:2,review:3}[screen] ?? 0) ? 'bg-mustard border-maroon-950' : 'border-maroon-950/25 text-maroon-950/40')"
                x-text="(i < ({name:0,frames:1,guide:2,shoot:2,review:3}[screen] ?? 0) ? '✓ ' : (i+1)+' ') + t"></span>
        </li>
      </template>
    </ol>
  </nav>
