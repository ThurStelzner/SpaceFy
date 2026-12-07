<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EspacoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [EspacoController::class, 'index'])->name('dashboard');
    Route::get('/espaco/cadastrar', [EspacoController::class, 'create'])->name('espaco.create');
    Route::post('/espaco', [EspacoController::class, 'store'])->name('espaco.store');
    Route::get('/espaco/{espaco}/editar', [EspacoController::class, 'edit'])->name('espaco.edit');
    Route::put('/espaco/{espaco}', [EspacoController::class, 'update'])->name('espaco.update');
    Route::delete('/espaco/{espaco}', [EspacoController::class, 'destroy'])->name('espaco.destroy');
});
