<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>@yield('title') · Admin EventBooth</title></head>
<body class="bg-cream font-sans min-h-screen text-maroon-950">
<div class="h-4 checker"></div>
<div class="flex flex-col lg:flex-row min-h-[calc(100vh-1rem)]">
  <aside class="lg:w-64 shrink-0 bg-maroon-800 text-cream p-3 lg:p-6 flex flex-row lg:flex-col items-center lg:items-stretch gap-1 border-b-[3px] lg:border-b-0 lg:border-r-[3px] border-maroon-950 overflow-x-auto sticky top-0 lg:static z-20">
    <div class="hidden lg:block bg-cream text-maroon-950 rounded-2xl p-3 border-[3px] border-maroon-950 mb-6">@include('partials.logo')</div>
    @foreach (['dashboard' => '📊 Dashboard', 'events' => '🎪 Kegiatan', 'frames' => '🖼️ Frame', 'settings' => '⚙️ Pengaturan Sesi', 'gallery' => '📷 Galeri', 'users' => '👥 Operator'] as $r => $l)
      <a href="{{ route('admin.'.$r) }}" class="shrink-0 whitespace-nowrap rounded-xl px-3 lg:px-4 py-2 lg:py-3 text-sm lg:text-base font-semibold {{ request()->routeIs('admin.'.$r) ? 'bg-cream text-maroon-950 border-[3px] border-maroon-950 shadow-popsm' : 'hover:bg-maroon-900' }}">{{ $l }}</a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-auto ml-2 lg:ml-0">@csrf<button class="text-sm underline opacity-80 whitespace-nowrap">Keluar ({{ auth()->user()->name }})</button></form>
  </aside>
  <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-10 dots">
    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight break-words">@yield('title')</h1>
    @if (session('ok'))<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-lime px-5 py-3 font-semibold">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-blush px-5 py-3 font-semibold">{{ $errors->first() }}</div>@endif
    <div class="mt-8">@yield('content')</div>
  </main>
</div>
</body>
</html>
