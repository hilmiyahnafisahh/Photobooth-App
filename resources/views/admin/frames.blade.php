@extends('admin.layout')
@section('title', 'Frame')
@section('content')
@php $card = function ($f) { return view('admin.partials.frame-card', ['f' => $f])->render(); }; @endphp
<div class="flex flex-wrap items-center gap-3 mb-5"><p class="flex-1 min-w-[16rem] font-medium opacity-75">Frame dikelompokkan per kegiatan. Satu frame bisa dipakai di beberapa kegiatan. Atur urutan &amp; tampil/sembunyi di halaman kegiatan.</p><a href="{{ route('admin.frames.create') }}" class="btn bg-maroon-700 text-cream px-6 py-3 inline-flex items-center gap-2">@include('partials.icon', ['n' => 'plus']) Upload Frame</a></div>
<div class="space-y-5">
  @foreach ($events as $ev)
    <details class="panel !rounded-2xl p-4 lg:p-5" style="border-left:12px solid {{ $ev->accent() }}" {{ $loop->first ? 'open' : '' }}>
      <summary class="cursor-pointer flex flex-wrap items-center gap-3 font-black text-lg lg:text-xl">
        <span class="inline-flex items-center gap-2"><span style="color:{{ $ev->accent() }}">@include('partials.icon', ['n' => 'folder', 'size' => 'w-6 h-6'])</span> {{ $ev->name }}</span>
        <span class="text-sm font-bold bg-cream border-2 border-maroon-950 rounded-full px-3">{{ $ev->frames->count() }} frame</span>
        @if ($ev->is_active)<span class="text-sm font-bold bg-mustard border-2 border-maroon-950 rounded-full px-3">tampil di kiosk</span>@endif
        <a href="{{ route('admin.events.show', $ev) }}" class="ml-auto text-sm underline font-bold">Atur di kegiatan →</a>
      </summary>
      <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
        @forelse ($ev->frames as $f) {!! $card($f) !!} @empty <p class="col-span-full opacity-60">Belum ada frame.</p> @endforelse
      </div>
    </details>
  @endforeach
  @if ($loose->count())
    <details class="panel !rounded-2xl p-4 lg:p-5">
      <summary class="cursor-pointer font-black text-lg lg:text-xl">@include('partials.icon', ['n' => 'folder']) Belum masuk kegiatan <span class="text-sm font-bold">({{ $loose->count() }})</span></summary>
      <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3 lg:gap-5">
        @foreach ($loose as $f) {!! $card($f) !!} @endforeach
      </div>
    </details>
  @endif
</div>

@endsection
