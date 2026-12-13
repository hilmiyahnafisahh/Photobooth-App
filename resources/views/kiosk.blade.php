<!DOCTYPE html>
<html lang="id">
<head>
@include('partials.head')
<title>EventBooth · {{ $payload['event']['name'] ?? 'D3 Digital Accounting' }}</title>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-maroon-800 text-maroon-950 font-sans min-h-screen [@media(min-width:1024px)_and_(min-height:800px)]:overflow-hidden select-none" x-data="booth()" x-init="init()" @pointerdown="poke()" @keydown="poke()">

<!-- background -->
<div class="fixed inset-0 dots opacity-30 pointer-events-none"></div>
<div class="fixed top-0 inset-x-0 h-7 checker opacity-90"></div>
<div class="fixed bottom-0 inset-x-0 h-7 checker opacity-90"></div>

<!-- timer sesi: tampil sejak isi nama, reset tiap layar disentuh -->
<div x-show="screen!=='start' && screen!=='result' && phase==='idle' && !busy && idleLeft>0" x-cloak
     class="fixed z-50 top-1 left-1/2 -translate-x-1/2 max-w-[95vw] whitespace-nowrap flex items-center gap-2 rounded-full border-[3px] border-maroon-950 px-3 lg:px-4 py-1 font-black text-sm lg:text-base shadow-popsm transition-colors"
     :class="idleLeft<=15 ? 'bg-maroon-700 text-cream animate-pulse' : 'bg-cream text-maroon-950'"
     :title="'Sentuh layar untuk menambah waktu'">
  @include('partials.icon', ['n' => 'clock'])
  <span x-text="Math.floor(idleLeft/60)+':'+String(idleLeft%60).padStart(2,'0')"></span>
  <span class="hidden sm:inline font-semibold text-xs" x-text="idleLeft<=15 ? 'sentuh layar agar tidak kembali ke awal' : 'sebelum kembali ke awal'"></span>
</div>

<div class="relative z-10 min-h-screen [@media(min-width:1024px)_and_(min-height:800px)]:h-screen p-3 pt-10 pb-12 sm:p-6 sm:pt-12 lg:p-10 lg:pt-14 lg:pb-14 flex flex-col">



  <!-- ============ START ============ -->
  <section x-show="screen==='start'" x-cloak class="flex-1 grid lg:grid-cols-[1.2fr_1fr] gap-4 lg:gap-8">
    <div class="panel bg-cream p-5 sm:p-8 lg:p-10 flex flex-col relative overflow-hidden min-h-[55vh] lg:min-h-0">
      @include('partials.logo')
      <div class="relative z-10 flex-1 flex flex-col justify-center">
        <template x-if="event">
          <div>
            <div class="flex flex-wrap items-center gap-3">
              <div class="inline-block -rotate-3 bg-lime border-[3px] border-maroon-950 rounded-2xl px-4 lg:px-5 py-1 font-script text-3xl lg:text-4xl shadow-popsm">Welcome</div>
              <span x-show="event.category" class="whitespace-nowrap rounded-full border-[3px] border-maroon-950 px-3 lg:px-4 py-1 text-sm lg:text-base font-bold text-cream bg-maroon-700" x-text="event.category"></span>
            </div>
            <img x-show="event.banner" :src="event.banner" class="mt-5 max-h-40 rounded-2xl border-[3px] border-maroon-950">
            <h1 class="mt-5 font-black leading-[.92] tracking-tight uppercase break-words text-maroon-700" :class="event.name.length > 28 ? 'text-4xl sm:text-5xl xl:text-6xl' : 'text-5xl sm:text-6xl xl:text-8xl'" x-text="event.name"></h1>
            <p class="mt-4 text-base sm:text-xl font-semibold"><span x-text="[event.date_text, event.location].filter(Boolean).join(' · ')"></span>
              <span x-show="event.tagline" class="font-script text-maroon-700" x-text="'· ' + event.tagline"></span></p>
            <p x-show="event.hashtag" class="mt-2 font-mono font-bold" x-text="event.hashtag"></p>
          </div>
        </template>
        <template x-if="!event">
          <div><h1 class="text-4xl sm:text-6xl font-black leading-tight">Booth belum dibuka</h1>
            <p class="mt-4 text-xl font-semibold">Admin belum mengaktifkan kegiatan. Buka menu Admin → Kegiatan lalu klik <b>Aktifkan</b>.</p></div>
        </template>
      </div>
      <div class="hidden sm:block absolute -right-16 -bottom-16 w-48 h-48 rounded-full bg-blush border-[3px] border-maroon-950 z-0"></div>
      <div class="hidden sm:block absolute z-10 right-6 bottom-6 font-mono text-sm rotate-[-8deg] bg-white border-2 border-maroon-950 rounded-lg px-3 py-1">debit = kredit ✓</div>
    </div>
    <div class="panel p-6 lg:p-8 flex flex-col items-center justify-center text-center overflow-hidden">
      <h2 class="mb-4 lg:mb-6 text-2xl lg:text-3xl font-black tracking-tight">Abadikan momen seru bareng teman! </h2>
      <!-- etalase frame kegiatan -->
      <div class="relative w-full h-56 sm:h-64 lg:h-auto lg:flex-1 lg:min-h-[14rem] max-h-[26rem]">
        <template x-for="(fr,i) in frames.slice(0,3)" :key="fr.id">
          <img :src="fr.thumb" alt="" class="absolute top-1/2 left-1/2 h-[88%] w-auto rounded-xl border-[3px] border-maroon-950 bg-white shadow-pop transition"
               :style="`transform:translate(-50%,-50%) translateX(${[0,-62,62][i]}%) rotate(${[0,-9,9][i]}deg) scale(${i?0.86:1});z-index:${3-i}`">
        </template>
        <div x-show="!frames.length" class="absolute inset-0 grid place-items-center text-maroon-700">@include('partials.icon', ['n' => 'camera', 'size' => 'w-20 h-20'])</div>
      </div>
      <div class="mt-6 flex flex-wrap justify-center gap-2 text-sm font-bold">
        <span class="rounded-full border-[3px] border-maroon-950 bg-lime px-3 py-1" x-text="frames.length + ' pilihan frame'"></span>
        <span x-show="settings.live_enabled" class="rounded-full border-[3px] border-maroon-950 bg-white px-3 py-1">Live Photo &amp; GIF</span>
        <span class="rounded-full border-[3px] border-maroon-950 bg-white px-3 py-1">Ambil via QR</span>
      </div>
      <button class="btn mt-6 bg-maroon-700 text-cream text-xl lg:text-2xl px-10 lg:px-12 py-4 lg:py-5" :disabled="!event || !frames.length" @click="screen='name'; $nextTick(() => $refs.name.focus())">Mulai Foto →</button>
    </div>
  </section>

  <!-- ============ ISI NAMA ============ -->
  <section x-show="screen==='name'" x-cloak class="flex-1 panel p-4 sm:p-6 lg:p-10 flex flex-col min-h-0">
    @include('partials.kiosk-steps')
    <header class="flex flex-wrap items-center justify-between gap-3">
      <button class="btn bg-white w-11 h-11 lg:w-14 lg:h-14 !p-0 text-xl lg:text-2xl" @click="screen='start'">←</button>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-maroon-700 tracking-tight">KENALAN DULU, YUK!</h2>
      <span class="w-14"></span>
    </header>
    <form class="flex-1 flex flex-col items-center justify-center text-center" @submit.prevent="submitName()">
      <div class="-rotate-3 bg-lime border-[3px] border-maroon-950 rounded-2xl px-5 py-1 font-script text-3xl shadow-popsm">Hai!</div>
      <label for="visitor" class="mt-6 text-2xl font-black">Siapa namamu?</label>
      <p class="mt-1 font-medium opacity-70">Nama akan tampil di halaman download fotomu (QR).</p>
      <input id="visitor" x-ref="name" x-model="visitorName" maxlength="60" autocomplete="off" placeholder="contoh: Budi &amp; Teman-teman"
             class="mt-6 w-full max-w-2xl text-center text-2xl sm:text-4xl font-black rounded-3xl border-[3px] border-maroon-950 bg-cream px-6 py-5 shadow-pop focus:outline-none focus:ring-4 focus:ring-lime">
      <p x-show="nameError" class="mt-3 font-semibold text-maroon-700" x-text="nameError"></p>
      <button class="btn mt-8 bg-maroon-700 text-cream text-xl lg:text-2xl px-10 lg:px-14 py-4 lg:py-5" :disabled="visitorName.trim().length < 2">Lanjut →</button>
    </form>
  </section>

  <!-- ============ PILIH FRAME ============ -->
  <section x-show="screen==='frames'" x-cloak class="flex-1 panel p-4 sm:p-6 lg:p-8 flex flex-col min-h-0">
    @include('partials.kiosk-steps')
    <header class="flex flex-wrap items-center justify-between gap-3 lg:gap-6">
      <button class="btn bg-white w-11 h-11 lg:w-14 lg:h-14 !p-0 text-xl lg:text-2xl" @click="screen='name'">←</button>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-maroon-700 tracking-tight">PILIH FRAME <span class="text-maroon-950 text-2xl align-middle" x-text="'· ' + visitorName.trim()"></span></h2>
      <div class="flex flex-wrap gap-2">
        <template x-for="f in ['all',4,6,8]">
          <button class="btn !shadow-popsm px-3 lg:px-5 py-1.5 lg:py-2 text-sm lg:text-base" :class="filter===f?'bg-maroon-950 text-cream':'bg-white'" @click="filter=f" x-text="f==='all'?'Semua':f+' foto'"></button>
        </template>
      </div>
    </header>
    <div class="mt-4 lg:mt-6 flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-[1fr_340px] lg:grid-rows-[minmax(0,1fr)] gap-4 lg:gap-8">
      <div class="lg:min-h-0 lg:overflow-y-auto lg:pr-4 pb-4 grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-5 lg:gap-8 content-start">
        <template x-for="fr in frames.filter(f=>filter==='all'||f.count===filter)" :key="fr.id">
          <button @click="frame=fr" class="relative rounded-2xl lg:rounded-3xl border-[3px] border-maroon-950 bg-blush p-2 sm:p-4 transition hover:-translate-y-1 text-left"
                  :class="frame?.id===fr.id ? 'ring-4 ring-mustard shadow-pop -translate-y-1' : 'shadow-popsm'">
            <img :src="fr.thumb" class="w-full rounded-xl bg-white border-2 border-maroon-950/20">
            <span class="absolute top-3 right-3 sm:top-6 sm:right-6 bg-maroon-950 text-cream text-xs sm:text-sm font-bold rounded-full px-2 sm:px-3 py-1" x-text="fr.count+' foto'"></span>
            <span x-show="frame?.id===fr.id" class="absolute top-6 left-6 bg-lime border-2 border-maroon-950 rounded-full w-9 h-9 grid place-items-center font-black">✓</span>
            <div class="mt-2 sm:mt-3 font-bold text-sm sm:text-lg leading-tight" x-text="fr.name"></div>
          </button>
        </template>
      </div>
      <aside class="sticky bottom-2 lg:static lg:min-h-0 rounded-3xl bg-cream border-[3px] border-maroon-950 p-4 lg:p-6 flex flex-col shadow-pop lg:shadow-none">
        <div class="hidden lg:block font-black tracking-widest text-sm">FRAME TERPILIH</div>
        <div class="hidden lg:flex flex-1 min-h-0 items-center justify-center mt-4">
          <template x-if="frame"><img :src="frame.thumb" class="max-h-full max-w-full object-contain rounded-xl border-[3px] border-maroon-950 shadow-pop bg-white"></template>
          <template x-if="!frame"><div class="text-center opacity-50 font-semibold">Ketuk salah satu frame</div></template>
        </div>
        <div class="lg:mt-4 font-bold text-center text-sm lg:text-base" x-text="frame ? frame.name + ' · ' + takeCount(frame) + ' take' : ''"></div>
        <button class="btn mt-3 lg:mt-4 bg-maroon-700 text-cream text-lg lg:text-xl py-3 lg:py-4" :disabled="!frame || busy" @click="startSession()">Lanjut →</button>
      </aside>
    </div>
  </section>

  <!-- ============ INSTRUKSI ============ -->
  <section x-show="screen==='guide'" x-cloak class="flex-1 panel p-4 sm:p-6 lg:p-10 flex flex-col min-h-0">
    @include('partials.kiosk-steps')
    <header class="flex flex-wrap items-center justify-between gap-3">
      <button class="btn bg-white w-11 h-11 lg:w-14 lg:h-14 !p-0 text-xl lg:text-2xl" @click="screen='frames'">←</button>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-maroon-700 tracking-tight">SEBELUM MULAI</h2>
      <span class="bg-cream border-[3px] border-maroon-950 rounded-full px-5 py-2 font-bold inline-flex items-center gap-2">@include('partials.icon', ['n' => 'camera']) <span x-text="frame?.name"></span></span>
    </header>
    <div class="mt-6 lg:mt-8 flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-6 lg:gap-10 items-center">
      <ol class="grid grid-cols-1 sm:grid-cols-2 gap-3 lg:gap-6">
        <template x-for="(g,i) in guideSteps()" :key="i">
          <li class="rounded-3xl bg-cream border-[3px] border-maroon-950 shadow-popsm p-4 lg:p-6 flex gap-4">
            <span class="shrink-0 w-12 h-12 rounded-full bg-maroon-700 text-cream border-[3px] border-maroon-950 grid place-items-center text-xl font-black" x-text="i+1"></span>
            <div><div class="text-xl font-black" x-text="g[0]"></div><p class="mt-1 font-medium opacity-75" x-text="g[1]"></p></div>
          </li>
        </template>
      </ol>
      <div class="text-center">
        <div class="hidden lg:block text-7xl text-maroon-700">@include('partials.icon', ['n' => 'camera', 'size' => 'w-20 h-20'])</div>
        <p class="mt-4 font-bold text-lg">Sudah siap? Rapikan posisi, lalu tekan mulai.</p>
        <button class="btn mt-4 lg:mt-6 w-full bg-maroon-700 text-cream text-xl lg:text-2xl py-4 lg:py-5" :disabled="busy" @click="beginShoot()">Mulai</button>
      </div>
    </div>
  </section>

  <!-- ============ FOTO ============ -->
  <section x-show="screen==='shoot'" x-cloak class="flex-1 panel p-4 sm:p-6 lg:p-8 flex flex-col min-h-0">
    @include('partials.kiosk-steps')
    <header class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-maroon-700 tracking-tight">TAKE PHOTOS</h2>
      <div class="flex flex-wrap gap-2 lg:gap-3 font-bold text-sm lg:text-base">
        <span class="bg-cream border-[3px] border-maroon-950 rounded-full px-5 py-2 inline-flex items-center gap-2">@include('partials.icon', ['n' => 'camera']) <span x-text="frame?.name"></span></span>
        <span class="bg-lime border-[3px] border-maroon-950 rounded-full px-5 py-2">Sisa retake: <span x-text="state.retake_left"></span></span>
      </div>
    </header>
    <div class="mt-4 lg:mt-6 flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-[300px_1fr_300px] gap-4 lg:gap-8 content-start lg:content-stretch">
      <div class="flex flex-col min-h-0">
        <div class="font-black">FOTO KAMU (<span x-text="filled()"></span>/<span x-text="state.total_takes"></span>)</div>
        <div class="mt-3 grid grid-cols-5 sm:grid-cols-6 lg:grid-cols-2 gap-2 lg:gap-3 lg:overflow-y-auto content-start">
          <template x-for="(p,i) in shots" :key="i">
            <div class="aspect-[4/3] rounded-xl border-[3px] border-maroon-950 bg-blush overflow-hidden grid place-items-center font-black text-maroon-700"
                 :class="current===i && phase!=='idle' ? 'ring-4 ring-lime' : ''">
              <template x-if="p"><img :src="p" class="w-full h-full object-cover"></template>
              <template x-if="!p"><span x-text="i+1"></span></template>
            </div>
          </template>
        </div>
      </div>
      <div class="order-first lg:order-none relative rounded-3xl border-[3px] border-maroon-950 bg-maroon-950 overflow-hidden grid place-items-center aspect-[4/3] lg:aspect-auto">
        <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover -scale-x-100" :style="filterCss()"></video>
        <div x-show="camError" class="absolute inset-0 grid place-items-center text-cream text-center p-10 font-semibold" x-text="camError"></div>
        <div x-show="phase==='count'" class="absolute inset-0 grid place-items-center pointer-events-none">
          <div class="w-28 h-28 lg:w-48 lg:h-48 rounded-full bg-cream/85 border-[6px] border-maroon-950 grid place-items-center text-6xl lg:text-8xl font-black" x-text="count"></div>
        </div>
        <div x-show="flash" class="absolute inset-0 bg-white"></div>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-cream border-[3px] border-maroon-950 rounded-full px-6 py-2 font-black"
             x-text="phase==='idle' ? 'Siap?' : 'Take ' + (current+1) + ' / ' + state.total_takes"></div>
      </div>
      <div class="hidden lg:flex flex-col justify-center gap-5 text-center">
        <div class="font-black text-2xl">SMILE, YOU'RE<br>ON CAMERA!</div>
        <p class="font-medium opacity-70">Kamera jepret otomatis setelah hitungan <span x-text="state.countdown_seconds"></span> detik. Tunjukkan gaya terbaikmu!</p>
        
      </div>
    </div>
  </section>

  <!-- ============ EDIT ============ -->
  <section x-show="screen==='review'" x-cloak class="flex-1 panel p-4 sm:p-6 lg:p-8 flex flex-col min-h-0">
    @include('partials.kiosk-steps')
    <div class="flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-[minmax(200px,1fr)_minmax(0,calc((100vh-13rem)*2/3))_290px] xl:grid-cols-[1fr_minmax(0,calc((100vh-13rem)*2/3))_340px] lg:grid-rows-[minmax(0,1fr)] gap-4 lg:gap-6">
      <!-- strip 8 foto -->
      <div class="flex flex-col min-h-0">
        <h2 class="text-2xl lg:text-3xl font-black text-maroon-700 tracking-tight leading-none">ATUR FOTO DI FRAME</h2>
        <div class="mt-3 flex items-center justify-between gap-2"><div class="font-black tracking-widest text-sm">FOTO KAMU (<span x-text="shots.length"></span>)</div><span class="bg-mustard border-[3px] border-maroon-950 rounded-full px-3 py-1 font-bold text-sm whitespace-nowrap">Sisa retake: <span x-text="state.retake_left"></span>/<span x-text="settings.max_retakes"></span></span></div>
        <p class="text-sm opacity-60">Ketuk foto untuk memasukkan ke slot yang dipilih</p>
        <div class="mt-3 grid grid-cols-3 sm:grid-cols-5 lg:grid-cols-2 xl:grid-cols-3 gap-2 lg:gap-3 lg:overflow-y-auto lg:pr-2 content-start min-h-0">
          <template x-for="(p,i) in shots" :key="i">
            <div class="relative">
              <button class="block w-full aspect-[4/3] rounded-xl border-[3px] overflow-hidden"
                      :class="layout[sel]?.shot===i ? 'border-lime ring-4 ring-lime' : 'border-maroon-950'" @click="assign(i)">
                <img :src="p" class="w-full h-full object-cover">
              </button>
              <span class="absolute top-1 left-1 bg-maroon-950 text-cream text-xs font-bold rounded-full px-2" x-text="i+1"></span>
              <template x-for="si in usedIn(i)"><span class="absolute bottom-1 left-1 bg-lime border-2 border-maroon-950 text-xs font-black rounded-full px-2 mr-1" x-text="'slot '+(si+1)"></span></template>
              <button class="absolute top-1 right-1 bg-cream border-2 border-maroon-950 rounded-full w-8 h-8 font-black text-sm" title="Ulangi foto ini"
                      :disabled="state.retake_left<=0 || busy" :class="state.retake_left<=0 ? 'opacity-30' : ''" @click.stop="retake(i)">@include('partials.icon', ['n' => 'retake', 'size' => 'w-4 h-4'])</button>
            </div>
          </template>
        </div>
      </div>
      <!-- canvas -->
      <div class="order-first lg:order-none flex flex-col items-center gap-2 min-h-0 bg-cream rounded-3xl border-[3px] border-maroon-950 p-3 overflow-hidden">
        <div class="flex gap-2 shrink-0">
          <template x-for="m in (settings.live_enabled ? [['photo','Foto'],['live','Live'],['gif','GIF']] : [['photo','Foto']])" :key="m[0]">
            <button class="btn !shadow-popsm px-4 py-1 text-sm" :class="previewMode===m[0]?'bg-maroon-950 text-cream':'bg-white'" @click="setPreview(m[0])" x-text="m[1]"></button>
          </template>
        </div>
        <canvas x-ref="preview" width="1200" height="1800" class="h-[60vh] lg:h-auto lg:w-full lg:flex-1 lg:min-h-0 aspect-[2/3] w-auto max-w-full object-contain rounded-xl shadow-pop touch-none cursor-grab"
                @pointerdown="dragStart($event)" @pointermove="dragMove($event)" @pointerup="drag=null" @pointerleave="drag=null"
                @wheel.prevent="setZoom(layout[sel].zoom - $event.deltaY/800)"></canvas>
        <p class="shrink-0 text-xs font-semibold opacity-70 text-center" x-text="previewMode==='photo' ? 'Tap foto di frame untuk ganti slot · seret untuk geser' : 'Pratinjau ' + (previewMode==='live' ? 'Live Photo' : 'GIF') + ' · tekan Foto untuk kembali mengatur'"></p>
      </div>
      <!-- kontrol -->
      <aside class="flex flex-col gap-4 min-h-0">
        <div class="rounded-3xl bg-cream border-[3px] border-maroon-950 p-4 lg:p-5">
          <div class="flex justify-between font-black text-sm tracking-widest"><span>ZOOM</span><span x-text="Math.round((layout[sel]?.zoom||1)*100)+'%'"></span></div>
          <div class="mt-3 flex items-center gap-3">
            <button class="btn bg-white w-11 h-11 !p-0 text-xl" @click="setZoom(layout[sel].zoom-0.1)">−</button>
            <input type="range" min="1" max="3" step="0.01" class="flex-1 accent-maroon-800" :value="layout[sel]?.zoom" @input="setZoom(+$event.target.value)">
            <button class="btn bg-white w-11 h-11 !p-0 text-xl" @click="setZoom(layout[sel].zoom+0.1)">+</button>
          </div>
        </div>
        <div>
          <div class="font-black tracking-widest text-sm">EFEK FOTO</div>
          <div class="mt-3 grid grid-cols-3 gap-2">
            <template x-for="f in filters">
              <button class="btn !shadow-popsm py-2" :class="fx===f.id?'bg-maroon-950 text-cream':'bg-white'" @click="stopLive(); fx=f.id; compose()" x-text="f.label"></button>
            </template>
          </div>
        </div>
        <div class="mt-auto">
          <p x-show="error" class="mb-3 text-sm font-semibold text-maroon-700" x-text="error"></p>
          <button class="btn w-full bg-maroon-700 text-cream text-xl py-4" :disabled="busy" @click="finish()"><span x-text="busy?(busyText||'Menyimpan…'):'Selesai & Cetak →'"></span></button>
        </div>
      </aside>
    </div>
  </section>

  <!-- ============ HASIL ============ -->
  <section x-show="screen==='result'" x-cloak class="flex-1 grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-8 min-h-0">
    <div class="panel bg-cream p-4 lg:p-6 flex flex-col items-center justify-center gap-4 min-h-0">
      <div x-show="gifUrl || liveUrl" class="flex gap-2">
        <button class="btn !shadow-popsm px-5 py-1" :class="view==='photo'?'bg-maroon-950 text-cream':'bg-white'" @click="view='photo'">Foto</button>
        <button x-show="liveUrl" class="btn !shadow-popsm px-5 py-1" :class="view==='live'?'bg-maroon-950 text-cream':'bg-white'" @click="view='live'">Live</button>
        <button x-show="gifUrl" class="btn !shadow-popsm px-5 py-1" :class="view==='gif'?'bg-maroon-950 text-cream':'bg-white'" @click="view='gif'">GIF</button>
      </div>
      <img x-show="view!=='live'" :src="view==='gif' ? gifUrl : finalUrl" class="max-h-[60vh] lg:max-h-[68vh] max-w-full rounded-xl border-[3px] border-maroon-950 shadow-pop">
      <video x-show="view==='live'" :src="liveUrl" autoplay muted loop playsinline class="max-h-[60vh] lg:max-h-[68vh] max-w-full rounded-xl border-[3px] border-maroon-950 shadow-pop"></video>
    </div>
    <div class="panel p-6 lg:p-10 flex flex-col items-center justify-center text-center">
      <div class="-rotate-3 bg-lime border-[3px] border-maroon-950 rounded-2xl px-6 py-1 font-script text-3xl lg:text-4xl shadow-popsm">Yaay!</div>
      <h2 class="mt-5 text-2xl lg:text-4xl font-black">SCAN QR CODE</h2>
      <p class="font-bold text-xl text-maroon-700" x-text="'Hai, ' + visitorName + '!'"></p>
      <p class="mt-1 font-medium opacity-70">Scan pakai HP untuk download fotomu</p>
      <p class="mt-1 text-sm font-bold text-maroon-700">QR khusus sesi ini · berlaku sampai <span x-text="expiresAt"></span></p>
      <div class="relative mt-6 p-4 bg-white rounded-2xl border-[3px] border-maroon-950 shadow-pop"><div x-ref="qr"></div>
        <span x-show="qrDummy" class="absolute -top-4 -right-4 rotate-6 bg-lime border-[3px] border-maroon-950 rounded-full px-3 py-1 text-sm font-black">QR DEMO</span></div>
      <div class="mt-6 lg:mt-8 flex flex-wrap justify-center gap-3 lg:gap-4">
        <button class="btn bg-white px-6 lg:px-8 py-3 lg:py-4 text-lg" @click="printFinal()">@include('partials.icon', ['n' => 'printer']) Cetak</button>
        <button class="btn bg-maroon-700 text-cream px-6 lg:px-8 py-3 lg:py-4 text-lg" @click="reset()">Selesai ✓</button>
      </div>
      <p class="mt-6 text-sm opacity-60">Kembali ke awal otomatis dalam <span x-text="idleLeft"></span> detik</p>
    </div>
  </section>

  <!-- footer -->
  <div class="absolute bottom-3 right-4 lg:bottom-9 lg:right-10 text-cream/80 text-xs font-semibold flex gap-4 items-center">
    <span>{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="underline">Keluar</button></form>
  </div>
</div>

<script>
const BURSTS = {}; // potongan gerakan per jepretan (tidak reaktif, biar ringan)
function booth() {
  return {
    event: @json($payload['event']), frames: @json($payload['frames']), settings: @json($payload['rules']), version: @json($payload['version']),
    screen: 'start', filter: 'all', frame: null, state: {}, shots: [], current: 0,
    phase: 'idle', count: 0, flash: false, busy: false, error: '', camError: '',
    visitorName: '', nameError: '', fx: 'normal', finalUrl: '', expiresAt: '', qrDummy: false, gifUrl: '', liveUrl: '', view: 'photo', livePlaying: false, previewMode: 'photo', busyText: '', layout: [], sel: 0, drag: null, imgCache: {}, raf: 0, idleLeft: 0, idleTimer: null, stream: null,
    filters: [{id:'normal',label:'Normal',css:'none'},{id:'bw',label:'B&W',css:'grayscale(1) contrast(1.1)'},{id:'warm',label:'Warm',css:'sepia(.35) saturate(1.3)'}],
    csrf: document.querySelector('meta[name=csrf-token]').content,

    init() {
      setInterval(() => this.tickIdle(), 1000);
      setInterval(() => this.syncEvent(), 30000);
      this.poke();
    },
    // ganti kegiatan otomatis, hanya saat kiosk di layar awal (sesi berjalan tidak terganggu)
    async syncEvent() {
      if (this.screen !== 'start' || this.busy) return;
      try {
        const r = await fetch('/kiosk/active-event', { headers: { Accept: 'application/json' } });
        if (!r.ok) return;
        const p = await r.json();
        if (p.version === this.version || this.screen !== 'start') return;
        Object.assign(this, { event: p.event, frames: p.frames, settings: p.rules, version: p.version, filter: 'all' });
        document.title = 'Photobooth · ' + (p.event?.name || 'D3 Digital Accounting');
      } catch {}
    },
    poke() { this.idleLeft = this.settings.idle_timeout; },
    tickIdle() {
      if (this.screen === 'start' || this.phase !== 'idle' || this.busy) return;
      if (--this.idleLeft <= 0) this.reset();
    },
    takeCount(f) { return f.takes; },
    filled() { return this.shots.filter(Boolean).length; },
    filterCss() { return 'filter:' + this.filters.find(f => f.id === this.fx).css; },

    async api(url, body) {
      const r = await fetch(url, { method: 'POST', body, headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' } });
      const j = await r.json().catch(() => ({}));
      if (r.status === 419 || r.status === 401) { alert('Sesi login kiosk habis. Halaman akan dimuat ulang.'); location.reload(); throw new Error('Memuat ulang…'); }
      if (r.status === 429) throw new Error('Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.');
      if (!r.ok) throw new Error(Object.values(j.errors || {})[0]?.[0] || j.message || 'Terjadi kesalahan');
      return j;
    },

    async startSession() {
      this.busy = true; this.error = '';
      try {
        const fd = new FormData(); fd.append('frame_id', this.frame.id); fd.append('visitor_name', this.visitorName.trim());
        this.state = await this.api('{{ route('kiosk.start') }}', fd);
        this.shots = Array(this.state.total_takes).fill(null);
        this.current = 0; this.phase = 'idle'; this.screen = 'guide';
      } catch (e) {
        if (/nama/i.test(e.message)) { this.nameError = e.message; this.screen = 'name'; } else alert(e.message);
      } finally { this.busy = false; }
    },

    submitName() {
      const n = this.visitorName.trim().replace(/\s+/g, ' ');
      if (n.length < 2) { this.nameError = 'Nama minimal 2 huruf.'; return; }
      if (!/^[\p{L}\p{N} .,'&-]+$/u.test(n)) { this.nameError = "Nama hanya boleh huruf, angka, spasi, dan tanda . , ' & -"; return; }
      this.visitorName = n; this.nameError = ''; this.screen = 'frames';
    },

    guideSteps() {
      const n = this.state.total_takes || (this.frame ? this.frame.takes : this.settings.extra_takes), c = this.state.countdown_seconds || this.settings.countdown_seconds;
      return [
        ['Lihat ke kamera', 'Berdiri di depan layar, pastikan semua wajah masuk ke dalam kotak preview.'],
        [`${n}x jepret otomatis`, `Setiap foto ada hitung mundur ${c} detik. Ganti gaya di setiap jepretan!`],
        [`Retake ${this.state.retake_left ?? this.settings.max_retakes}x`, 'Foto kurang pas? Kamu bisa mengulang setelah semua jepretan selesai.'],
        ['Atur & scan QR', 'Pilih foto untuk tiap slot, zoom & geser, lalu scan QR untuk download foto + foto bergerak (GIF).'],
      ];
    },
    async beginShoot() {
      this.screen = 'shoot';
      await this.openCamera();
      this.runSequence();
    },

    async openCamera() {
      this.camError = '';
      try {
        if (!this.stream) this.stream = await navigator.mediaDevices.getUserMedia({ video: { width: { ideal: 1920 }, height: { ideal: 1080 } }, audio: false });
        this.$refs.video.srcObject = this.stream;
      } catch (e) {
        this.camError = 'Kamera tidak bisa dibuka. Pastikan izin kamera diberikan dan web dibuka lewat HTTPS / localhost.';
      }
    },

    sleep(ms) { return new Promise(r => setTimeout(r, ms)); },
    beep(f = 880, d = .12) {
      try { const a = this._ac ||= new AudioContext(), o = a.createOscillator(), g = a.createGain();
        o.frequency.value = f; o.connect(g); g.connect(a.destination); g.gain.value = .15; o.start(); o.stop(a.currentTime + d); } catch {}
    },

    grabSmall() {
      const v = this.$refs.video, vw = v.videoWidth || 1280, vh = v.videoHeight || 720;
      let sw = vw, sh = vw * 3 / 4; if (sh > vh) { sh = vh; sw = vh * 4 / 3; }
      const c = document.createElement('canvas'); c.width = 480; c.height = 360;
      const x = c.getContext('2d'); x.translate(480, 0); x.scale(-1, 1);
      x.drawImage(v, (vw - sw) / 2, (vh - sh) / 2, sw, sh, 0, 0, 480, 360);
      return c;
    },

    // hitung mundur; 1 detik terakhir direkam sebagai potongan gerakan (untuk GIF)
    async countdown(slot) {
      this.phase = 'count';
      for (this.count = this.state.countdown_seconds; this.count > 0; this.count--) {
        if (this.count <= 3) this.beep();
        if (this.count === 1 && slot !== undefined) {
          const b = [];
          for (let k = 0; k < 10; k++) { b.push(this.grabSmall()); await this.sleep(100); }
          BURSTS[slot] = b;
        } else await this.sleep(1000);
      }
      this.beep(1400, .25); this.flash = true; await this.sleep(140); this.flash = false;
    },

    // 0,5 detik setelah jepret ikut direkam (Live Photo: -1 dtk s/d +0,5 dtk)
    async tail(slot) {
      const b = BURSTS[slot] || (BURSTS[slot] = []);
      for (let k = 0; k < 6; k++) { b.push(this.grabSmall()); await this.sleep(85); }
    },

    capture() {
      const v = this.$refs.video, vw = v.videoWidth || 1280, vh = v.videoHeight || 720, ratio = 4 / 3;
      let sw = vw, sh = vw / ratio; if (sh > vh) { sh = vh; sw = vh * ratio; }
      const c = document.createElement('canvas'); c.width = 1440; c.height = 1080;
      const x = c.getContext('2d'); x.translate(c.width, 0); x.scale(-1, 1);
      x.drawImage(v, (vw - sw) / 2, (vh - sh) / 2, sw, sh, 0, 0, c.width, c.height);
      return c.toDataURL('image/jpeg', .92);
    },

    async upload(slot, dataUrl) {
      const fd = new FormData(); fd.append('slot', slot);
      fd.append('photo', await (await fetch(dataUrl)).blob(), 'take.jpg');
      this.state = await this.api(`/kiosk/sessions/${this.state.token}/take`, fd);
    },

    async runSequence() {
      try {
        for (let i = 0; i < this.shots.length; i++) {
          if (this.shots[i]) continue;
          this.current = i;
          await this.countdown(i);
          const img = this.capture();
          this.shots[i] = img; this.phase = 'saving';
          await this.tail(i);
          await this.upload(i, img);
          await this.sleep(700);
        }
        this.phase = 'idle'; this.screen = 'review';
        this.layout = this.frame.slots.map((_, i) => ({ shot: i, zoom: 1, ox: 0, oy: 0 })); this.sel = 0;
        this.$nextTick(() => this.compose());
      } catch (e) { this.phase = 'idle'; alert(e.message); }
    },

    async retake(i) {
      if (this.state.retake_left <= 0) return;
      this.error = ''; this.current = i; this.screen = 'shoot';
      try {
        await this.countdown(i);
        const img = this.capture();
        await this.tail(i);
        await this.upload(i, img);
        this.shots[i] = img;
      } catch (e) { this.error = e.message; }
      this.phase = 'idle'; this.screen = 'review';
      this.$nextTick(() => this.compose());
    },

    loadImg(src) {
      return this.imgCache[src] ||= new Promise((ok, no) => { const i = new Image(); i.onload = () => ok(i); i.onerror = no; i.src = src; });
    },

    // posisi gambar di dalam slot (cover + zoom + geser), dibatasi supaya slot tidak pernah kosong
    place(s, img, l) {
      const sc = Math.max(s.w / img.width, s.h / img.height) * l.zoom, w = img.width * sc, h = img.height * sc;
      const mx = (w - s.w) / 2, my = (h - s.h) / 2;
      l.ox = Math.max(-mx, Math.min(mx, l.ox)); l.oy = Math.max(-my, Math.min(my, l.oy));
      return { w, h, x: -w / 2 + l.ox, y: -h / 2 + l.oy };
    },

    async compose(final = false) {
      const c = this.$refs.preview, x = c.getContext('2d');
      const css = this.filters.find(f => f.id === this.fx).css;
      const fr = await this.loadImg(this.frame.image);
      const imgs = await Promise.all(this.layout.map(l => this.loadImg(this.shots[l.shot])));
      x.clearRect(0, 0, 1200, 1800); x.fillStyle = '#fff'; x.fillRect(0, 0, 1200, 1800);
      this.layout.forEach((l, i) => {
        const s = this.frame.slots[i], img = imgs[i], p = this.place(s, img, l);
        x.save(); x.translate(s.x + s.w / 2, s.y + s.h / 2); x.rotate((s.r || 0) * Math.PI / 180);
        x.beginPath(); x.rect(-s.w / 2 - 2, -s.h / 2 - 2, s.w + 4, s.h + 4); x.clip();
        x.filter = css; x.drawImage(img, p.x, p.y, p.w, p.h); x.restore();
      });
      x.filter = 'none'; x.drawImage(fr, 0, 0, 1200, 1800);
      if (!final) {
        const s = this.frame.slots[this.sel];
        x.save(); x.translate(s.x + s.w / 2, s.y + s.h / 2); x.rotate((s.r || 0) * Math.PI / 180);
        x.setLineDash([18, 12]); x.lineWidth = 8; x.strokeStyle = '#d4f53c'; x.strokeRect(-s.w / 2, -s.h / 2, s.w, s.h);
        x.fillStyle = '#d4f53c'; x.beginPath(); x.arc(-s.w / 2 + 34, -s.h / 2 + 34, 26, 0, 7); x.fill();
        x.fillStyle = '#380404'; x.font = '900 30px Poppins'; x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillText(this.sel + 1, -s.w / 2 + 34, -s.h / 2 + 35);
        x.restore();
      }
    },
    redraw() { cancelAnimationFrame(this.raf); this.raf = requestAnimationFrame(() => this.compose()); },

    usedIn(shot) { return this.layout.map((l, i) => l.shot === shot ? i : -1).filter(i => i >= 0); },
    assign(shot) { if (this.previewMode !== 'photo') this.stopLive(); Object.assign(this.layout[this.sel], { shot, zoom: 1, ox: 0, oy: 0 }); this.redraw(); },
    setZoom(z) { if (this.previewMode !== 'photo') this.stopLive(); this.layout[this.sel].zoom = Math.max(1, Math.min(3, z)); this.redraw(); },
    nudge(dx, dy) { const l = this.layout[this.sel]; l.ox += dx * 25; l.oy += dy * 25; this.redraw(); },
    resetSlot() { Object.assign(this.layout[this.sel], { zoom: 1, ox: 0, oy: 0 }); this.redraw(); },

    canvasPoint(e) {
      const r = this.$refs.preview.getBoundingClientRect();
      return { x: (e.clientX - r.left) * 1200 / r.width, y: (e.clientY - r.top) * 1800 / r.height };
    },
    dragStart(e) {
      if (this.previewMode !== 'photo') { this.stopLive(); this.compose(); }
      const p = this.canvasPoint(e);
      const hit = this.frame.slots.findIndex(s => p.x >= s.x && p.x <= s.x + s.w && p.y >= s.y && p.y <= s.y + s.h);
      if (hit >= 0 && hit !== this.sel) { this.sel = hit; this.redraw(); }
      if (hit >= 0) { this.drag = p; e.target.setPointerCapture(e.pointerId); }
    },
    dragMove(e) {
      if (!this.drag) return;
      const p = this.canvasPoint(e), l = this.layout[this.sel];
      l.ox += p.x - this.drag.x; l.oy += p.y - this.drag.y; this.drag = p; this.redraw();
    },

    // Bahan animasi: frame overlay, foto diam, dan urutan boomerang dari potongan gerakan
    async motionKit() {
      const fr = await this.loadImg(this.frame.image);
      const stills = await Promise.all(this.layout.map(l => this.loadImg(this.shots[l.shot])));
      const n = Math.min(...this.layout.map(l => BURSTS[l.shot]?.length || 1));
      const seq = n < 2 ? [] : [...Array(n).keys(), ...Array.from({ length: n - 2 }, (_, i) => n - 2 - i)];
      return { fr, stills, seq, css: this.filters.find(f => f.id === this.fx).css };
    },
    drawMotion(x, k, kit, f) {
      const W = 1200 * k, H = 1800 * k;
      x.filter = 'none'; x.fillStyle = '#fff'; x.fillRect(0, 0, W, H);
      this.layout.forEach((l, i) => {
        const s0 = this.frame.slots[i], s = { x: s0.x * k, y: s0.y * k, w: s0.w * k, h: s0.h * k };
        const img = BURSTS[l.shot]?.[f] || kit.stills[i];
        const p = this.place(s, img, { zoom: l.zoom, ox: l.ox * k, oy: l.oy * k });
        x.save(); x.translate(s.x + s.w / 2, s.y + s.h / 2); x.rotate((s0.r || 0) * Math.PI / 180);
        x.beginPath(); x.rect(-s.w / 2 - 1, -s.h / 2 - 1, s.w + 2, s.h + 2); x.clip();
        x.filter = kit.css; x.drawImage(img, p.x, p.y, p.w, p.h); x.restore();
      });
      x.filter = 'none'; x.drawImage(kit.fr, 0, 0, W, H);
    },

    // Preview Live di layar Atur Foto: tahan tombol untuk memutar gerakan di dalam frame
    async setPreview(m) {
      this.livePlaying = false; await this.sleep(100);
      this.previewMode = m;
      if (m === 'photo' || this.busy) { this.previewMode = 'photo'; this.compose(); return; }
      const kit = await this.motionKit();
      if (!kit.seq.length || this.previewMode !== m) { this.previewMode = 'photo'; this.compose(); return; }
      this.livePlaying = true;
      const x = this.$refs.preview.getContext('2d'), wait = m === 'gif' ? 90 : 85;
      for (let i = 0; this.livePlaying && this.previewMode === m && this.screen === 'review'; i++) { this.drawMotion(x, 1, kit, kit.seq[i % kit.seq.length]); await this.sleep(wait); }
    },
    stopLive() { this.livePlaying = false; this.previewMode = 'photo'; },

    // Live Photo: video frame dengan semua slot bergerak (boomerang diputar 3x)
    async makeLive(kit) {
      if (!kit.seq.length || !window.MediaRecorder || !HTMLCanvasElement.prototype.captureStream) return null;
      const type = ['video/mp4;codecs=avc1', 'video/mp4', 'video/webm;codecs=vp9', 'video/webm'].find(t => MediaRecorder.isTypeSupported(t));
      if (!type) return null;
      const k = 0.6, c = document.createElement('canvas'); c.width = 1200 * k; c.height = 1800 * k;
      const x = c.getContext('2d'); this.drawMotion(x, k, kit, kit.seq[0]);
      const stream = c.captureStream(30), rec = new MediaRecorder(stream, { mimeType: type, videoBitsPerSecond: 4e6 }), parts = [];
      rec.ondataavailable = e => e.data.size && parts.push(e.data);
      const done = new Promise(r => rec.onstop = r);
      rec.start(250);
      for (let loop = 0; loop < 3; loop++) for (const f of kit.seq) { this.drawMotion(x, k, kit, f); await this.sleep(85); }
      await this.sleep(150); rec.stop(); await done; stream.getTracks().forEach(t => t.stop());
      return { blob: new Blob(parts, { type: type.split(';')[0] }), ext: type.includes('mp4') ? 'mp4' : 'webm' };
    },

    // GIF boomerang (versi ringan dari Live)
    async makeGif(kit) {
      if (!kit.seq.length) return null;
      const { GIFEncoder, quantize, applyPalette } = await import('https://cdn.jsdelivr.net/npm/gifenc@1.0.3/dist/gifenc.esm.js');
      const k = 0.3, W = 360, H = 540;
      const c = document.createElement('canvas'); c.width = W; c.height = H;
      const x = c.getContext('2d', { willReadFrequently: true }), gif = GIFEncoder();
      for (const f of kit.seq) {
        this.drawMotion(x, k, kit, f);
        const data = x.getImageData(0, 0, W, H).data, pal = quantize(data, 128);
        gif.writeFrame(applyPalette(data, pal), W, H, { palette: pal, delay: 90 });
        await this.sleep(0);
      }
      gif.finish();
      return new Blob([gif.bytes()], { type: 'image/gif' });
    },

    async finish() {
      this.busy = true; this.error = '';
      try {
        await this.compose(true);
        const blob = await new Promise(r => this.$refs.preview.toBlob(r, 'image/jpeg', .93));
        // Live & GIF bersifat fail-safe: kalau gagal, foto tetap tersimpan
        let gif = null, live = null, kit = null;
        try { kit = await this.motionKit(); } catch (e) { console.warn('Bahan animasi gagal', e); }
        if (kit && this.settings.live_enabled) {
          try { this.busyText = 'Membuat Live Photo…'; live = await this.makeLive(kit); } catch (e) { console.warn('Live gagal', e); }
        }
        if (kit) { try { this.busyText = 'Membuat GIF…'; gif = await this.makeGif(kit); } catch (e) { console.warn('GIF gagal', e); } }
        this.busyText = 'Menyimpan…';
        const send = (g, l) => {
          const fd = new FormData(); fd.append('final', blob, 'final.jpg');
          if (g) fd.append('gif', g, 'live.gif');
          if (l) fd.append('live', l.blob, 'live.' + l.ext);
          return this.api(`/kiosk/sessions/${this.state.token}/finish`, fd);
        };
        // Server membatasi ukuran upload: coba lengkap, lalu tanpa GIF, lalu foto saja
        let res;
        try { res = await send(gif, live); }
        catch (e1) {
          console.warn('Upload lengkap gagal, coba tanpa GIF', e1);
          try { res = await send(null, live); gif = null; }
          catch (e2) { console.warn('Upload Live gagal, simpan foto saja', e2); res = await send(null, null); gif = null; live = null; }
        }
        this.finalUrl = URL.createObjectURL(blob); this.gifUrl = gif ? URL.createObjectURL(gif) : ''; this.liveUrl = live ? URL.createObjectURL(live.blob) : ''; this.view = live ? 'live' : 'photo'; this.expiresAt = res.expires_at;
        this.screen = 'result'; this.poke();
        this.$nextTick(() => { this.$refs.qr.innerHTML = ''; this.qrDummy = res.qr_dummy; new QRCode(this.$refs.qr, { text: res.qr_dummy ? 'https://photobooth-demo.example/p/DEMO' : res.download_url, width: 220, height: 220, colorDark: '#380404' }); });
      } catch (e) { this.error = e.message; } finally { this.busy = false; }
    },

    printFinal() {
      const w = window.open('', '_blank');
      w.document.write(`<html><head><style>@page{size:4in 6in;margin:0}html,body{margin:0}img{width:4in;height:6in;display:block}</style></head><body><img src="${this.finalUrl}" onload="window.print();setTimeout(()=>window.close(),500)"></body></html>`);
      w.document.close();
    },

    reset() {
      this.screen = 'start'; this.visitorName = ''; this.nameError = ''; this.frame = null; this.shots = []; this.state = {}; this.fx = 'normal';
      this.phase = 'idle'; this.error = ''; this.finalUrl = ''; this.layout = []; this.sel = 0; this.imgCache = {}; this.gifUrl = ''; this.liveUrl = ''; this.view = 'photo'; this.previewMode = 'photo'; this.livePlaying = false; for (const k in BURSTS) delete BURSTS[k];
    },
  };
}
</script>
</body>
</html>
