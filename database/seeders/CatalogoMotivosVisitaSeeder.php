<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogoMotivosVisitaSeeder extends Seeder
{
    public function run(): void
    {
        $motivos = [
            ['nombre' => 'Reunión de Trabajo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Mantenimiento / Servicio Técnico', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Entrega de Paquetería', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Entrevista Laboral', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Visita Personal', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Proveedor / Ventas', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('catalogo_motivos_visita')->insert($motivos);
    }
}