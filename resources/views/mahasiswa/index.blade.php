@extends('layouts.app')

@section('title','Mahasiswa')

@section('content')
  <h1>Mahasiswa</h1>
  <a href="{{ url('mahasiswa/create') }}" class="btn btn-primary mb-3">Tambah</a>
  <!-- daftar mahasiswa -->
@endsection
