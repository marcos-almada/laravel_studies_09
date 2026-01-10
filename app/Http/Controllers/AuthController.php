<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function autenticate(Request $request): void
    {
        // Lógica de autenticação aqui
        echo 'Autenticando usuário...';
    }

}
