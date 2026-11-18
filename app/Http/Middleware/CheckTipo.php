<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTipo
{
    public function handle(Request $request, Closure $next, string ...$tipos): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!in_array(Auth::user()->tipo, $tipos, true)) {
            return redirect('/')->with('error', 'Acesso não autorizado para o seu perfil.');
        }

        return $next($request);
    }
}
