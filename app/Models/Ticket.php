<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
 protected $fillable = [
    'codigo', 'tipo', 'nombre_usuario', 'correo', 'descripcion', 'estado',
    'respuesta_admin', 'juego_id', 'datos_tarjeta'
];

}
