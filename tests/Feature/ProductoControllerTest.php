<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\Proveedores;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductoControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_listar_productos(): void
    {
        $admin = User::factory()->administrador()->create();
        Producto::factory()->count(5)->create();

        $response = $this->actingAs($admin)->getJson('/productos');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['id', 'nombre', 'sku', 'precio', 'stock']
                 ]);
    }

    #[Test]
    public function puede_crear_producto(): void
    {
        $admin = User::factory()->administrador()->create();
        $categoria = Categoria::factory()->create();
        $subcategoria = Subcategoria::factory()->create(['categoria_id' => $categoria->id]);
        $proveedor = Proveedores::factory()->create();

        $data = [
            'nombre' => 'Ibuprofeno 400mg',
            'sku' => 'IBU-400',
            'precio' => 9.99,
            'cantidad' => 100,
            'stock_minimo' => 20,
            'proveedor' => $proveedor->id,
            'descripcion' => 'Analgésico antiinflamatorio',
            'subcategoria' => $subcategoria->id
        ];

        $response = $this->actingAs($admin)->postJson('/productos', $data);

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Producto creado con éxito']);

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Ibuprofeno 400mg',
            'sku' => 'IBU-400',
            'stock' => 100
        ]);
    }

    #[Test]
    public function puede_actualizar_producto(): void
    {
        $admin = User::factory()->administrador()->create();
        $producto = Producto::factory()->create();

        $data = [
            'nombre' => 'Producto Actualizado',
            'precio' => 15.99,
            'cantidad' => 150,
            'stock_minimo' => 30,
            'proveedor' => $producto->proveedor,
            'descripcion' => 'Descripción actualizada',
            'subcategoria' => $producto->subcategoria
        ];

        $response = $this->actingAs($admin)
                         ->putJson("/productos/{$producto->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Producto Actualizado',
            'precio' => 15.99
        ]);
    }

    #[Test]
    public function puede_eliminar_producto(): void
    {
        $admin = User::factory()->administrador()->create();
        $producto = Producto::factory()->create();

        $response = $this->actingAs($admin)
                         ->deleteJson("/productos/{$producto->id}");

        $response->assertStatus(200);

        // Verificar eliminación lógica
        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'estado' => 0
        ]);
    }

    #[Test]
    public function no_permite_crear_producto_sin_autenticacion(): void
    {
        $data = [
            'nombre' => 'Producto Test',
            'sku' => 'TEST-001',
            'precio' => 10.00,
        ];

        $response = $this->postJson('/productos', $data);

        $response->assertStatus(401); // Unauthorized
    }

    #[Test]
    public function empleado_no_puede_eliminar_producto(): void
    {
        $empleado = User::factory()->empleado()->create();
        $producto = Producto::factory()->create();

        $response = $this->actingAs($empleado)
                         ->deleteJson("/productos/{$producto->id}");

        $response->assertStatus(403); // Forbidden
    }
}