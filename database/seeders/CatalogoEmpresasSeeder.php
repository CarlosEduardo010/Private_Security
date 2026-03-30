<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoEmpresasSeeder extends Seeder
{
    public function run(): void
    {
        $empresas = [
            [
                'nombre' => 'Visitante Particular',
                'rfc' => null,
                'contacto' => 'N/A',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Servicios de Logística Express S.A.',
                'rfc' => 'SLE900101ABC',
                'contacto' => 'Juan Pérez',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Mantenimiento Integral S.V.',
                'rfc' => 'MIS120520XYZ',
                'contacto' => 'Ing. María García',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        DB::table('catalogo_empresas')->insert($empresas);
    }
}