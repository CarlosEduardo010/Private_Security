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
        Schema::create('evidencias_acceso', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_ref');// visita/acceso_vehicular/incidente
            $table->unsignedBigInteger('ref_id');
            $table->string('archivo_url');
            $table->string('tipo_archivo'); //foto/video/otro
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidencias_acceso');
    }
};
