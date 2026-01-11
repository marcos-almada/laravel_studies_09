<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// usuário não autenticado
Route::middleware('guest')->group(function () {

    // rota de login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');

    // rota de registro
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store_user'])->name('store_user');

    // rota de confirmação de e-mail
    Route::get('/new_user_confirmation/{token}', [AuthController::class, 'new_user_confirmation'])->name('new_user_confirmation');

    // rota de forgot password(esqueci minha senha)
    Route::get('/forgot_password', [AuthController::class, 'forgot_password'])->name('forgot_password');
    Route::post('/forgot_password', [AuthController::class, 'send_reset_password_link'])->name('send_reset_password_link');

    // rota de reseet password (resetar senha)
    Route::get('/reset_password/{token}', [AuthController::class, 'reset_password'])->name('reset_password');
    Route::post('/reset_password', [AuthController::class, 'reset_password_update'])->name('reset_password_update');


});


// usuário autenticado
Route::middleware('auth')->group(function () {
    Route::get('/home', [MainController::class, 'home'])->name('home');


    // profile - change password
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'change_password'])->name('change_password');

    // DELETE ACCOUNT
    Route::post('/delete_account', [AuthController::class, 'delete_account'])->name('delete_account');


    // logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

});
