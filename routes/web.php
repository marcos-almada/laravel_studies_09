<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    echo 'Olá, Mundo!';
});

Route::view('/teste', 'teste')->middleware('auth');

Route::get('/login', function () {
    echo 'Página de Login';
})->name('login');


// definindo um grupo de rotas com middleware
// onde posso colocar várias rotas que usarão o mesmo middleware
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        echo 'Página de Registro';
    })->name('register');
});

// outra forma de definir rota com middleware
Route::get('/register', function () {
    echo 'Página de Registro';
})->name('register')->middleware('guest');
