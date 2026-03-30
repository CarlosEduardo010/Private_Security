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
        Schema::create('sitio_inquilino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_destino_id')
                  ->constrained('catalogo_areas_destino')
                  ->cascadeOnDelete();
            $table->foreignId('inquilino_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            // El día del mes en que vence su pago (ej: 5, 10, 15)
            $table->integer('dia_pago_vencimiento')->default(5); 
            
            $table->date('fecha_asignacion')->default(now());
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sitio_inquilino');
    }
};
