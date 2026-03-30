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
        Schema::table('catalogo_areas_destino', function (Blueprint $table) {
            if (!Schema::hasColumn('catalogo_areas_destino', 'foto_path')) {
                $table->string('foto_path')->nullable()->after('activo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catalogo_areas_destino', function (Blueprint $table) {
            if (Schema::hasColumn('catalogo_areas_destino', 'foto_path')) {
                $table->dropColumn('foto_path');
            }
        });
    }
};
