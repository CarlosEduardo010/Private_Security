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
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('motivo_id')->nullable()->constrained('catalogo_motivos_visita')->onDelete('set null');
            $table->foreignId('area_destino_id')->nullable()->constrained('catalogo_areas_destino')->onDelete('set null');
            $table->foreignId('autorizacion_id')->nullable()->constrained('autorizaciones'); 
            $table->foreignId('punto_acceso_id')->nullable()->constrained('puntos_accesos');
            $table->foreignId('guardia_entrada_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('guardia_salida_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_hora_entrada')->nullable();
            $table->timestamp('fecha_hora_salida')->nullable();
            $table->string('status')->default('ACTIVA'); 
            $table->text('observaciones')->nullable();
            $table->string('qr_token')->unique()->nullable(); // Para generación de QR
            $table->timestamp('valida_desde')->nullable();
            $table->timestamp('valida_hasta')->nullable();
            $table->timestamp('qr_usado_en')->nullable();
            $table->foreignId('recepcionista_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
