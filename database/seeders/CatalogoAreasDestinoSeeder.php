<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoAreasDestinoSeeder extends Seeder
{
    public function run(): void
    {
     $areas = [];

        for ($i = 1; $i <= 10; $i++) {
            $areas[] = [
                'nombre' => "Departamento $i",
                'tipo' => "CASA_DEPARTAMENTO",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('catalogo_areas_destino')->insert($areas);

    }
}