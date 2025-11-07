<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Promociones>
 */
class PromocionesFactory extends Factory
{
    public function definition(): array
    {
        $fechaInicio = fake()->dateTimeBetween('-1 month', '+1 month');
        $fechaFin = fake()->dateTimeBetween($fechaInicio, '+2 months');

        return [
            'nombre' => fake()->randomElement([
                'Descuento de Primavera',
                'Black Friday',
                'Cyber Monday',
                'Fin de Temporada'
            ]),
            'descuento' => fake()->randomFloat(2, 5, 50),
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => 1,
        ];
    }

    public function activa(): static
    {
        return $this->state(fn (array $attributes) => [
            'fecha_inicio' => now()->subDays(5),
            'fecha_fin' => now()->addDays(10),
            'estado' => 1,
        ]);
    }

    public function expirada(): static
    {
        return $this->state(fn (array $attributes) => [
            'fecha_inicio' => now()->subDays(20),
            'fecha_fin' => now()->subDays(5),
        ]);
    }
}
