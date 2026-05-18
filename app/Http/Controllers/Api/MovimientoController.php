<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    // Listar movimientos
    public function index()
    {
        $movimientos = Movimiento::with([
            'producto',
            'user'
        ])->get();

        return response()->json($movimientos);
    }

    // Crear movimiento
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'user_id' => 'required|exists:users,id',
            'tipo' => 'required|in:entrada,salida',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'nullable|string|max:255'
        ]);

        $producto = Producto::find($request->producto_id);

        // Validar stock en salida
        if (
            $request->tipo === 'salida' &&
            $producto->stock < $request->cantidad
        ) {
            return response()->json([
                'message' => 'Stock insuficiente'
            ], 400);
        }

        // Actualizar stock
        if ($request->tipo === 'entrada') {
            $producto->stock += $request->cantidad;
        } else {
            $producto->stock -= $request->cantidad;
        }

        $producto->save();

        // Guardar movimiento
        $movimiento = Movimiento::create([
            'producto_id' => $request->producto_id,
            'user_id' => $request->user_id,
            'tipo' => $request->tipo,
            'cantidad' => $request->cantidad,
            'motivo' => $request->motivo
        ]);

        return response()->json([
            'message' => 'Movimiento registrado correctamente',
            'stock_actual' => $producto->stock,
            'data' => $movimiento
        ], 201);
    }

    // Mostrar movimiento
    public function show($id)
    {
        $movimiento = Movimiento::with([
            'producto',
            'user'
        ])->find($id);

        if (!$movimiento) {
            return response()->json([
                'message' => 'Movimiento no encontrado'
            ], 404);
        }

        return response()->json($movimiento);
    }

    // Eliminar movimiento
    public function destroy($id)
    {
        $movimiento = Movimiento::find($id);

        if (!$movimiento) {
            return response()->json([
                'message' => 'Movimiento no encontrado'
            ], 404);
        }

        $movimiento->delete();

        return response()->json([
            'message' => 'Movimiento eliminado correctamente'
        ]);
    }
}