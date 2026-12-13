<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>@yield('title') · Admin EventBooth</title></head>
<body class="bg-cream font-sans min-h-screen text-maroon-950">
<div class="h-7 checker bg-maroon-800"></div>
<div class="flex flex-col lg:flex-row min-h-[calc(100vh-1.75rem)] lg:h-[calc(100vh-1.75rem)] lg:overflow-hidden">
  <aside class="lg:w-64 shrink-0 bg-maroon-800 text-cream p-3 lg:p-6 flex flex-row flex-wrap lg:flex-nowrap lg:flex-col items-center lg:items-stretch gap-1 border-b-[3px] lg:border-b-0 lg:border-r-[3px] border-maroon-950 lg:h-full lg:overflow-y-auto z-20">
    <div class="hidden lg:block bg-cream text-maroon-950 rounded-2xl p-3 border-[3px] border-maroon-950 mb-6">@include('partials.logo')</div>
    @foreach (['dashboard' => ['Dashboard', 'dashboard'], 'events' => ['Kegiatan', 'calendar'], 'frames' => ['Frame', 'image'], 'settings' => ['Pengaturan Sesi', 'sliders'], 'gallery' => ['Galeri', 'camera'], 'users' => ['Operator', 'users'], 'account' => ['Akun Saya', 'user']] as $r => [$l, $ic])
      <a href="{{ route('admin.'.$r) }}" class="shrink-0 whitespace-nowrap rounded-xl px-2.5 lg:px-4 py-1.5 lg:py-3 text-xs sm:text-sm lg:text-base font-semibold {{ request()->routeIs('admin.'.$r) ? 'bg-cream text-maroon-950 border-[3px] border-maroon-950 shadow-popsm' : 'hover:bg-maroon-900' }} inline-flex items-center gap-2">@include('partials.icon', ['n' => $ic]){{ $l }}</a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="shrink-0 lg:mt-auto ml-2 lg:ml-0 lg:pt-4">@csrf
      <div class="hidden lg:block text-xs opacity-70 mb-2 truncate">Masuk sebagai <b>{{ auth()->user()->name }}</b></div>
      <button class="btn bg-cream text-maroon-950 !shadow-popsm w-full px-4 py-1.5 lg:py-2.5 text-sm inline-flex items-center justify-center gap-2 whitespace-nowrap">@include('partials.icon', ['n' => 'logout', 'size' => 'w-4 h-4']) Logout</button></form>
  </aside>
  <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 pb-10 dots lg:h-full lg:overflow-y-auto">
    <div class="sticky top-0 z-30 -mx-4 sm:-mx-6 lg:-mx-10 px-4 sm:px-6 lg:px-10 py-4 lg:py-6 bg-cream/95 backdrop-blur border-b-[3px] border-maroon-950/10"><h1 class="text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight break-words">@yield('title')</h1></div>
    @if (session('ok'))<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-mustard px-5 py-3 font-semibold">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="mt-5 panel !rounded-2xl !shadow-popsm bg-blush px-5 py-3 font-semibold">{{ $errors->first() }}</div>@endif
    <div class="mt-8">@yield('content')</div>
  </main>
</div>
</body>
</html>
