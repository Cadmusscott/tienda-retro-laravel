<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function resumen()
    {
        // 1. Datos para las Tarjetas
        $totalJuegos = Juego::count();
        $totalStock = Juego::sum('stock');
        $totalUsuarios = User::where('role', 'cliente')->count();
        $totalTickets = Ticket::count();
        $ticketsPendientes = Ticket::where('estado', 'Pendiente')->count();

        // 2. Datos para la Gráfica Principal (Últimos 7 días)
        $ultimos7Dias = collect(range(6, 0))->map(function($days) {
            $date = now()->subDays($days)->format('Y-m-d');
            return [
                'fecha' => $date,
                'usuarios' => User::where('role', 'cliente')->whereDate('created_at', $date)->count(),
                'juegos' => Juego::whereDate('created_at', $date)->count(),
                'tickets' => Ticket::whereDate('created_at', $date)->count(),
            ];
        });

        // Separamos los datos para Chart.js
        $labels = $ultimos7Dias->pluck('fecha')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->toArray();
        $dataUsuarios = $ultimos7Dias->pluck('usuarios')->toArray();
        $dataJuegos = $ultimos7Dias->pluck('juegos')->toArray();
        $dataTickets = $ultimos7Dias->pluck('tickets')->toArray();

        // 3. Datos para la Gráfica de Top (Juegos con más stock)
        $topJuegos = Juego::orderBy('stock', 'desc')->take(5)->get();
        $topJuegosLabels = $topJuegos->pluck('titulo')->toArray();
        $topJuegosData = $topJuegos->pluck('stock')->toArray();

        return view('admin.resumen', compact(
            'totalJuegos', 'totalStock', 'totalUsuarios', 'totalTickets', 'ticketsPendientes',
            'labels', 'dataUsuarios', 'dataJuegos', 'dataTickets',
            'topJuegosLabels', 'topJuegosData'
        ));
    }

    // Métodos de las otras páginas (los dejamos por si acaso)
    public function productos() { return view('admin.productos'); }
    public function mensajes() { return view('admin.mensajes'); }
    public function tickets() { return view('admin.tickets'); }
}
