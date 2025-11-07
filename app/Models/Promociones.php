<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promociones extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descuento',
        'fecha_inicio',
        'fecha_fin',
        'estado'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'descuento' => 'decimal:2'
    ];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_promociones', 'promocion_id', 'producto_id');
    }

    public function estaActiva()
    {
        $ahora = now();
        return $this->estado == 1 
            && $ahora->greaterThanOrEqualTo($this->fecha_inicio) 
            && $ahora->lessThanOrEqualTo($this->fecha_fin);
    }
}
