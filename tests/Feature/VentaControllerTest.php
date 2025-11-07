<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ventas;
use App\Models\Producto;
use App\Models\Lote_producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class VentaControllerTest extends TestCase
{
    use RefreshDatabase;

    private function crearAdmin(): User
    {
        return User::factory()->administrador()->create();
    }

    #[Test]
    public function puede_crear_venta_completa(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $producto = Producto::factory()->create(['stock' => 100]);
        $lote = Lote_producto::factory()->create([
            'producto_id' => $producto->id,
            'cantidad' => 100,
            'cantidad_restante' => 100,
            'precio_compra' => 50.00
        ]);

        $data = [
            'total' => 250.00,
            'descuento' => 0,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 5,
                    'precio' => 50.00,
                ]
            ]
        ];

        $response = $this->postJson('/ventas', $data);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('ventas', [
            'user_id' => $user->id,
        ]);
    }

    #[Test]
    public function actualiza_stock_despues_de_venta(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $producto = Producto::factory()->create(['stock' => 100]);
        $lote = Lote_producto::factory()->create([
            'producto_id' => $producto->id,
            'cantidad' => 100,
            'cantidad_restante' => 100,
        ]);

        $data = [
            'total' => 500.00,
            'descuento' => 0,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 10,
                    'precio' => 50.00,
                ]
            ]
        ];

        $this->postJson('/ventas', $data);

        $producto->refresh();
        $this->assertEquals(90, $producto->stock);
    }

    #[Test]
    public function no_permite_crear_venta_sin_detalles(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $data = [
            'total' => 0,
            'descuento' => 0,
            // 'productos' faltante
        ];

        $response = $this->postJson('/ventas', $data);

        $response->assertStatus(422);
    }

    #[Test]
    public function valida_formato_de_detalles_debe_ser_arreglo(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $data = [
            'total' => 100,
            'descuento' => 0,
            'productos' => 'no-es-arreglo',
        ];

        $response = $this->postJson('/ventas', $data);

        $response->assertStatus(422);
    }

    #[Test]
    public function no_permite_cantidad_mayor_al_stock(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $producto = Producto::factory()->create(['stock' => 3]);
        $lote = Lote_producto::factory()->create([
            'producto_id' => $producto->id,
            'cantidad' => 3,
            'cantidad_restante' => 3,
            'precio_compra' => 10.00,
        ]);

        $data = [
            'total' => 50.00,
            'descuento' => 0,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 5, // mayor al stock
                    'precio' => 10.00,
                ]
            ]
        ];

        $response = $this->postJson('/ventas', $data);
        
        // Dependiendo de tu validación, puede ser 422 o 400
        $this->assertContains($response->status(), [400, 422]);

        $producto->refresh();
        $this->assertEquals(3, $producto->stock);
    }

    #[Test]
    public function valida_cantidad_debe_ser_positiva(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $producto = Producto::factory()->create(['stock' => 10]);
        $lote = Lote_producto::factory()->create([
            'producto_id' => $producto->id,
            'cantidad' => 10,
            'cantidad_restante' => 10,
            'precio_compra' => 5.00,
        ]);

        $data = [
            'total' => 0,
            'descuento' => 0,
            'productos' => [
                [
                    'producto_id' => $producto->id,
                    'cantidad' => 0, // no válido
                    'precio' => 5.00,
                ]
            ]
        ];

        $response = $this->postJson('/ventas', $data);
        $response->assertStatus(422);

        $producto->refresh();
        $this->assertEquals(10, $producto->stock);
    }

    #[Test]
    public function puede_crear_venta_con_multiples_detalles_y_actualiza_stock(): void
    {
        $user = $this->crearAdmin();
        $this->actingAs($user);

        $productoA = Producto::factory()->create(['stock' => 50]);
        $productoB = Producto::factory()->create(['stock' => 30]);

        $loteA = Lote_producto::factory()->create([
            'producto_id' => $productoA->id,
            'cantidad' => 50,
            'cantidad_restante' => 50,
            'precio_compra' => 20.00,
        ]);

        $loteB = Lote_producto::factory()->create([
            'producto_id' => $productoB->id,
            'cantidad' => 30,
            'cantidad_restante' => 30,
            'precio_compra' => 15.00,
        ]);

        $data = [
            'total' => 250.00,
            'descuento' => 0,
            'productos' => [
                [
                    'producto_id' => $productoA->id,
                    'cantidad' => 5,
                    'precio' => 20.00,
                ],
                [
                    'producto_id' => $productoB->id,
                    'cantidad' => 10,
                    'precio' => 15.00,
                ],
            ]
        ];

        $response = $this->postJson('/ventas', $data);
        $response->assertStatus(200);

        $productoA->refresh();
        $productoB->refresh();

        $this->assertEquals(45, $productoA->stock);
        $this->assertEquals(20, $productoB->stock);
    }
}