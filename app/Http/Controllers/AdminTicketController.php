<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::query();

        // 1. Filtro de búsqueda (Código, Usuario, Correo)
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                  ->orWhere('nombre_usuario', 'like', "%{$buscar}%")
                  ->orWhere('correo', 'like', "%{$buscar}%");
            });
        }

        // 2. Filtro por Fecha
        if ($request->filled('fecha')) {
            $query->whereDate('created_at', $request->input('fecha'));
        }

        // 3. Filtro por Estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();

        return view('admin.tickets', compact('tickets'));
    }

    // ESTA ES LA FUNCIÓN QUE FALTABA
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'estado' => 'required|in:Aprobado,Rechazado,Completado',
            'respuesta_admin' => 'nullable|string'
        ]);

        $ticket->update([
            'estado' => $request->estado,
            'respuesta_admin' => $request->respuesta_admin
        ]);

        return redirect()->back()->with('success', 'Ticket actualizado correctamente.');
    }
}
