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
    Schema::table('pago_sitio', function (Blueprint $table) {
        // Almacenará la ruta del archivo (imagen o PDF)
        $table->string('comprobante_path')->nullable()->after('pagado');
    });
}

public function down(): void
{
    Schema::table('pago_sitio', function (Blueprint $table) {
        $table->dropColumn('comprobante_path');
    });
}
};
