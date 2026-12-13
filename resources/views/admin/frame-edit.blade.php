@extends('admin.layout')
@section('title', 'Edit Frame')
@section('content')
<a href="{{ route('admin.frames') }}" class="inline-block mb-4 font-bold underline">← Kembali ke daftar frame</a>
<p class="mb-4 text-sm opacity-75">Dipakai di: {{ $frame->events->pluck('name')->join(', ') ?: 'belum ada kegiatan' }} · {{ $frame->sessions_count }} sesi foto. Perubahan hanya berlaku untuk sesi baru, foto yang sudah jadi tidak berubah.</p>
@include('admin.partials.frame-editor', ['frame' => $frame])
@if (! $frame->sessions_count)
  <form method="POST" action="{{ route('admin.frames.destroy', $frame) }}" onsubmit="return confirm('Hapus frame {{ $frame->name }}?')" class="mt-6">@csrf @method('DELETE')
    <button class="btn bg-white text-maroon-700 px-6 py-2">@include('partials.icon', ['n' => 'trash']) Hapus frame</button></form>
@else
  <p class="mt-6 text-sm opacity-70">Frame ini sudah dipakai sesi foto, jadi tidak bisa dihapus. Nonaktifkan saja bila tidak ingin dipakai lagi.</p>
@endif
@endsection
