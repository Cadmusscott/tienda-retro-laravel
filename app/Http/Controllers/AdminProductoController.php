<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductoController extends Controller
{
    // Listar y buscar juegos
    public function index(Request $request)
    {
        $query = Juego::query();

        // Filtro de búsqueda (por código, título o consola)
        if ($request->filled('buscar')) {
            $buscar = $request->input('buscar');
            $query->where(function($q) use ($buscar) {
                $q->where('codigo', 'like', "%{$buscar}%")
                  ->orWhere('titulo', 'like', "%{$buscar}%")
                  ->orWhere('consola', 'like', "%{$buscar}%");
            });
        }

        // Filtro por consola (si lo agregamos al select)
        if ($request->filled('consola')) {
            $query->where('consola', $request->input('consola'));
        }

        $juegos = $query->orderBy('id', 'desc')->get();
        return view('admin.productos', compact('juegos'));
    }

    // Guardar nuevo juego
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'consola' => 'required|string|max:50',
            'anio' => 'required|integer',
            'categoria' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'precio_usd' => 'required|numeric|min:0',
            'imagen_frente' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('imagen_frente');

        // Generar código
        $ultimoJuego = Juego::orderBy('id', 'desc')->first();
        $siguienteId = $ultimoJuego ? $ultimoJuego->id + 1 : 1;
        $data['codigo'] = 'JUE-' . str_pad($siguienteId, 3, '0', STR_PAD_LEFT);

        // Guardar imagen
        if ($request->hasFile('imagen_frente')) {
            $path = $request->file('imagen_frente')->store('juegos', 'public');
            $data['imagen_frente'] = $path;
        }

        Juego::create($data);

        return redirect()->route('admin.productos')->with('success', 'Juego agregado exitosamente.');
    }

    // Actualizar un juego existente
    public function update(Request $request, Juego $producto)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'consola' => 'required|string|max:50',
            'anio' => 'required|integer',
            'categoria' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'precio_usd' => 'required|numeric|min:0',
            'imagen_frente' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('imagen_frente');

        // Si subió una nueva imagen, borrar la vieja y guardar la nueva
        if ($request->hasFile('imagen_frente')) {
            if ($producto->imagen_frente) {
                Storage::disk('public')->delete($producto->imagen_frente);
            }
            $path = $request->file('imagen_frente')->store('juegos', 'public');
            $data['imagen_frente'] = $path;
        }

        $producto->update($data);

        return redirect()->route('admin.productos')->with('success', 'Juego actualizado exitosamente.');
    }

    // Obtener tasa BCV
    public function tasaBcv()
    {
        $response = file_get_contents('https://ve.dolarapi.com/v1/dolares/oficial');
        $data = json_decode($response, true);
        return response()->json(['tasa' => $data['promedio'] ?? 0]);
    }
}
