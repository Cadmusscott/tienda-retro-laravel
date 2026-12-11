<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si no está logueado o su rol no es 'admin', lo pateamos al login de admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('admin.login')->withErrors(['email' => 'Acceso denegado. Se requieren permisos de administrador.']);
        }

        return $next($request);
    }
}
