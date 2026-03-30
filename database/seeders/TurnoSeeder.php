<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TurnoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $turnos = [
            [
                'nombre' => 'Matutino',
                'hora_inicio' => '06:00:00',
                'hora_fin' => '14:00:00',
                'activo' => true,
            ],
            [
                'nombre' => 'Vespertino',
                'hora_inicio' => '14:00:00',
                'hora_fin' => '22:00:00',
                'activo' => true,
            ],
            [
                'nombre' => 'Nocturno',
                'hora_inicio' => '22:00:00',
                'hora_fin' => '06:00:00',
                'activo' => true,
            ],
        ];
        DB::table('turnos')->insert($turnos);
    }
}
