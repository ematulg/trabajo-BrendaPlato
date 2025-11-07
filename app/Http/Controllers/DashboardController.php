<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Compra;
use App\Models\Venta;
use App\Models\Promocion;

class DashboardController extends Controller
{
    public function getData()
    {
        return 'aqui ando ';
        return response()->json([
            'categorias' => Categoria::count(),
            'subcategorias' => Subcategoria::count(),
            'proveedores' => Proveedor::count(),
            'productos' => Producto::count(),
        
        ]);
    }
}
