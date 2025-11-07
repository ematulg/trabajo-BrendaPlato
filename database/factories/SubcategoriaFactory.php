<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subcategoria>
 */
class SubcategoriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Analgésicos',
                'Antibióticos',
                'Antiinflamatorios',
                'Cremas',
                'Jarabes',
                'Gotas',
                'Inyectables',
                'Termómetros',
                'Tensiómetros'
            ]),
            'categoria_id' => Categoria::factory(),
            'estado' => 1,
        ];
    }
}
