<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\Movimiento;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Fecha de hoy
        $hoy = Carbon::today();

        // Total productos
        $totalProductos = Producto::count();

        // Ventas de hoy
        $ventasHoy = Venta::whereDate('created_at', $hoy)->count();

        // Ingresos de hoy
        $ingresosHoy = Venta::whereDate('created_at', $hoy)
            ->sum('total');

        // Stock bajo (productos con stock <= stock_minimo)
        $stockBajo = Producto::whereColumn('stock', '<=', 'stock_minimo')
            ->count();

        // Últimas ventas
        $ultimasVentas = Venta::with('user')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Movimientos recientes
        $movimientos = Movimiento::with(['producto', 'user'])
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'total_productos' => $totalProductos,
            'ventas_hoy' => $ventasHoy,
            'ingresos_hoy' => $ingresosHoy,
            'stock_bajo' => $stockBajo,
            'ultimas_ventas' => $ultimasVentas,
            'movimientos' => $movimientos
        ]);
    }
}