@extends('layouts.app')

@section('title','Tentang')

@section('content')
    <h1>Tentang Pembuat</h1>
    <ul>
        @foreach($creators as $creator)
            <li>
                NIM: {{ $creator['nim'] }}, Nama: {{ $creator['name'] }}, Kelas: {{ $creator['kelas'] }}, Github: <a href="{{ $creator['github'] }}" target="_blank">{{ $creator['github'] }}</a>
            </li>
        @endforeach
    </ul>
@endsection