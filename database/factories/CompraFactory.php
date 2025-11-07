<?php

namespace Database\Factories;

use App\Models\Proveedores;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compra>
 */
class CompraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'proveedor' => Proveedores::factory(),
            'fecha_compra' => fake()->dateTimeBetween('-3 months', 'now'),
            'total' => fake()->randomFloat(2, 100, 5000),
            'user_id' => User::factory()->administrador(),
        ];
    }
}