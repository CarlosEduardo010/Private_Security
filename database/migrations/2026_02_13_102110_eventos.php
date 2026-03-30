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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendario_id')
                  ->constrained('calendarios')
                  ->cascadeOnDelete();
            $table->string('titulo'); // 
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin')->nullable();
            $table->boolean('es_dia_completo')->default(false);
            $table->boolean('es_publico')->default(false);
            $table->string('ubicacion')->nullable();
            $table->string('etiqueta', 50);
            $table->string('color_etiqueta');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
