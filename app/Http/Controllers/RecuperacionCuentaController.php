<?php

namespace App\Http\Controllers;

use App\Models\RecuperacionCuenta;
use Illuminate\Http\Request;

class RecuperacionCuentaController extends Controller
{
    public function create()
    {
        return view('auth.recuperar-cuenta');
    }

public function store(Request $request)
{
    $request->validate([
        'correo' => 'required|email',
        'tipo_problema' => 'required|in:Olvidé mi contraseña,Olvidé mi usuario',
        'ultima_contrasena' => 'nullable|string', // Opcional, solo si aplica
    ]);

    RecuperacionCuenta::create($request->all());

    return redirect()->route('login')->with('status', 'Solicitud enviada. Un administrador revisará tu caso.');
    }
}
