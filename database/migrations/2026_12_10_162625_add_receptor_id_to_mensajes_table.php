<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('mensajes', function (Blueprint $table) {
        $table->foreignId('receptor_id')->nullable()->constrained('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('mensajes', function (Blueprint $table) {
        $table->dropForeign(['receptor_id']);
        $table->dropColumn('receptor_id');
    });
}

};
