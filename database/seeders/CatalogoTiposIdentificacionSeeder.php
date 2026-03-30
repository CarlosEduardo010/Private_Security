<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoTiposIdentificacionSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nombre' => 'INE / IFE', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Licencia de Conducir', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Credencial de Empresa', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'ACCESO_INQUILINO', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'ACCESO_FAMILIAR', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('catalogo_tipos_identificacion')->insert($tipos);
    }
}