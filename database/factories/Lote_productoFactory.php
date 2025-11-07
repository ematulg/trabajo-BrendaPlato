<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Compra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lote_producto>
 */
class Lote_productoFactory extends Factory
{
    public function definition(): array
    {
        $cantidad = fake()->numberBetween(10, 200);
        
        return [
            'producto_id' => Producto::factory(),
            'compra_id' => Compra::factory(),
            'cantidad' => $cantidad,
            'cantidad_restante' => $cantidad,
            'precio_compra' => fake()->randomFloat(2, 5, 80),
            'fecha_vencimiento' => fake()->dateTimeBetween('+6 months', '+2 years'),
            'fecha_compra' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function porVencer(): static
    {
        return $this->state(fn (array $attributes) => [
            'fecha_vencimiento' => now()->addDays(30),
        ]);
    }

    public function agotado(): static
    {
        return $this->state(fn (array $attributes) => [
            'cantidad_restante' => 0,
        ]);
    }
}
