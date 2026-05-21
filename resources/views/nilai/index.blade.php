@extends('layouts.app')

@section('title','Nilai')

@section('content')
  <h1>Nilai</h1>
  <a href="{{ url('nilai/create') }}" class="btn btn-primary mb-3">Tambah</a>
  <!-- daftar nilai -->
@endsection
