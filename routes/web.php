<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EspacoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [EspacoController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/espaco/cadastrar', [EspacoController::class, 'create'])->name('espaco.create')
    ->middleware('auth');
Route::post('/espaco', [EspacoController::class, 'store'])->name('espaco.store')
    ->middleware('auth');
