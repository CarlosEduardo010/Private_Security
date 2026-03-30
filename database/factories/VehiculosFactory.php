<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculos\vehiculos;
use App\Models\Catalogos\catalogo_empresas;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehiculos\vehiculos>
 */
class VehiculosFactory extends Factory
{
    protected $model = vehiculos::class;

    public function definition(): array
    {
        return [
            'placa' => strtoupper(fake()->unique()->bothify('???-####')),
            'marca' => fake()->randomElement(['Nissan', 'Toyota', 'Ford', 'Chevrolet', 'Kia', 'Honda', 'Mazda']),
            'modelo' => fake()->bothify('??##'),
            'color' => fake()->safeColorName(),
            'tipo' => fake()->randomElement(['AUTO', 'MOTO', 'CAMION', 'CAMIONETA']),
            'empresa_id' => catalogo_empresas::query()->inRandomOrder()->value('id'),
            'activo' => true,
        ];
    }
}
