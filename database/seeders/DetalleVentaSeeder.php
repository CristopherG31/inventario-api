<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetalleVenta;

class DetalleVentaSeeder extends Seeder
{
    public function run(): void
    {
        // Venta 1
        DetalleVenta::create([
            'venta_id' => 1,
            'producto_id' => 1,
            'cantidad' => 1,
            'precio' => 12000,
            'subtotal' => 12000
        ]);

        DetalleVenta::create([
            'venta_id' => 1,
            'producto_id' => 2,
            'cantidad' => 2,
            'precio' => 150,
            'subtotal' => 300
        ]);

        // Venta 2
        DetalleVenta::create([
            'venta_id' => 2,
            'producto_id' => 3,
            'cantidad' => 1,
            'precio' => 600,
            'subtotal' => 600
        ]);

        // Venta 3
        DetalleVenta::create([
            'venta_id' => 3,
            'producto_id' => 4,
            'cantidad' => 2,
            'precio' => 80,
            'subtotal' => 160
        ]);
    }
}