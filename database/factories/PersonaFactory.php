<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Usuarios\persona;
use App\Models\Catalogos\catalogo_empresas;
use App\Models\Catalogos\catalogo_tipos_identificacion;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Usuarios\persona>
 */
class PersonaFactory extends Factory
{
    protected $model = persona::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellidos' => fake()->lastName() . ' ' . fake()->lastName(),
            'telefono' => fake()->optional(0.6)->phoneNumber(),
            'empresa_id' => catalogo_empresas::query()->inRandomOrder()->value('id'),
            'tipo_identificacion_id' => catalogo_tipos_identificacion::query()->inRandomOrder()->value('id'),
            'identificacion_folio' => fake()->optional(0.7)->bothify('??########'),
            'activo' => true,
        ];
    }
}
