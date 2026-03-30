<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Visitas_bloqueos\visitas;
use App\Models\Usuarios\persona;
use App\Models\Catalogos\catalogo_motivos_visita;
use App\Models\Catalogos\catalogo_areas_destino;
use App\Models\Condominios_Accesos\puntos_acceso;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Visitas_bloqueos\visitas>
 */
class VisitasFactory extends Factory
{
    protected $model = visitas::class;

    public function definition(): array
    {
        $personaId = persona::query()->inRandomOrder()->value('id') ?? persona::factory()->create()->id;
        $motivoId = catalogo_motivos_visita::query()->inRandomOrder()->value('id');
        $areaId = catalogo_areas_destino::query()->inRandomOrder()->value('id');
        $puntoId = puntos_acceso::query()->inRandomOrder()->value('id');
        $guardiaId = User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id;

        return [
            'folio' => 'VIS-' . fake()->unique()->bothify('########'),
            'persona_id' => $personaId,
            'motivo_id' => $motivoId,
            'area_destino_id' => $areaId,
            'autorizacion_id' => null,
            'punto_acceso_id' => $puntoId,
            'guardia_entrada_id' => $guardiaId,
            'guardia_salida_id' => null,
            'fecha_hora_entrada' => now(),
            'fecha_hora_salida' => null,
            'status' => 'ACTIVA',
            'observaciones' => fake()->optional(0.2)->sentence(),
            'qr_token' => fake()->optional(0.4)->uuid(),
            'valida_desde' => null,
            'valida_hasta' => null,
            'qr_usado_en' => null,
            'recepcionista_id' => null,
        ];
    }
}
