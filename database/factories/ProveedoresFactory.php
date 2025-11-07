<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proveedores>
 */
class ProveedoresFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->company(),
            'telefono' => fake()->phoneNumber(),
            'direccion' => fake()->address(),
            'email' => fake()->unique()->companyEmail(),
        ];
    }
}