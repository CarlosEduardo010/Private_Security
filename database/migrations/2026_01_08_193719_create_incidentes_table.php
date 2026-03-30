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
        Schema::create('incidentes', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('punto_acceso_id')->nullable()->constrained('puntos_accesos')->onDelete('set null');
            $table->foreignId('visita_id')->nullable()->constrained('visitas')->onDelete('set null');
            $table->foreignId('acceso_vehicular_id')->nullable()->constrained('accesos_vehiculares')->onDelete('set null');
            $table->foreignId('reportado_por_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('tipo'); //altercado/objeto/robo/acceso_denegado/otro
            $table->string('prioridad'); //baja/media/alta
            $table->text('descripcion'); 
            $table->string('status'); //abierto/seguimiento/cerrado
            $table->timestamp('fecha_hora')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidentes');
    }
};
