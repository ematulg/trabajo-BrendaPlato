<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\Lote_producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_crear_producto(): void
    {
        $producto = Producto::factory()->create([
            'nombre' => 'Aspirina 500mg',
            'sku' => 'ASP-500',
            'precio' => 12.50
        ]);

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Aspirina 500mg',
            'sku' => 'ASP-500',
            'precio' => 12.50
        ]);

        $this->assertInstanceOf(Producto::class, $producto);
    }

    #[Test]
    public function producto_pertenece_a_subcategoria(): void
    {
        $categoria = Categoria::factory()->create(['nombre' => 'Medicamentos']);
        $subcategoria = Subcategoria::factory()->create([
            'nombre' => 'Analgésicos',
            'categoria_id' => $categoria->id
        ]);

        $producto = Producto::factory()->create([
            'subcategoria' => $subcategoria->id
        ]);

        $this->assertInstanceOf(Subcategoria::class, $producto->subcategorias);
        $this->assertEquals('Analgésicos', $producto->subcategorias->nombre);
    }

    #[Test]
    public function puede_calcular_stock_disponible(): void
    {
        $producto = Producto::factory()->create(['stock' => 100]);

        $this->assertEquals(100, $producto->stock);
        $this->assertTrue($producto->stock > 0);
    }

    #[Test]
    public function valida_stock_minimo(): void
    {
        $producto = Producto::factory()->create([
            'stock' => 15,
            'stock_minimo' => 20
        ]);

        $this->assertTrue($producto->stock < $producto->stock_minimo);
    }

    #[Test]
    public function puede_tener_multiples_lotes(): void
    {
        $producto = Producto::factory()->create();

        Lote_producto::factory()->count(3)->create([
            'producto_id' => $producto->id
        ]);

        $this->assertCount(3, $producto->lotes);
    }
}