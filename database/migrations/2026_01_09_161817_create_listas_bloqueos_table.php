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
        Schema::create('bloqueos', function (Blueprint $table) {
        $table->id();
        $table->string('sujeto_tipo'); // PERSONA o VEHICULO
        $table->string('identificador')->unique(); // DNI o Placa
        $table->string('nombre_referencia')->nullable();
        $table->text('motivo');
        $table->foreignId('incidente_id')->nullable()->constrained('incidentes');
        $table->foreignId('autorizado_por')->constrained('users');
        $table->string('estatus')->default('ACTIVO');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloqueos');
    }
};
