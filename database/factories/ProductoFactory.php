<?php

namespace Database\Factories;

use App\Models\Subcategoria;
use App\Models\Proveedores;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Ibuprofeno 400mg',
                'Paracetamol 500mg',
                'Amoxicilina 500mg',
                'Omeprazol 20mg',
                'Loratadina 10mg',
                'Aspirina 100mg',
                'Diclofenaco 50mg',
                'Cetirizina 10mg'
            ]),
            'sku' => strtoupper(fake()->unique()->bothify('MED-####')),
            'descripcion' => fake()->sentence(),
            'precio' => fake()->randomFloat(2, 5, 100),
            'stock' => fake()->numberBetween(0, 500),
            'stock_minimo' => fake()->numberBetween(10, 50),
            'proveedor' => Proveedores::factory(),
            'subcategoria' => Subcategoria::factory(),
            'estado' => 1,
        ];
    }

    public function conStockBajo(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 5,
            'stock_minimo' => 20,
        ]);
    }

    public function sinStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
        ]);
    }
}
