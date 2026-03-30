<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Evidencias_Incidentes\incidentes;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evidencias_Incidentes\incidentes>
 */
class IncidentesFactory extends Factory
{
    protected $model = incidentes::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $puntoId = puntos_acceso::query()->inRandomOrder()->value('id');
        $reportadoId = User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id;
        $tipo = fake()->randomElement(['ACCESO_DENEGADO', 'ALTERCADO', 'OBJETO', 'ROBO', 'OTRO']);

        return [
            'folio' => 'INC-' . fake()->unique()->bothify('########'),
            'punto_acceso_id' => $puntoId,
            'visita_id' => null,
            'acceso_vehicular_id' => null,
            'reportado_por_id' => $reportadoId,
            'tipo' => $tipo,
            'prioridad' => fake()->randomElement(['BAJA', 'MEDIA', 'ALTA']),
            'descripcion' => fake()->sentence(),
            'status' => fake()->randomElement(['ABIERTO', 'SEGUIMIENTO', 'CERRADO']),
            'fecha_hora' => now(),
        ];
    }
}
