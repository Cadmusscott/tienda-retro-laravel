<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    use HasFactory;

        protected $fillable = ['user_id', 'receptor_id', 'contenido'];

        public function emisor()
        {
            return $this->belongsTo(User::class, 'user_id');
        }

        public function receptor()
        {
            return $this->belongsTo(User::class, 'receptor_id');
        }
}
