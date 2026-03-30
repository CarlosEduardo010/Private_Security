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
        Schema::create('puntos_accesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitio_id')->nullable()->constrained('sitios')->onDelete('cascade');
            $table->string('nombre');
            $table->string('tipo');
            $table->string('ubicacion_desc')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puntos_accesos');
    }
};
