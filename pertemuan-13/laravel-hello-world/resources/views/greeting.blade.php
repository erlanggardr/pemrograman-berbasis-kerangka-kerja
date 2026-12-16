@extends('layout')

@section('title', 'Halo juga')

@section('content')
    <h1>{{ $greeting }}</h1>
    <p>Controller mengirim teks salam ke view Blade.</p>
    <a href="{{ route('home') }}">Kembali ke beranda</a>
@endsection
