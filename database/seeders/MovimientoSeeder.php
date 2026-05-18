<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Movimiento;

class MovimientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Movimiento::create([
    'producto_id' => 1,
    'user_id' => 1,
    'tipo' => 'entrada',
    'cantidad' => 10,
    'motivo' => 'Inventario inicial'
]);
    }
}
