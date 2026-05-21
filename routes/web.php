<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public routes (no auth) to unlock pages for development
Route::view('/dashboard', 'dashboard');

Route::get('/prodi', function () {
    return view('prodi.index');
});
Route::get('/prodi/create', function () {
    return view('prodi.create');
});
Route::get('/prodi/{id}/edit', function ($id) {
    return view('prodi.edit', ['id' => $id]);
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa.index');
});
Route::get('/mahasiswa/create', function () {
    return view('mahasiswa.create');
});
Route::get('/mahasiswa/{id}', function ($id) {
    return view('mahasiswa.show', ['id' => $id]);
});
Route::get('/mahasiswa/{id}/edit', function ($id) {
    return view('mahasiswa.edit', ['id' => $id]);
});

Route::get('/nilai', function () {
    return view('nilai.index');
});
Route::get('/nilai/create', function () {
    return view('nilai.create');
});
Route::get('/nilai/{id}/edit', function ($id) {
    return view('nilai.edit', ['id' => $id]);
});
