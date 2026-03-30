<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Condominios_Accesos\bloqueo;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Condominios_Accesos\bloqueo>
 */
class BloqueoFactory extends Factory
{
    protected $model = bloqueo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sujeto = fake()->randomElement(['PERSONA', 'VEHICULO']);
        $identificador = $sujeto === 'PERSONA'
            ? fake()->unique()->bothify('ID-########')
            : strtoupper(fake()->unique()->bothify('???-####'));

        return [
            'sujeto_tipo' => $sujeto,
            'identificador' => $identificador,
            'nombre_referencia' => fake()->optional(0.7)->name(),
            'motivo' => fake()->sentence(),
            'incidente_id' => null,
            'autorizado_por' => User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id,
            'estatus' => fake()->randomElement(['ACTIVO', 'INACTIVO']),
        ];
    }
}
