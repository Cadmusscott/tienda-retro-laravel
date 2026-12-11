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
    Schema::create('recuperacion_cuentas', function (Blueprint $table) {
    $table->id();
    $table->string('correo'); // Correo de contacto
    $table->enum('tipo_problema', ['Olvidé mi contraseña', 'Olvidé mi usuario']); // El nuevo campo
    $table->string('ultima_contrasena')->nullable(); // Opcional, solo si olvidó la contraseña
    $table->enum('estado', ['Pendiente', 'Aprobado', 'Rechazado'])->default('Pendiente');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recuperacion_cuentas');
    }
};
