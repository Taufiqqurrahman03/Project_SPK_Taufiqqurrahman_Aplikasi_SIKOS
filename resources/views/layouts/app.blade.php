@extends('adminlte::page')
@section('css')
    {{-- Favicon Kustom --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kos.png') }}">
    
    {{-- CSS lainnya --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@stop
{{-- Judul Halaman --}}
@section('title', config('adminlte.title'))

{{-- Header Konten --}}
@section('content_header')
    <h1>@yield('page_title')</h1>
@stop

{{-- Konten Utama --}}
@section('content')
    @yield('main_content')
@stop

{{-- CSS Tambahan --}}
@section('css')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminlte-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sikost.css') }}">
@stop

{{-- JavaScript Tambahan --}}
@section('js')
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
@stop