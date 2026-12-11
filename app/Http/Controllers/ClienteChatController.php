<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClienteChatController extends Controller
{
    // Obtener la lista de administradores con los que puede chatear
    public function contactos()
    {
        // Buscamos a los usuarios que tienen el rol 'admin'
        $admins = User::where('role', 'admin')->get();
        return response()->json($admins);
    }

    // Obtener los mensajes de una conversación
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

    // Enviar mensaje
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
