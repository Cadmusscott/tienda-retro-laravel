<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMensajeController extends Controller
{
    public function index()
    {
        // Trae todos los usuarios excepto el que está logueado
        $usuarios = User::where('id', '!=', Auth::id())->get();
        return view('admin.mensajes', compact('usuarios'));
    }

    // Obtener mensajes entre el admin logueado y el contacto seleccionado
    public function fetch($receptor_id)
    {
        $mi_id = Auth::id();

        $mensajes = Mensaje::where(function($q) use ($mi_id, $receptor_id) {
            $q->where('user_id', $mi_id)->where('receptor_id', $receptor_id);
        })->orWhere(function($q) use ($mi_id, $receptor_id) {
            $q->where('user_id', $receptor_id)->where('receptor_id', $mi_id);
        })->orderBy('created_at', 'asc')->get();

        return response()->json($mensajes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contenido' => 'required|string|max:1000',
            'receptor_id' => 'required|exists:users,id',
        ]);

        Mensaje::create([
            'user_id' => Auth::id(),
            'receptor_id' => $request->receptor_id,
            'contenido' => $request->contenido,
        ]);

        return response()->json(['success' => true]);
    }
}
