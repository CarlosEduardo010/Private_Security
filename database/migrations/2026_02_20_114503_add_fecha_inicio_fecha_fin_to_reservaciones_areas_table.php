<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservaciones_areas', function (Blueprint $table) {
            $table->timestamp('fecha_inicio')->nullable()->after('area_id');
            $table->timestamp('fecha_fin')->nullable()->after('fecha_inicio');
        });

        DB::table('reservaciones_areas')
            ->whereNull('fecha_inicio')
            ->update(['fecha_inicio' => DB::raw('fecha_apartada')]);

        DB::table('reservaciones_areas')
            ->whereNull('fecha_fin')
            ->update(['fecha_fin' => DB::raw('fecha_apartada')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservaciones_areas', function (Blueprint $table) {
            $table->dropColumn(['fecha_inicio', 'fecha_fin']);
        });
    }
};
