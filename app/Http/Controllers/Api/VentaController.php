<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    // Listar ventas
    public function index()
    {
        $ventas = Venta::with([
            'user',
            'detalles.producto'
        ])->get();

        return response()->json($ventas);
    }

    // Crear venta
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'cliente' => 'nullable|string|max:255',
            'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia',
            'productos' => 'required|array|min:1'
        ]);

        DB::beginTransaction();

        try {

            $subtotal = 0;

            // Validar stock
            foreach ($request->productos as $item) {

                $producto = Producto::find($item['producto_id']);

                if (!$producto) {
                    throw new \Exception('Producto no encontrado');
                }

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception(
                        'Stock insuficiente para: ' .
                        $producto->nombre
                    );
                }
            }

            // Crear folio
            $ultimoId = Venta::max('id') + 1;
            $folio = 'VTA-' . str_pad(
                $ultimoId,
                6,
                '0',
                STR_PAD_LEFT
            );

            // Calcular subtotal
            foreach ($request->productos as $item) {

                $producto = Producto::find(
                    $item['producto_id']
                );

                $subtotal +=
                    $producto->precio_venta *
                    $item['cantidad'];
            }

            // IVA automático 16%
            $iva = $subtotal * 0.16;

            // Total
            $total = $subtotal + $iva;

            // Crear venta
            $venta = Venta::create([
                'folio' => $folio,
                'user_id' => $request->user_id,
                'cliente' => $request->cliente,
                'subtotal' => $subtotal,
                'iva' => $iva,
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'estado' => 'pagado'
            ]);

            // Guardar detalle y descontar stock
            foreach ($request->productos as $item) {

                $producto = Producto::find(
                    $item['producto_id']
                );

                $subtotalProducto =
                    $producto->precio_venta *
                    $item['cantidad'];

                // detalle venta
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio' => $producto->precio_venta,
                    'subtotal' => $subtotalProducto
                ]);

                // descontar stock
                $producto->stock -=
                    $item['cantidad'];

                $producto->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Venta realizada correctamente',
                'folio' => $folio,
                'subtotal' => $subtotal,
                'iva' => $iva,
                'total' => $total,
                'data' => $venta
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // Mostrar venta
    public function show($id)
    {
        $venta = Venta::with([
            'user',
            'detalles.producto'
        ])->find($id);

        if (!$venta) {
            return response()->json([
                'message' => 'Venta no encontrada'
            ], 404);
        }

        return response()->json($venta);
    }
}