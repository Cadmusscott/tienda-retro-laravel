<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Mostrar el formulario de login de admin
    public function showLogin()
    {
        // Si ya está logueado, lo mandamos al panel
        if (Auth::check()) {
            return redirect()->route('admin.resumen');
        }
        return view('admin.auth.login');
    }

    // Procesar el login del admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // Verificamos si es admin
            if (Auth::user()->role === 'admin') {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.resumen'));
            } else {
                // Si es cliente, cerramos la sesión y lanzamos error
                Auth::logout();
                return back()->withErrors(['email' => 'No tienes permisos de administrador.']);
            }
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }
}
