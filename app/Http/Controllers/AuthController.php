<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        // Lógica de autenticação aqui
        // validação do form
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ],
        [
            'username.required' => 'O campo usuário é obrigatório.',
            'username.string' => 'O campo usuário deve ser uma string.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.string' => 'O campo senha deve ser uma string.',
        ]);

            // // login tradicional do laravel
            // if (auth()->attempt($credentials)) {
            //     // autenticação bem sucedida
            //     $request->session()->regenerate();
            //     return redirect()->intended(route('index'));
            // } so usar se tem email password no users table

        // verificar se o user existe
        $user = User::where('username', $credentials['username'])
            ->where('active', true)
            ->where(function ($query) {
                $query->whereNull('blocked_until')
                      ->orWhere('blocked_until', '<=', now());
            })
            ->whereNotNull('email_verified_at')
            ->whereNull('deleted_at')
            ->first();

        if (!$user) {
            return back()->withInput()
                ->with('invalid_login', 'Credenciais inválidas. Por favor, tente novamente.');
        }


        // verificar se a senha está correta
        if (!password_verify($credentials['password'], $user->password)) {
            return back()->withInput()
                ->with('invalid_login', 'Credenciais inválidas. Por favor, tente novamente.');
        }

        // atualizar ultimo login
        $user->last_login_at = now();
        $user->blocked_until = null;
        $user->save();


        // login do user na sessão
        $request->session()->regenerate();
        auth()->login($user);
        // ou Auth::login($user);

        // redirecionar
        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        // logout do user
        Auth::logout();
        return redirect()->route('login');
    }

}
