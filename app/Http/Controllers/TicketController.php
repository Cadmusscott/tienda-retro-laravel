<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Mostrar formulario
    public function create()
    {
        return view('auth.crear-ticket');
    }

    // Guardar ticket
    public function store(Request $request)
    {
        $request->validate([
            'nombre_usuario' => 'required|string|max:255',
            'correo' => 'required|email',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
        ]);

        // Generar código único (SOL2026-000001)
        $ultimoTicket = Ticket::orderBy('id', 'desc')->first();
        $siguienteNumero = $ultimoTicket ? $ultimoTicket->id + 1 : 1;
        $codigo = 'SOL' . date('Y') . '-' . str_pad($siguienteNumero, 6, '0', STR_PAD_LEFT);

        Ticket::create(array_merge($request->all(), ['codigo' => $codigo]));

        return redirect()->route('login')->with('status', 'Ticket creado. Código: ' . $codigo . '. Un administrador lo revisará.');
    }
}
