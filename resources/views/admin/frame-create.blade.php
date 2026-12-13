@extends('admin.layout')
@section('title', 'Upload Frame')
@section('content')
<a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.frames') }}" class="inline-block mb-5 font-bold underline">← Kembali</a>
@include('admin.partials.frame-editor', ['frame' => null])
@endsection
