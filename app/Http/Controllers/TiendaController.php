<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Juego::query();

        // Búsqueda inteligente para clientes
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'like', "%{$buscar}%")
                  ->orWhere('consola', 'like', "%{$buscar}%");
            });
        }

        $juegos = $query->orderBy('id', 'desc')->get();

        return view('Tienda.index', compact('juegos'));
    }

    public function comprar(Request $request)
    {
        // 1. Verificar que esté logueado
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para comprar.');
        }

        // 2. Evitar que un ADMIN compre (los admins no son clientes)
        if (Auth::user()->role === 'admin') {
            return redirect()->route('tienda.index')->with('error', 'Los administradores no pueden realizar compras. Inicia sesión como cliente.');
        }

        $request->validate([
            'juego_id' => 'required|exists:juegos,id',
            'tarjeta' => 'required|string|min:16',
            'ci' => 'required|string',
            'cvc' => 'required|string|min:3',
            'vencimiento' => 'required|string',
            'titular' => 'required|string',
        ]);

        $juego = Juego::findOrFail($request->juego_id);

        // Generar código de ticket
        $ultimoTicket = Ticket::orderBy('id', 'desc')->first();
        $siguienteNumero = $ultimoTicket ? $ultimoTicket->id + 1 : 1;
        $codigo = 'SOL' . date('Y') . '-' . str_pad($siguienteNumero, 6, '0', STR_PAD_LEFT);

        // Guardar la tarjeta de forma segura
        $tarjetaEnmascarada = '**** **** **** ' . substr($request->tarjeta, -4);

        // Crear el ticket de compra
        Ticket::create([
            'codigo' => $codigo,
            'tipo' => 'Compra de Juego',
            'nombre_usuario' => Auth::user()->name,
            'correo' => Auth::user()->email,
            'descripcion' => "Compra del juego: {$juego->titulo} ({$juego->consola}). Precio: $" . number_format($juego->precio_usd, 2),
            'estado' => 'Pendiente',
            'juego_id' => $juego->id,
            'datos_tarjeta' => "Titular: {$request->titular} | CI: {$request->ci} | Tarjeta: {$tarjetaEnmascarada} | Vence: {$request->vencimiento}"
        ]);

        return redirect()->route('tienda.index')->with('success', '¡Compra registrada! Tu ticket es: ' . $codigo . '. Un administrador verificará tu pago.');
    }
}
