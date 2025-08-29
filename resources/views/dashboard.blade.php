@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Selamat datang di halaman Dashboard!</p>

    {{-- Vue App --}}
    <div id="app"></div>
    @vite('resources/js/app.js')
@endsection
