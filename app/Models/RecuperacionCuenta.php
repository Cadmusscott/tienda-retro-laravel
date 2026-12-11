<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecuperacionCuenta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_usuario',
        'correo',
        'tipo_problema',
        'ultima_contrasena',
        'estado',
    ];
}
