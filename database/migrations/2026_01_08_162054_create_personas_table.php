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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('telefono')->nullable();
            $table->foreignId('empresa_id')->nullable()->constrained('catalogo_empresas')->onDelete('set null');
            $table->foreignId('tipo_identificacion_id')->nullable()->constrained('catalogo_tipos_identificacion')->onDelete('set null');
            $table->string('identificacion_folio')->nullable();
            $table->string('foto_url')->nullable();
          //  $table->string('tipo_persona')->default('VISITANTE');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
