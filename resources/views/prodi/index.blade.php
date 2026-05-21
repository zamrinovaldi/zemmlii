@extends('layouts.app')

@section('title','Program Studi')

@section('content')
  <h1>Program Studi</h1>
  <a href="{{ url('prodi/create') }}" class="btn btn-primary mb-3">Tambah</a>
  <!-- daftar prodi -->
@endsection
