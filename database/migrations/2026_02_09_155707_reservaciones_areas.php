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
        Schema::create('reservaciones_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('punto_acceso_id')->nullable()->constrained('puntos_accesos')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('area_id')->nullable()->constrained('catalogo_areas_destino')->onDelete('cascade');
            $table->timestamp('fecha_apartada');
            $table->string('estado'); //PENDIENTE, ACTIVO, CERRADO
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(table: 'reservaciones_areas');
    }
};
