<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Verificamos usando la guardia 'admin'
        if (!Auth::guard('admin')->check() || Auth::guard('admin')->user()->role !== 'admin') {
            return redirect()->route('admin.login')->withErrors(['email' => 'Acceso denegado. Se requieren permisos de administrador.']);
        }

        return $next($request);
    }
}
