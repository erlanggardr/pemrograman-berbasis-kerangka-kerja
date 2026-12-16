@extends('layout')

@section('title', 'Hello World Laravel')

@section('content')
    <h1>Hello World Laravel</h1>
    <p>Erlangga Rizqi Dwi Raswanto · 5025241179</p>
    <p>Pilih salah satu rute untuk melihat cara Laravel menghasilkan respons.</p>
    <nav aria-label="Rute praktikum">
        <ul>
            <li><a href="{{ route('greeting.closure') }}"><code>/helo</code> Hello World dari closure</a></li>
            <li><a href="{{ route('greeting.controller') }}"><code>/hello</code> Hello World dari controller</a></li>
            <li><a href="{{ route('greeting.halo') }}"><code>/halo</code> Salam dari closure</a></li>
            <li><a href="{{ route('greeting.reply') }}"><code>/halo-juga</code> Salam dari controller dan Blade</a></li>
        </ul>
    </nav>
@endsection
