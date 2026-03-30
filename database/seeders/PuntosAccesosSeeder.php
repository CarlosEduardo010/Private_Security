<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PuntosAccesosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $puntos = [
            [
                'nombre' => 'Acceso Principal (Caseta A)',
                'tipo' => 'MIXTO',
                'ubicacion_desc' => 'Entrada general para residentes y visitantes.',
                'activo' => true,
                'sitio_id' => null, 
            ],
            [
                'nombre' => 'Acceso de Servicio (Caseta B)',
                'tipo' => 'MIXTO',
                'ubicacion_desc' => 'Entrada lateral para proveedores y personal externo.',
                'activo' => true,
                'sitio_id' => null,
            ],
            [
                'nombre' => 'Entrada Vehicular (Puerta Sur)',
                'tipo' => 'VEHICULAR',
                'ubicacion_desc' => 'Exclusivo para vehículos con TAG o residentes.',
                'activo' => true,
                'sitio_id' => null,
            ],
            [
                'nombre' => 'Entrada Peatonal (Andador Central)',
                'tipo' => 'PEATONAL',
                'ubicacion_desc' => 'Acceso exclusivo a pie con identificación.',
                'activo' => true,
                'sitio_id' => null,
            ],
        ];

        DB::table('puntos_accesos')->insert($puntos);
    }
}
