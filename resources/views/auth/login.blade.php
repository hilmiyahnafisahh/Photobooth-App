<!DOCTYPE html>
<html lang="id">
<head>@include('partials.head')<title>Masuk · EventBooth D3 Digital Accounting</title></head>
<body class="bg-maroon-800 font-sans min-h-screen grid place-items-center p-6 text-maroon-950">
<div class="fixed inset-0 dots opacity-30"></div>
<div class="fixed top-0 inset-x-0 h-6 checker"></div><div class="fixed bottom-0 inset-x-0 h-6 checker"></div>
<form method="POST" action="{{ route('login') }}" class="relative panel bg-cream w-full max-w-md p-6 sm:p-10">
  @csrf
  @include('partials.logo')
  <h1 class="mt-8 text-3xl sm:text-4xl font-black leading-none">EVENTBOOTH<br><span class="text-maroon-700">D3 DIGITAL ACCOUNTING</span></h1>
  <p class="mt-2 font-medium opacity-70">Photobooth untuk kegiatan Program Studi D3 Digital Accounting, Telkom University. Masuk sebagai operator/admin untuk membuka booth.</p>
  <label class="block mt-8 font-bold text-sm">Email</label>
  <input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-2xl border-[3px] border-maroon-950 px-4 py-3 bg-white focus:outline-none focus:ring-4 focus:ring-lime">
  <label class="block mt-4 font-bold text-sm">Password</label>
  <input name="password" type="password" required class="mt-1 w-full rounded-2xl border-[3px] border-maroon-950 px-4 py-3 bg-white focus:outline-none focus:ring-4 focus:ring-lime">
  @error('email')<p class="mt-3 text-sm font-semibold text-maroon-700">{{ $message }}</p>@enderror
  <button class="btn w-full mt-8 bg-maroon-700 text-cream text-lg py-3">Masuk →</button>
</form>
</body>
</html>
