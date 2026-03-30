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
        Schema::create('accesos_vehiculares', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('vehiculo_id')->constrained('vehiculos')->onDelete('cascade');
            $table->foreignId('conductor_persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('motivo_id')->nullable()->constrained('catalogo_motivos_visita')->onDelete('set null');
            $table->foreignId('area_destino_id')->nullable()->constrained('catalogo_areas_destino')->onDelete('set null');
            $table->foreignId('autorizacion_id')->nullable()->constrained('autorizaciones')->onDelete('set null');
            $table->foreignId('punto_acceso_id')->nullable()->constrained('puntos_accesos')->onDelete('cascade');
            $table->foreignId('guardia_entrada_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('guardia_salida_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_hora_entrada');
            $table->timestamp('fecha_hora_salida')->nullable();
            $table->string('status'); //activo/cerrado/denegado
            $table->string('cajon_asignado')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accesos_vehiculares');
    }
};
