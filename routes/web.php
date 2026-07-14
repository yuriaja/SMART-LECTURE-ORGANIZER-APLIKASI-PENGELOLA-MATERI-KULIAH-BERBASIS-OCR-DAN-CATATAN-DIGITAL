<?php

use Illuminate\Support\Facades\Route;

// ─── Login & Register (view saja, tanpa auth BE) ───────────────────────────
Route::get('/', function () {
    return view('auth');
})->name('login');

Route::get('/login', function () {
    return view('auth');
})->name('login');

// ─── Dashboard ─────────────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ─── Matkul / Saved ────────────────────────────────────────────────────────
Route::get('/matkul', function () {
    return view('matkul');
})->name('matkul');

// ─── Tambah Note ───────────────────────────────────────────────────────────
Route::get('/tambahnote', function () {
    return view('tambahnote');
})->name('tambahnote');

Route::get('/detail_matkul', function () {
    return view('detail_matkul');
})->name('detail_matkul');
