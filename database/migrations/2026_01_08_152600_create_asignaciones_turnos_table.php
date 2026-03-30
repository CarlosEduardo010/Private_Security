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
        Schema::create('asignaciones_turno', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turno_id')->constrained('turnos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('punto_acceso_id')->constrained('puntos_accesos')->onDelete('cascade');
            $table->date('fecha');
            $table->string('rol_operativo');//Guardia/Supervisor
            $table->timestamps();
            $table->unique(['user_id', 'fecha', 'turno_id'], 'user_turno_unico');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignaciones_turno');
    }
};
