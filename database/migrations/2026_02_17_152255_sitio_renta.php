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
        Schema::create('sitio_renta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_destino_id')
                  ->constrained('catalogo_areas_destino')
                  ->cascadeOnDelete();
            $table->enum('tipo', ['mensual', 'dia', 'hora']); // Así solo permite estas 3 opciones            $table->decimal('costo', 10, 2);
            $table->decimal('costo', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sitio_renta');
    }
};
