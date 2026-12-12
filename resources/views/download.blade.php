<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>Fotomu · EventBooth · {{ $session->event?->name ?? 'Photobooth' }}</title></head>
<body class="bg-maroon-800 font-sans min-h-screen text-maroon-950">
<div class="fixed inset-0 dots opacity-30"></div>
<div class="relative max-w-md mx-auto p-5 pb-12">
  <div class="h-5 checker rounded-full mb-5"></div>
  <div class="panel bg-cream p-6">
    @include('partials.logo')
    <div class="mt-5 -rotate-2 inline-block bg-lime border-[3px] border-maroon-950 rounded-xl px-4 font-script text-3xl shadow-popsm">Thank you!</div>
    <h1 class="mt-3 text-3xl font-black leading-tight">@if ($session->visitor_name)Halo, <span class="text-maroon-700">{{ $session->visitor_name }}</span>!<br>@endif Fotomu di <span class="text-maroon-700">{{ $session->event?->name ?? 'Photobooth D3 Digital Accounting' }}</span></h1>
    <img src="{{ route('download.view', [$session, 'final']) }}" class="mt-5 w-full rounded-xl border-[3px] border-maroon-950 shadow-pop">
    <a href="{{ route('download.file', $session) }}" class="btn w-full mt-6 bg-maroon-700 text-cream text-lg py-4">⬇ Download Foto</a>
    @if ($session->live_path)
      <div class="mt-8 flex items-center gap-2"><span class="bg-lime border-[3px] border-maroon-950 rounded-full px-3 py-0.5 text-sm font-black">LIVE</span><span class="font-black text-xl">Live Photo</span></div>
      <video src="{{ route('download.view', [$session, 'live']) }}" poster="{{ route('download.view', [$session, 'final']) }}" autoplay muted loop playsinline preload="auto" controls class="mt-3 w-full rounded-xl border-[3px] border-maroon-950 shadow-pop"></video>
      <a href="{{ route('download.live', $session) }}" class="btn w-full mt-6 bg-white text-lg py-4">⬇ Download Video</a>
    @endif
    @if ($session->gif_path)
      <div class="mt-8 flex items-center gap-2"><span class="bg-lime border-[3px] border-maroon-950 rounded-full px-3 py-0.5 text-sm font-black">GIF</span><span class="font-black text-xl">Foto Bergerak</span></div>
      <img src="{{ route('download.view', [$session, 'gif']) }}" class="mt-3 w-full rounded-xl border-[3px] border-maroon-950 shadow-pop">
      <a href="{{ route('download.gif', $session) }}" class="btn w-full mt-6 bg-white text-lg py-4">⬇ Download GIF</a>
    @endif
    @if ($session->photos->count())
      <details class="mt-5">
        <summary class="font-bold cursor-pointer">Foto per take ({{ $session->photos->count() }})</summary>
        <div class="mt-3 grid grid-cols-2 gap-3">
          @foreach ($session->photos as $p)
            <a href="{{ route('download.raw', [$session, $p]) }}" download><img src="{{ route('download.raw', [$session, $p]) }}" class="rounded-lg border-2 border-maroon-950"></a>
          @endforeach
        </div>
      </details>
    @endif
    <p class="mt-6 text-xs opacity-60">Link berlaku sampai {{ $session->expires_at?->translatedFormat('d M Y') }}. @if ($session->event?->hashtag)Bagikan dengan {{ $session->event->hashtag }} · @endif D3 Digital Accounting · Telkom University</p>
  </div>
</div>
</body>
</html>
