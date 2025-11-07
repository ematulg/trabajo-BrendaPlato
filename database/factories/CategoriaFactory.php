<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Medicamentos',
                'Cuidado Personal',
                'Vitaminas',
                'Equipos Médicos',
                'Bebé',
                'Primeros Auxilios',
                'Higiene',
                'Suplementos'
            ]),
            'estado' => 1,
        ];
    }
}
