
@extends('layouts.app')

@section('title', 'Detail Jurusan')

@section('content')
    <h1>Detail Jurusan</h1>

    <p>Kode: {{ $jurusan->kode }}</p>
    <p>Nama Jurusan: {{ $jurusan->nama }}</p>
    <p>Dibuat: {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>

    <a href="{{ url('/jurusan') }}">Kembali ke daftar</a>
@endsection
