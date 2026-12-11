<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        // Si ya está logueado como admin, lo mandamos al panel
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.resumen');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Usamos explícitamente la guardia 'admin'
        if (Auth::guard('admin')->attempt($credentials)) {
            if (Auth::guard('admin')->user()->role === 'admin') {
                $request->session()->regenerate();

                return redirect()->route('admin.resumen');
            } else {
                Auth::guard('admin')->logout();

                return back()->withErrors(['email' => 'No tienes permisos de administrador.']);
            }
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    // 3. Método para cerrar sesión solo del admin
    public function logout(Request $request)
    {
        // Cierra solo la sesión de admin. La de cliente (si está abierta) se conserva.
        Auth::guard('admin')->logout();

        if (Auth::guard('web')->check()) {
            $request->session()->regenerate();
        } else {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('admin.login');
    }
}
