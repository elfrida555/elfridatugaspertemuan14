<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SqlInjectionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa.index');
});

Route::get('/sql-injection', [SqlInjectionController::class, 'index']);
Route::get('/vulnerable', [SqlInjectionController::class, 'vulnerable']);
Route::get('/secure', [SqlInjectionController::class, 'secure']);
