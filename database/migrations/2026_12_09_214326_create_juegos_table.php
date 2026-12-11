<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('juegos', function (Blueprint $table) {
    $table->id();
    $table->string('codigo')->unique(); // Ej: JUE-001
    $table->string('titulo');
    $table->string('consola');
    $table->integer('anio');
    $table->string('categoria');
    $table->text('descripcion')->nullable();
    $table->integer('stock')->default(0); // Cantidad disponible
    $table->decimal('precio_usd', 10, 2); // Precio en dólares
    $table->string('imagen_frente')->nullable();
    $table->string('imagen_reverso')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juegos');
    }
};
