<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Exibo minha view de login
    public function showLogin() 
    {
        return view('auth.login');
    }

    // Recebo os dados do formulário de login
    public function login(Request $request) 
    {
        // Validação simpleszinha direto no método 
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // O AuthAttempt tenta autenticar o usuário com as credenciais fornecidas
        if (Auth::attempt($credentials)) 
        {
            $request->session()->regenerate();

            return redirect()->intended(route('user.index'));
        }
        return back()->withErrors([
            'email' => 'As credenciais fornecidas estão incorretas.',
        ])->OnlyImput('email');
    }

    public function logout(Request $request) 
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('login'));
    }
}
