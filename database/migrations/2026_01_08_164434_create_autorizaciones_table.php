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
        Schema::create('autorizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo'); // Peatonal/vehicular/mixta
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade')->nullable();
            $table->foreignId('vehiculo_id')->constrained('vehiculos')->onDelete('cascade')->nullable();
            $table->foreignId('autorizante_id')->nullable()->constrained('autorizantes')->onDelete('set null');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->string('status'); //vigente/expirada/cancelada
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autorizaciones');
    }
};
