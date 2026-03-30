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
        Schema::create('pago_sitio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sitio_inquilino_id')->constrained('sitio_inquilino');
            $table->decimal('monto_pagado', 10, 2);
            $table->integer('mes_correspondiente');
            $table->integer('anio_correspondiente');
            $table->boolean('pagado')->default(false);
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pago_sitio');
    }
};
