<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// usuário não autenticado
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
});


// usuário autenticado
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        echo 'Dashboard - Usuário autenticado';
    })->name('home');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
