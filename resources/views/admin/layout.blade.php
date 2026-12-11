<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>@yield('title') · Admin Photobooth</title></head>
<body class="bg-cream font-sans min-h-screen text-maroon-950">
<div class="h-4 checker"></div>
<div class="flex min-h-[calc(100vh-1rem)]">
  <aside class="w-64 shrink-0 bg-maroon-800 text-cream p-6 flex flex-col gap-1 border-r-[3px] border-maroon-950">
    <div class="bg-cream text-maroon-950 rounded-2xl p-3 border-[3px] border-maroon-950 mb-6">@include('partials.logo')</div>
    @foreach (['dashboard' => '📊 Dashboard', 'frames' => '🖼️ Frame', 'settings' => '⚙️ Pengaturan Sesi', 'gallery' => '📷 Galeri', 'users' => '👥 Operator'] as $r => $l)
      <a href="{{ route('admin.'.$r) }}" class="rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.'.$r) ? 'bg-cream text-maroon-950 border-[3px] border-maroon-950 shadow-popsm' : 'hover:bg-maroon-900' }}">{{ $l }}</a>
    @endforeach
    <a href="{{ route('kiosk') }}" class="btn mt-6 bg-lime text-maroon-950 py-3">▶ Buka Kiosk</a>
    <form method="POST" action="{{ route('logout') }}" class="mt-auto">@csrf<button class="text-sm underline opacity-80">Keluar ({{ auth()->user()->name }})</button></form>
  </aside>
  <main class="flex-1 p-10 dots">
    <h1 class="text-4xl font-black tracking-tight">@yield('title')</h1>
    @if (session('ok'))<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-lime px-5 py-3 font-semibold">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-blush px-5 py-3 font-semibold">{{ $errors->first() }}</div>@endif
    <div class="mt-8">@yield('content')</div>
  </main>
</div>
</body>
</html>
