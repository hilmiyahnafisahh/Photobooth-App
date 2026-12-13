<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>@yield('title') · EventBooth</title></head>
<body class="bg-maroon-800 font-sans min-h-screen grid place-items-center p-6 text-maroon-950">
<div class="fixed inset-0 dots opacity-30"></div>
<div class="relative panel bg-cream w-full max-w-md p-8 text-center">
  <div class="flex justify-center">@include('partials.logo')</div>
  <div class="mt-6 flex justify-center text-maroon-700">@include('partials.icon', ['n' => trim($__env->yieldContent('icon')), 'size' => 'w-14 h-14'])</div>
  <h1 class="mt-4 text-2xl font-black">@yield('title')</h1>
  <p class="mt-2 font-medium opacity-75">@yield('message')</p>
  <a href="javascript:history.length>1?history.back():location.assign('/')" class="btn mt-6 bg-maroon-700 text-cream px-6 py-3">← Kembali</a>
</div>
</body>
</html>
