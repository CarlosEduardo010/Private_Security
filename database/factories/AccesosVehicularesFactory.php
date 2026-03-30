<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculos\accesos_vehiculares;
use App\Models\Vehiculos\vehiculos;
use App\Models\Usuarios\persona;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehiculos\accesos_vehiculares>
 */
class AccesosVehicularesFactory extends Factory
{
    protected $model = accesos_vehiculares::class;

    public function definition(): array
    {
        $vehiculoId = vehiculos::query()->inRandomOrder()->value('id') ?? vehiculos::factory()->create()->id;
        $conductorId = persona::query()->inRandomOrder()->value('id') ?? persona::factory()->create()->id;
        $motivoId = catalogo_motivos_visita::query()->inRandomOrder()->value('id');
        $areaId = catalogo_areas_destino::query()->inRandomOrder()->value('id');
        $puntoId = puntos_acceso::query()->inRandomOrder()->value('id');
        $guardiaId = User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id;

        return [
            'folio' => 'V-VEH-' . now()->format('ymd') . '-' . strtoupper(fake()->unique()->bothify('?#?')),
            'vehiculo_id' => $vehiculoId,
            'conductor_persona_id' => $conductorId,
            'motivo_id' => $motivoId,
            'area_destino_id' => $areaId,
            'autorizacion_id' => null,
            'punto_acceso_id' => $puntoId,
            'guardia_entrada_id' => $guardiaId,
            'guardia_salida_id' => null,
            'fecha_hora_entrada' => now(),
            'fecha_hora_salida' => null,
            'status' => 'ACTIVA',
            'cajon_asignado' => fake()->optional(0.3)->randomElement(['A1', 'A2', 'B1', 'B2', 'C1']),
            'observaciones' => fake()->optional(0.2)->sentence(),
        ];
    }
}
