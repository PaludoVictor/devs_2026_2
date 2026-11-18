<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'user' => 'required|string',
            'password' => 'required|string',
        ], [
            'user.required' => 'O campo Usuário é obrigatório.',
            'password.required' => 'O campo Senha é obrigatório.',
        ]);

        $login = $credentials['user'];
        $password = $credentials['password'];

        if (
            Auth::attempt(['name' => $login, 'password' => $password]) ||
            Auth::attempt(['email' => $login, 'password' => $password])
        ) {
            $request->session()->regenerate();

            return redirect()->intended('/')->with('success', 'Login realizado com sucesso!');
        }

        return back()->withErrors([
            'user' => 'Usuário ou senha inválidos.',
        ])->onlyInput('user');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sessão encerrada com sucesso.');
    }
}
