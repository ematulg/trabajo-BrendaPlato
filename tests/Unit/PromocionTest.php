<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Promociones;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class PromocionTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_crear_promocion(): void
    {
        $promocion = Promociones::factory()->create([
            'nombre' => 'Black Friday 2025',
            'descuento' => 25.00,
        ]);

        $this->assertDatabaseHas('promociones', [
            'nombre' => 'Black Friday 2025',
            'descuento' => 25.00
        ]);
    }

    #[Test]
    public function promocion_tiene_productos(): void
    {
        $promocion = Promociones::factory()->create();
        $productos = Producto::factory()->count(3)->create();

        $promocion->productos()->attach($productos->pluck('id'));

        $this->assertCount(3, $promocion->productos);
    }

    #[Test]
    public function valida_fechas_promocion(): void
    {
        $promocion = Promociones::factory()->create([
            'fecha_inicio' => now(),
            'fecha_fin' => now()->addDays(30)
        ]);

        $this->assertTrue($promocion->fecha_inicio->lessThan($promocion->fecha_fin));
    }

    #[Test]
    public function puede_verificar_si_promocion_esta_activa(): void
    {
        $promocionActiva = Promociones::factory()->activa()->create();
        $promocionExpirada = Promociones::factory()->expirada()->create();

        $this->assertTrue($promocionActiva->estaActiva());
        $this->assertFalse($promocionExpirada->estaActiva());
    }
}