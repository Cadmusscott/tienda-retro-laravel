<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juego extends Model
{
    protected $fillable = [
    'codigo', 'titulo', 'consola', 'anio', 'categoria', 'descripcion',
    'stock', 'precio_usd', 'imagen_frente', 'imagen_reverso'
    ];
}
