<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); // Ej: SOL2026-000123
            $table->string('tipo'); // "Recuperación de cuenta" o "Problema con compra"
            $table->string('nombre_usuario')->nullable();
            $table->string('correo');
            $table->text('descripcion');
            $table->enum('estado', ['Pendiente', 'Aprobado', 'Rechazado', 'Completado'])->default('Pendiente');
            $table->text('respuesta_admin')->nullable();
            $table->foreignId('juego_id')->nullable()->constrained('juegos')->onDelete('set null');
            $table->string('datos_tarjeta')->nullable(); // Aquí guardaremos un resumen (ej. **** **** **** 1234)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
