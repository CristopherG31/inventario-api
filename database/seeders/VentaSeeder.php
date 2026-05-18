<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venta;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        Venta::create([
            'folio' => 'V0001',
            'user_id' => 1,
            'cliente' => 'Juan Pérez',
            'subtotal' => 1000,
            'iva' => 160,
            'total' => 1160,
            'metodo_pago' => 'efectivo',
            'estado' => 'pagado'
        ]);

        Venta::create([
            'folio' => 'V0002',
            'user_id' => 1,
            'cliente' => 'María López',
            'subtotal' => 500,
            'iva' => 80,
            'total' => 580,
            'metodo_pago' => 'tarjeta',
            'estado' => 'pagado'
        ]);

        Venta::create([
            'folio' => 'V0003',
            'user_id' => 1,
            'cliente' => 'Cliente Mostrador',
            'subtotal' => 200,
            'iva' => 32,
            'total' => 232,
            'metodo_pago' => 'efectivo',
            'estado' => 'cancelado'
        ]);
    }
}