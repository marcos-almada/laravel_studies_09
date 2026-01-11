<?php

namespace App\Http\Controllers;

use App\Mail\NewUserConfirmation;
use App\Mail\ResetPassword;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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
        // auth()->login($user);
        // ou Auth::login($user);
        Auth::login($user);

        // redirecionar
        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        // logout do user
        Auth::logout();
        return redirect()->route('login');
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function store_user(Request $request)
    {
        // validação do form
        $request->validate([
            'username' => 'required|min:3|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|max:32|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            'password_confirmation' => 'required|same:password',
        ],
        [
            'username.required' => 'O usuário é obrigatório.',
            'username.min' => 'O usuário deve ter no mínimo :min caracteres.',
            'username.max' => 'O usuário deve ter no máximo :max caracteres.',
            'username.unique' => 'O usuário informado já está em uso.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'O e-mail deve ser um endereço de e-mail válido.',
            'email.unique' => 'O e-mail informado já está em uso.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter no mínimo :min caracteres.',
            'password.max' => 'A senha deve ter no máximo :max caracteres.',
            'password.regex' => 'A senha deve conter pelo menos 8 caracteres, incluindo uma letra maiúscula, uma letra minúscula, um caractere especial e um número.',
            'password_confirmation.required' => 'O campo confirmação de senha é obrigatório.',
            'password_confirmation.same' => 'As senhas digitadas não coincidem.',
        ]);

        // vamos criar um novo usuario definido um token de verificação de email
        $user = new User();
        $user->username = $request->input('username');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->token = Str::random(64); // token de verificação

        // gerar link
        $confirmation_link = route('new_user_confirmation', ['token' => $user->token]);

        // enviar email de confirmação
        $result = Mail::to($user->email)
            ->send(new NewUserConfirmation(
                username: $user->username,
                confirmation_link: $confirmation_link
            ));

        // verificar se houve falha no envio
        if (!$result) {
            return back()->withInput()
                ->with('server_error', 'Erro no servidor ao enviar o e-mail de confirmação. Por favor, tente novamente mais tarde.');
        }


        // guardar o user no banco

        $user->save();

        // apresentar view de sucesso
        return view('auth.email_sent', ['email' => $user->email]);
    }

    public function new_user_confirmation($token)
    {
        // verificar se o token é válido
        $user = User::where('token', $token)->first();
        if (!$user) {
            return redirect()->route('login')
                ->with('invalid_token', 'Token de verificação inválido. Por favor, registre-se novamente.');
        }

        // ativar o user
        $user->email_verified_at = Carbon::now();
        $user->token = null; // limpar o token
        $user->active = true;
        $user->save();

        // autenticar o user automaticamente
        Auth::login($user);

        // rapresentar uma mensagem de sucesso
        return view('auth.new_user_confirmation');
    }

    public function profile(): View
    {
        return view('auth.profile');
    }

    public function change_password(Request $request)
    {
        // lógica para atualizar o perfil do usuário
        // form de validação
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|max:32|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/|different:current_password',
            'new_password_confirmation' => 'required|same:new_password',
        ],
        [
            'current_password.required' => 'A senha atual é obrigatória.',
            'new_password.required' => 'A nova senha é obrigatória.',
            'new_password.min' => 'A nova senha deve ter no mínimo :min caracteres.',
            'new_password.max' => 'A nova senha deve ter no máximo :max caracteres.',
            'new_password.regex' => 'A nova senha deve conter pelo menos 8 caracteres, incluindo uma letra maiúscula, uma letra minúscula, um caractere especial e um número.',
            'new_password.different' => 'A nova senha deve ser diferente da senha atual.',
            'new_password_confirmation.required' => 'O campo confirmação de nova senha é obrigatório.',
            'new_password_confirmation.same' => 'As novas senhas digitadas não coincidem.',
        ]);

        // verificar se a senha atual está correta
        if (!password_verify($request->current_password , Auth::user()->password)) {
            return back()
                ->with('server_error', 'A senha atual está incorreta. Por favor, tente novamente.');
        }

        // atualizar a senha na base de dados
        $user = Auth::user();
        $user->password = bcrypt($request->new_password);
        $user->save();

        //atualizar a sessão do usuário
        Auth::user()->password = $request->new_password;

        // apresentar uma mensagem de sucesso
        return redirect()->route('profile')
            ->with('success', 'Senha alterada com sucesso.');

    }

    public function forgot_password(): View
    {
        return view('auth.forgot_password');
    }

    public function send_reset_password_link(Request $request)
    {
        // validação do form
        $request->validate([
            'email' => 'required|email',
        ],
        [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'O e-mail deve ser um endereço de e-mail válido.',
        ]);


        $generec_message = 'Se o e-mail informado estiver cadastrado em nossa base de dados, um link para redefinição de senha foi enviado. Por favor, verifique sua caixa de entrada.';

        // verificar se o email existe
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()
                ->with('server_message', $generec_message);
        }

        // criar o link com o token para envio por email
        $user->token = Str::random(64);

        $token_link = route('reset_password', ['token' => $user->token]);

        // enviar o email com o link de redefinição de senha
        $result = Mail::to($user->email)->send(new ResetPassword($user->username, $token_link));

        // verificar se houve falha no envio
        if (!$result) {
            return back()
                ->with('server_error', 'Erro ao enviar o e-mail de redefinição de senha. Por favor, tente novamente mais tarde.');
        }

        // salvar o token no banco
        $user->save();


        return back()
            ->with('server_message', $generec_message);



    }

    public function reset_password($token): View|RedirectResponse
    {
        // verificar se o token é válido
        $user = User::where('token', $token)->first();
        if (!$user) {
            return redirect()->route('login');
        }

        return view('auth.reset_password', ['token' => $token]);
    }

    public function reset_password_update(Request $request): RedirectResponse
    {
        // validação do form
        $request->validate([
            'token' => 'required',
            'new_password' => 'required|min:8|max:32|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            'new_password_confirmation' => 'required|same:new_password',
        ],
        [
            // 'token.required' => 'Token inválido.',
            'new_password.required' => 'A nova senha é obrigatória.',
            'new_password.min' => 'A nova senha deve ter no mínimo :min caracteres.',
            'new_password.max' => 'A nova senha deve ter no máximo :max caracteres.',
            'new_password.regex' => 'A nova senha deve conter pelo menos 8 caracteres, incluindo uma letra maiúscula, uma letra minúscula, um caractere especial e um número.',
            'new_password_confirmation.required' => 'O campo confirmação de nova senha é obrigatório.',
            'new_password_confirmation.same' => 'As novas senhas digitadas não coincidem.',
        ]);

        // verificar se o token é válido
        $user = User::where('token', $request->token)->first();
        if (!$user) {
            return redirect()->route('login');
        }

        // atualizar a senha
        $user->password = bcrypt($request->new_password);
        $user->token = null; // limpar o token
        $user->save();

        // redirecionar para o login com mensagem de sucesso
        return redirect()->route('login')
            ->with('success', 'Senha redefinida com sucesso. Por favor, faça login com sua nova senha.');


    }

    public function delete_account(Request $request): RedirectResponse
    {
        //Validação do form
        $request->validate([
            'delete_confirmation' => 'required|in:DELETE',
        ],
        [
            'delete_confirmation.required' => 'Você deve escrever "DELETE" para confirmar a exclusão da conta.',
            'delete_confirmation.in' => 'O texto digitado não corresponde a "DELETE".',
        ]);


        // remover a conta do usuario (hard delete e soft delete)
        // soft delete
        $user = Auth::user();
        $user->delete();

        // hard delete - descomentar as linhas abaixo para ativar
        // $user = Auth::user();
        // $user->forceDelete();


        // logout do usuário
        Auth::logout();

        // redirecionar para a página de login com mensagem de sucesso
        return redirect()->route('login')
            ->with('account_deleted', 'Sua conta foi deletada com sucesso.');
    }

}
