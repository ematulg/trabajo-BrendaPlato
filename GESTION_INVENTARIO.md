# Gestión Automática de Inventario - Sistema de Farmacia

## 📋 Resumen
El sistema ahora actualiza automáticamente el stock de productos al registrar **compras** y **ventas**, con control de lotes FIFO (First In, First Out) y alertas de stock mínimo.

---

## 🔄 Flujo Automático de Stock

### 1️⃣ **COMPRAS** → Incrementan Stock

#### Al crear una compra (`POST /compras`):
- Se crea un **lote** con: cantidad, precio, fecha_compra, fecha_vencimiento
- Se registra el **detalle_compra**
- ✅ **Se suma la cantidad al stock del producto**

#### Al editar una compra (`PUT /compras/{id}`):
- Si es un ítem nuevo: suma stock
- Si es un ítem existente: ajusta stock por diferencia (nueva cantidad - cantidad anterior)
- Actualiza lotes y cantidades_restantes

#### Al eliminar una compra (`DELETE /compras/{id}`):
- Marca lotes y detalles como inactivos (estado=0)
- ✅ **Resta la cantidad del stock del producto** (revierte el ingreso)

---

### 2️⃣ **VENTAS** → Disminuyen Stock (FIFO)

#### Al crear una venta (`POST /ventas`):
- Verifica que hay stock suficiente
- **Consume lotes en orden FIFO** (fecha_compra ASC, id ASC)
- Descuenta `cantidad_restante` de cada lote consumido
- Registra el **detalle_venta**
- ✅ **Resta la cantidad vendida del stock del producto**

#### Al cancelar una venta (`DELETE /ventas/{id}`):
- Marca detalle como inactivo (estado=0)
- ✅ **Devuelve la cantidad al stock del producto**
- ✅ **Devuelve la cantidad al lote original** (cantidad_restante)

---

## 🚨 Alertas de Stock Mínimo

### Configurar stock mínimo:
Al crear o editar un producto, puedes definir `stock_minimo` (ej: 10 unidades).

### Consultar alertas:
```http
GET /productos-alertas
```
Devuelve todos los productos donde `stock <= stock_minimo` con:
- `alerta_stock_minimo: true`
- `diferencia`: cuántas unidades faltan para llegar al mínimo

### Filtrar en listado general:
```http
GET /productos?onlyAlerts=true
```

---

## 📊 Endpoints de Productos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/productos` | Lista productos (con `alerta_stock_minimo` calculado) |
| GET | `/productos?q=texto` | Busca por nombre o SKU |
| GET | `/productos?onlyAlerts=true` | Solo productos con stock bajo |
| GET | `/productos-alertas` | Productos con `stock <= stock_minimo` |
| POST | `/productos` | Crear producto (con `stock_minimo`, `sku`, `precio`, `cantidad` inicial) |
| PUT | `/productos/{id}` | Editar producto |
| DELETE | `/productos/{id}` | Eliminar producto (estado=0) |
| POST | `/productos/{id}/entrada` | Registrar entrada manual de stock (crea lote) |
| POST | `/productos/{id}/salida` | Registrar salida manual (venta o descarte, FIFO) |

---

## ✅ Campos Nuevos en Productos

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `sku` | string(100), nullable, unique | Código único del producto |
| `precio` | decimal(12,2), nullable | Precio de referencia |
| `stock` | integer | Stock actual (se actualiza automáticamente) |
| `stock_minimo` | integer, default 0 | Umbral para alertas |

---

## 🔒 Seguridad y Transacciones

- Todas las operaciones usan **DB::transaction()** para garantizar consistencia
- `lockForUpdate()` previene condiciones de carrera en stock
- Validaciones completas en compras y ventas
- Manejo de errores con rollback automático

---

## 💡 Ejemplos de Uso

### Crear producto con stock mínimo:
```json
POST /productos
{
  "nombre": "Ibuprofeno 400mg",
  "sku": "IBU-400",
  "precio": 9.99,
  "cantidad": 100,
  "stock_minimo": 20,
  "proveedor": 1,
  "descripcion": "Analgésico",
  "subcategoria": 3
}
```

### Registrar compra (incrementa stock automáticamente):
```json
POST /compras
{
  "proveedor": 1,
  "fecha_compra": "2025-10-28",
  "total": 500.00,
  "carrito": [
    {
      "producto": { "id": 5 },
      "cantidad": 50,
      "compra": 8.00,
      "venta": 12.50,
      "fecha_vencimiento": "2026-10-28"
    }
  ]
}
```
→ El stock del producto 5 se incrementa en 50 unidades.

### Registrar venta (disminuye stock automáticamente):
```json
POST /ventas
{
  "cliente": 10,
  "total": 75.00,
  "carrito": [
    {
      "producto": { "idProducto": 5, "id": 12 },
      "cantidad": 6,
      "precio": 12.50,
      "subtotal": 75.00
    }
  ]
}
```
→ El stock del producto 5 se reduce en 6 unidades (consume lotes FIFO).

### Consultar alertas:
```http
GET /productos-alertas
```
Respuesta:
```json
[
  {
    "id": 5,
    "nombre": "Ibuprofeno 400mg",
    "stock": 15,
    "stock_minimo": 20,
    "alerta_stock_minimo": true,
    "diferencia": 5
  }
]
```

---

## 🎯 Próximos Pasos Recomendados

1. **Frontend (productos.vue)**:
   - Añadir badge/alerta visual para productos con `alerta_stock_minimo`
   - Botón "Ver Alertas" que filtre con `?onlyAlerts=true`
   - Mostrar stock actual y stock mínimo en la tabla

2. **Dashboard**:
   - Widget con contador de productos en alerta
   - Gráfico de productos con stock bajo

3. **Notificaciones**:
   - Email/notificación cuando un producto alcance el stock mínimo
   - Reportes semanales de inventario

---

## ⚠️ Notas Importantes

- **No edites manualmente el campo `stock`** en productos: se actualiza automáticamente con compras/ventas
- Para ajustes manuales de inventario, usa los endpoints `/entrada` y `/salida`
- Al eliminar una compra, el stock se resta (puede quedar negativo si ya se vendió)
- Al cancelar una venta, el stock se devuelve al producto y al lote original
- El sistema usa **FIFO** para ventas: consume primero los lotes más antiguos

---

## 🛠️ Archivos Modificados

- ✅ `app/Http/Controllers/ProductosController.php` - Búsqueda, alertas, entradas/salidas
- ✅ `app/Http/Controllers/ComprasController.php` - Actualización automática de stock
- ✅ `app/Http/Controllers/ventasController.php` - Consumo FIFO y actualización de stock
- ✅ `routes/web.php` - Nuevas rutas de inventario
- ✅ `database/migrations/2025_10_28_000000_add_inventory_fields_to_productos_table.php` - Campos nuevos

---

**Sistema actualizado el 28 de octubre de 2025**
